"""Baca dokumen di docs/ (PDF, DOCX, TXT), pecah per pasal, simpan embedding lokal.

PERHATIAN: menjalankan script ini membangun ulang koleksi (data lama diganti).
PDF hasil scan (gambar) tidak punya teks: perlu OCR dulu.
"""
import hashlib
from pathlib import Path

from settings import DOCS_DIR
from chunking import split_by_pasal

SUPPORTED = {".pdf", ".docx", ".txt"}


def pages_from_file(path: Path):
    """Menghasilkan (nomor_halaman, teks). Nomor 0 untuk DOCX/TXT."""
    suffix = path.suffix.lower()
    if suffix == ".pdf":
        from pypdf import PdfReader
        reader = PdfReader(str(path))
        for number, page in enumerate(reader.pages, 1):
            yield number, page.extract_text() or ""
    elif suffix == ".docx":
        from docx import Document
        document = Document(str(path))
        yield 0, "\n".join(p.text for p in document.paragraphs)
    else:
        yield 0, path.read_text(encoding="utf-8-sig")


def main():
    from vector_utils import chroma_client, embedding_vectors, reset_collection

    files = sorted(p for p in DOCS_DIR.rglob("*") if p.is_file() and p.suffix.lower() in SUPPORTED)
    if not files:
        print("Tidak ada PDF, DOCX, atau TXT di folder docs/.")
        return

    rows, failed = [], []
    for path in files:
        try:
            source = path.stem.replace("_", " ").replace("-", " ")
            chunks = split_by_pasal(pages_from_file(path))
            if not chunks:
                print(f"PERINGATAN: tidak ada teks di {path.name} (PDF scan perlu OCR).")
                continue
            n_pasal = sum(1 for c in chunks if c["pasal"])
            for idx, c in enumerate(chunks, 1):
                head = f"{source}, {c['pasal']}" if c["pasal"] else source
                content = f"{head}\n{c['text']}"
                ident = hashlib.sha256(f"{path.name}|{idx}|{content}".encode("utf-8")).hexdigest()
                rows.append({
                    "id": ident,
                    "content": content,
                    "metadata": {
                        "source": source,
                        "pasal": c["pasal"],
                        "bab": c["bab"],
                        "page": int(c["page"]),
                        "chunk": idx,
                    },
                })
            print(f"{path.name}: {len(chunks)} potongan ({n_pasal} berlabel pasal)")
        except Exception as error:  # noqa: BLE001
            failed.append(path.name)
            print(f"GAGAL membaca {path.name}: {error}")

    if failed:
        raise RuntimeError("Ada dokumen gagal dibaca; data lama dipertahankan: " + ", ".join(failed))
    if not rows:
        print("Tidak ada teks yang bisa diindeks.")
        return

    print(f"Membuat embedding untuk {len(rows)} potongan (di laptop tanpa GPU ini bisa lama)...")
    for start in range(0, len(rows), 8):
        group = rows[start:start + 8]
        vectors = embedding_vectors([r["content"] for r in group])
        for r, v in zip(group, vectors):
            r["embedding"] = v
        print(f"  {min(start + 8, len(rows))}/{len(rows)}")

    client = chroma_client()
    collection = reset_collection(client)
    for start in range(0, len(rows), 50):
        g = rows[start:start + 50]
        collection.upsert(
            ids=[r["id"] for r in g],
            documents=[r["content"] for r in g],
            metadatas=[r["metadata"] for r in g],
            embeddings=[r["embedding"] for r in g],
        )
    print(f"SELESAI: {collection.count()} potongan tersimpan.")


if __name__ == "__main__":
    main()