"""Akses bersama ke Ollama dan penyimpanan vektor lokal dengan cache memori."""
import json
import math
from pathlib import Path
import requests

from settings import DB_DIR, COLLECTION_NAME, OLLAMA_URL, EMBED_MODEL, NUM_GPU

try:
    import numpy as np
except ImportError:  # noqa: BLE001
    np = None

_CACHE: dict[str, object] = {
    "path": None,
    "mtime_ns": None,
    "records": [],
    "matrix": None,
    "norms": None,
}


def _store_path() -> Path:
    DB_DIR.mkdir(parents=True, exist_ok=True)
    safe_name = "".join(ch if ch.isalnum() or ch in ("-", "_") else "_" for ch in str(COLLECTION_NAME))
    return DB_DIR / f"{safe_name}_store.json"


def _cosine_similarity_py(a: list[float], b: list[float]) -> float:
    if not a or not b or len(a) != len(b):
        return -1.0
    dot = sum(x * y for x, y in zip(a, b))
    norm_a = math.sqrt(sum(x * x for x in a))
    norm_b = math.sqrt(sum(y * y for y in b))
    if norm_a == 0.0 or norm_b == 0.0:
        return -1.0
    return dot / (norm_a * norm_b)


class LocalVectorCollection:
    """Penyimpanan vektor di disk dengan cache agar pencarian cepat di CPU."""

    def __init__(self, path: Path):
        self.path = path
        self._records: dict[str, dict] = {}
        self._load()

    def _load(self) -> None:
        if not self.path.exists():
            self._records = {}
            _CACHE.update({"path": str(self.path), "mtime_ns": None, "records": [], "matrix": None, "norms": None})
            return

        stat = self.path.stat()
        if (
            _CACHE["path"] == str(self.path)
            and _CACHE["mtime_ns"] == stat.st_mtime_ns
            and isinstance(_CACHE["records"], list)
        ):
            self._records = {r["id"]: r for r in _CACHE["records"] if "id" in r}
            return

        raw = json.loads(self.path.read_text(encoding="utf-8"))
        if isinstance(raw, list):
            items = [item for item in raw if isinstance(item, dict) and "id" in item]
        elif isinstance(raw, dict):
            items = [item for item in raw.values() if isinstance(item, dict) and "id" in item]
        else:
            items = []

        self._records = {item["id"]: item for item in items}
        valid_items = [it for it in items if isinstance(it.get("embedding"), list) and len(it["embedding"]) > 0]

        if np is not None and valid_items:
            dim = len(valid_items[0]["embedding"])
            aligned = [it for it in valid_items if len(it["embedding"]) == dim]
            if aligned:
                mat = np.asarray([it["embedding"] for it in aligned], dtype=np.float32)
                norms = np.linalg.norm(mat, axis=1)
                norms = np.where(norms == 0.0, 1e-12, norms)
                _CACHE.update({
                    "path": str(self.path),
                    "mtime_ns": stat.st_mtime_ns,
                    "records": aligned,
                    "matrix": mat,
                    "norms": norms,
                })
                return

        _CACHE.update({
            "path": str(self.path),
            "mtime_ns": stat.st_mtime_ns,
            "records": valid_items,
            "matrix": None,
            "norms": None,
        })

    def _save(self) -> None:
        self.path.parent.mkdir(parents=True, exist_ok=True)
        tmp_path = self.path.with_suffix(".tmp")
        tmp_path.write_text(
            json.dumps(list(self._records.values()), ensure_ascii=False),
            encoding="utf-8",
        )
        tmp_path.replace(self.path)
        _CACHE["mtime_ns"] = None
        self._load()

    def reset(self) -> None:
        self._records = {}
        self._save()

    def count(self) -> int:
        return len(self._records)

    def upsert(
        self,
        ids: list[str],
        documents: list[str],
        metadatas: list[dict],
        embeddings: list[list[float]],
    ) -> None:
        for item_id, doc, meta, emb in zip(ids, documents, metadatas, embeddings):
            self._records[item_id] = {
                "id": item_id,
                "document": doc,
                "metadata": meta,
                "embedding": emb,
            }
        self._save()

    def query(
        self,
        query_embeddings: list[list[float]],
        n_results: int = 5,
        include: list[str] | None = None,
    ) -> dict:
        _ = include
        if not query_embeddings or not self._records:
            return {"ids": [[]], "documents": [[]], "metadatas": [[]], "distances": [[]]}

        q_vec = query_embeddings[0]
        k = max(0, int(n_results))
        if k == 0:
            return {"ids": [[]], "documents": [[]], "metadatas": [[]], "distances": [[]]}

        mat = _CACHE.get("matrix")
        norms = _CACHE.get("norms")
        cached_records = _CACHE.get("records")

        if np is not None and mat is not None and norms is not None and isinstance(cached_records, list):
            q_arr = np.asarray(q_vec, dtype=np.float32)
            if q_arr.ndim == 1 and q_arr.shape[0] == mat.shape[1]:
                q_norm = float(np.linalg.norm(q_arr))
                if q_norm > 0.0:
                    sims = (mat @ q_arr) / (norms * q_norm)
                    dists = np.clip(1.0 - sims, 0.0, 2.0)
                    top_idx = np.argsort(dists)[:k]
                    return {
                        "ids": [[cached_records[int(i)]["id"] for i in top_idx]],
                        "documents": [[cached_records[int(i)].get("document", "") for i in top_idx]],
                        "metadatas": [[cached_records[int(i)].get("metadata", {}) for i in top_idx]],
                        "distances": [[float(dists[int(i)]) for i in top_idx]],
                    }

        scored = []
        for rec in self._records.values():
            emb = rec.get("embedding")
            if not emb:
                continue
            sim = _cosine_similarity_py(q_vec, emb)
            distance = max(0.0, min(2.0, 1.0 - sim))
            scored.append((distance, rec))

        scored.sort(key=lambda pair: pair[0])
        top = scored[:k]
        return {
            "ids": [[rec["id"] for _, rec in top]],
            "documents": [[rec.get("document", "") for _, rec in top]],
            "metadatas": [[rec.get("metadata", {}) for _, rec in top]],
            "distances": [[dist for dist, _ in top]],
        }


class LocalVectorClient:
    def __init__(self, db_dir: Path):
        self.db_dir = db_dir

    def get_or_create_collection(
        self,
        name: str = COLLECTION_NAME,
        configuration: dict | None = None,
    ) -> LocalVectorCollection:
        _ = name, configuration
        return LocalVectorCollection(_store_path())


def chroma_client() -> LocalVectorClient:
    DB_DIR.mkdir(parents=True, exist_ok=True)
    return LocalVectorClient(DB_DIR)


def get_collection(client: LocalVectorClient) -> LocalVectorCollection:
    return client.get_or_create_collection(name=COLLECTION_NAME)


def reset_collection(client: LocalVectorClient) -> LocalVectorCollection:
    col = get_collection(client)
    col.reset()
    return col


def embedding_vectors(texts):
    if not texts:
        return []
    response = requests.post(
        f"{OLLAMA_URL}/api/embed",
        json={"model": EMBED_MODEL, "input": texts, "options": {"num_gpu": NUM_GPU}},
        timeout=300,
    )
    response.raise_for_status()
    vectors = response.json().get("embeddings", [])
    if len(vectors) != len(texts):
        raise RuntimeError("Jumlah embedding tidak cocok dengan jumlah input")
    return vectors
