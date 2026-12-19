"""Pemecah teks peraturan per pasal. Murni Python, tanpa dependensi."""
import re

from settings import CHUNK_CHARS, CHUNK_OVERLAP

PASAL_RE = re.compile(r"^\s*Pasal\s+(\d+[A-Za-z]?)\s*$", re.IGNORECASE)
BAB_RE = re.compile(r"^\s*BAB\s+([IVXLCDM]+|\d+)\b.*$", re.IGNORECASE)


def clean(text):
    return re.sub(r"[ \t]+", " ", text or "").strip()


def pieces(text, size=CHUNK_CHARS, overlap=CHUNK_OVERLAP):
    """Potong teks panjang per ~size karakter, menghindari memotong di tengah kata."""
    text = re.sub(r"\s+", " ", text or "").strip()
    start = 0
    while start < len(text):
        end = min(start + size, len(text))
        if end < len(text):
            split = text.rfind(" ", start + size // 2, end)
            if split > start:
                end = split
        part = text[start:end].strip()
        if part:
            yield part
        if end >= len(text):
            break
        start = max(start + 1, end - overlap)


def split_by_pasal(pages):
    """pages: iterable of (nomor_halaman, teks). Mengembalikan daftar dict
    {pasal, bab, page, text}. Satu pasal = satu potongan (dipecah lagi bila terlalu panjang).
    Teks sebelum pasal pertama (pembukaan, penjelasan) dipotong biasa dengan pasal=''.
    """
    blocks = []
    cur = {"pasal": "", "bab": "", "page": 0, "lines": []}
    bab = ""

    def flush():
        text = clean("\n".join(cur["lines"]))
        # Judul BAB atau teks pendek tanpa pasal bukan konten; lewati.
        if text and (cur["pasal"] or len(text) >= 80):
            blocks.append({"pasal": cur["pasal"], "bab": cur["bab"], "page": cur["page"], "text": text})

    for page, text in pages:
        for line in (text or "").splitlines():
            if not line.strip():
                continue
            m = PASAL_RE.match(line)
            if m:
                flush()
                cur = {"pasal": "Pasal " + m.group(1), "bab": bab, "page": page, "lines": []}
                continue
            if BAB_RE.match(line):
                flush()
                bab = clean(line)
                cur = {"pasal": "", "bab": bab, "page": page, "lines": [line]}
                continue
            cur["lines"].append(line)
            if not cur["page"]:
                cur["page"] = page
    flush()

    out = []
    for b in blocks:
        text = b["text"]
        if len(text) <= CHUNK_CHARS:
            out.append(b)
        else:
            for part in pieces(text):
                out.append({**b, "text": part})
    return out
