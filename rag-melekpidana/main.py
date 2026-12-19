"""FastAPI lokal. Browser -> WordPress REST -> FastAPI (127.0.0.1:8000) -> Ollama + Penyimpanan Lokal."""
import re
import time
from collections import defaultdict, deque

import requests
from fastapi import FastAPI, HTTPException, Request
from pydantic import BaseModel, Field

from bahasa import pahami
from hak import tambah_hak
from settings import (
    CHAT_MODEL, OLLAMA_URL, TOP_K, MIN_SIMILARITY, NUM_GPU, RATE_LIMIT_PER_MIN,
)
from vector_utils import chroma_client, embedding_vectors, get_collection

app = FastAPI(title="MelekPidana RAG (lokal)", version="1.2.0")
client = chroma_client()

DISCLAIMER_ID = "Informasi umum dari dokumen yang tersedia, bukan nasihat hukum. Jawaban AI bisa keliru; periksa pasalnya dan hubungi advokat atau LBH untuk masalah nyata."
DISCLAIMER_EN = "General information from the available documents, not legal advice. AI answers can be wrong; check the articles and contact a lawyer or legal aid for real cases."
NOT_FOUND_ID = "Saya tidak menemukan informasi yang cukup relevan di dokumen yang tersedia, jadi saya tidak bisa menjawabnya dengan pasti. Coba ubah kata kuncinya, atau cari bantuan di halaman Bantuan Hukum."
NOT_FOUND_EN = "I could not find relevant information in the available documents, so I cannot answer this reliably. Try different keywords, or see the Legal Aid page."

_hits = defaultdict(deque)

_TOPIC_HINTS = {
    r"\b(leceh\w*|cabul\w*|perkosa\w*|seksual\w*|kakak\w*|adik\w*|sedarah\w*|keluarga\w*)\b":
        "perbuatan cabul kekerasan seksual terhadap anak anggota keluarga sedarah korban hak perlindungan pidana",
    r"\b(rundung\w*|bully\w*|intimid\w*|ancam\w*|hina\w*|fitnah\w*|pukul\w*|aniaya\w*)\b":
        "kekerasan ancaman penghinaan penganiayaan perbuatan melawan hukum sanksi pidana",
    r"\b(tabrak\s*lari|lalu\s*lintas|kecelakaan|korban\s*tabrak)\b":
        "kecelakaan lalu lintas menolong korban melarikan diri pidana",
    r"\b(tipu\w*|penipu\w*|gelap\w*|palsu\w*|siber\w*|online\w*)\b":
        "penipuan penggelapan pemalsuan tindak pidana sanksi",
}


def limited(ip):
    now = time.time()
    q = _hits[ip]
    while q and now - q[0] > 60:
        q.popleft()
    if len(q) >= RATE_LIMIT_PER_MIN:
        return True
    q.append(now)
    return False


class ChatInput(BaseModel):
    question: str = Field(min_length=3, max_length=1000)
    lang: str = Field(default="id", max_length=8)


def build_search_queries(question: str) -> list[str]:
    """Memecah kasus majemuk, memaknai istilah/kiasan/KBBI, dan memperkaya kueri pencarian."""
    q = (question or "").strip()
    if not q:
        return []
    ql = q.lower()
    queries = [q]

    # Pecah kalimat majemuk atau klausa panjang
    parts = [s.strip() for s in re.split(r"[\n\r.?!;]+|\b(?:dan|serta|terus|lalu|tapi|sedangkan|kalau|apabila|jika)\b", q, flags=re.I) if len(s.strip()) >= 4]
    for pt in parts[:4]:
        if pt not in queries:
            queries.append(pt)

    # Pemetaan istilah sehari-hari, nuansa kiasan/konteks, dan padanan KBBI/hukum pidana
    mappings = [
        (["dihamili", "hamil di luar nikah", "paksa", "perkosa", "cabul", "asusila", "anak", "adik", "kakak"],
         "tindak pidana kesusilaan kekerasan seksual perlindungan anak hak korban sanksi pidana"),
        (["pembunuhan berencana", "bunuh", "rencana", "nyawa", "meninggal"],
         "tindak pidana pembunuhan berencana unsur kesengajaan pidana penjara hak korban dan tersangka"),
        (["bohemian", "bebas", "liar", "nyentrik", "simbol", "kiasan", "maksud lain"],
         "makna kiasan konteks perbuatan melawan hukum unsur tindak pidana dalam peraturan"),
        (["hak tersangka", "diperiksa polisi", "ditangkap", "ditahan", "bap", "penasihat hukum"],
         "hak tersangka dan terdakwa pendampingan penasihat hukum hak korban tindak pidana"),
        (["nipu", "penipuan", "transfer", "bodong", "investasi", "wanprestasi"],
         "tindak pidana penipuan tipu muslihat atau rangkaian kebohongan wanprestasi perdata"),
        (["maling", "curi", "pencurian", "rampas", "begal"],
         "tindak pidana pencurian pencurian dengan kekerasan atau pemberatan unsur pasal"),
        (["aniaya", "pukul", "hajar", "luka", "visum", "penganiayaan"],
         "tindak pidana penganiayaan luka atau rasa sakit visum et repertum hak korban"),
        (["pencemaran nama baik", "fitnah", "hoaks", "sosmed", "unggahan", "ite"],
         "pencemaran nama baik kritik kepentingan umum dan ketentuan pidana terkait"),
        (["narkoba", "sabu", "ganja", "narkotika", "rehab", "rehabilitasi"],
         "tindak pidana narkotika penyalahguna peredaran gelap asesmen rehabilitasi"),
    ]
    for keys, expanded in mappings:
        if any(k in ql for k in keys):
            if expanded not in queries:
                queries.append(expanded)

    return queries[:6]

def system_prompt(english):
    if english:
        return (
            "You are a legal literacy assistant for MelekPidana. Users may write casually, with typos, or figurative phrasing. "
            "Clarify the intended meaning in plain, accessible terms based strictly on CONTEXT, without fabricating articles or penalties. "
            "Provide a clear, structured, and detailed explanation of relevant articles (pasal), victim rights, perpetrator/defendant rights, "
            "and sanctions when present in CONTEXT, citing sources like [1], [2]."
        )
    return (
        "Anda asisten literasi hukum pidana Indonesia untuk portal MelekPidana. Pengguna boleh memakai bahasa sehari-hari, bahasa gaul, typo, atau ungkapan berkias/bermakna konteks tertentu. "
        "Tugas Anda: 1) Pahami maksud asli di balik pertanyaan dan kata kunci pengguna, serta jelaskan istilah atau maknanya dengan bahasa baku KBBI dan bahasa sehari-hari yang gampang dipahami. "
        "2) Berikan penjelasan yang rinci dan terstruktur berdasarkan KONTEKS yang tersedia mengenai pasal/aturan yang relevan, unsur atau duduk perkaranya, hak korban, hak tersangka/terdakwa/pelaku, serta ancaman pidana atau sanksi jika memang tercantum di KONTEKS. "
        "3) Jangan mengarang nomor pasal, ancaman penjara, denda, atau aturan yang tidak ada di KONTEKS. Jika rincian tertentu (seperti lama penjara, denda, atau hak) tidak tercantum jelas di dokumen, sampaikan secara wajar dan ringkas tanpa mengulang frasa 'tidak disebutkan' berulang-ulang di tiap baris. "
        "4) Tutup dengan kesimpulan singkat dan langkah edukatif/bantuan hukum yang relevan. Gunakan rujukan [1], [2], dst. sesuai sumber KONTEKS. Teks '13' pada penambahan pidana berarti sepertiga. Denda dikenakan pada pelaku, bukan korban."
    )

@app.get("/health")
def health():
    return {"status": "ok", "chunks": get_collection(client).count(), "model": CHAT_MODEL}


@app.post("/chat")
def chat(body: ChatInput, request: Request):
    ip = request.client.host if request.client else "?"
    if limited(ip):
        raise HTTPException(status_code=429, detail="Terlalu banyak pertanyaan. Tunggu sebentar.")

    question = body.question.strip()
    if len(question) < 3:
        raise HTTPException(status_code=422, detail="Pertanyaan minimal 3 karakter.")

    english = body.lang.lower().startswith("en")
    disclaimer = DISCLAIMER_EN if english else DISCLAIMER_ID

    collection = get_collection(client)
    if collection.count() == 0:
        raise HTTPException(
            status_code=503,
            detail="Knowledge base masih kosong. Jalankan python ingest.py setelah menaruh dokumen di folder docs.",
        )

    try:
        question = pahami(question, request.client.host)
        sub_queries = build_search_queries(question)
        q_vectors = embedding_vectors(sub_queries)

        best_by_doc: dict[str, dict] = {}
        per_query_k = max(2, min(TOP_K, collection.count()))

        for qv in q_vectors:
            res = collection.query(
                query_embeddings=[qv],
                n_results=per_query_k,
                include=["documents", "metadatas", "distances"],
            )
            for content, meta, dist in zip(res["documents"][0], res["metadatas"][0], res["distances"][0]):
                if not content or not meta or dist is None:
                    continue
                sim = 1.0 - float(dist)
                if sim < max(0.0, float(MIN_SIMILARITY) - 0.05):
                    continue
                label = meta.get("source", "")
                if meta.get("pasal"):
                    label += f", {meta['pasal']}"
                if meta.get("page", 0) > 0:
                    label += f" (hlm. {meta['page']})"

                prev = best_by_doc.get(content)
                if prev is None or sim > prev["sim_raw"]:
                    best_by_doc[content] = {
                        "label": label,
                        "text": content,
                        "sim_raw": sim,
                        "similarity": round(sim, 3),
                    }

        matches = sorted(best_by_doc.values(), key=lambda item: item["sim_raw"], reverse=True)[:TOP_K]

        if not matches:
            return {"answer": NOT_FOUND_EN if english else NOT_FOUND_ID, "sources": [], "disclaimer": disclaimer}

        matches = tambah_hak(matches, collection, embedding_vectors)
        context_parts = []
        total_chars = 0
        for i, m in enumerate(matches, 1):
            piece = f"[{i}] Sumber: {m['label']}\n{m['text'][:1200]}"
            if total_chars + len(piece) > 6500 and context_parts:
                break
            context_parts.append(piece)
            total_chars += len(piece)
        context = "\n\n".join(context_parts)

        prompt = f"KONTEKS:\n{context}\n\nPERTANYAAN:\n{question}"
        response = requests.post(
            f"{OLLAMA_URL}/api/chat",
            json={
                "model": CHAT_MODEL,
                "stream": False,
                "think": False,
                "options": {"temperature": 0.1, "num_ctx": 2560, "num_predict": 512, "num_gpu": NUM_GPU},
            "keep_alive": -1,
                "messages": [
                    {"role": "system", "content": system_prompt(english)},
                    {"role": "user", "content": prompt},
                ],
            },
            timeout=600,
        )
        response.raise_for_status()
        answer = response.json().get("message", {}).get("content", "").strip()
        if not answer:
            raise RuntimeError("Ollama tidak menghasilkan jawaban")
        return {
            "answer": answer,
            "sources": [{"number": i, "label": m["label"], "similarity": m["similarity"]} for i, m in enumerate(matches, 1)],
            "disclaimer": disclaimer,
        }
    except requests.RequestException as error:
        raise HTTPException(
            status_code=502,
            detail="Tidak bisa terhubung ke Ollama. Pastikan Ollama aktif dan kedua model sudah diunduh.",
        ) from error
