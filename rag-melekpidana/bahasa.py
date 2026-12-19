import re
import time

KAMUS = {
    r"sabu|ganja|narkoba|inex|ekstasi": "narkotika",
    r"pengedar|ngedar\w*|bandar": "mengedarkan menjual narkotika",
    r"penikmat\w*|pemakai\w*|make|nyabu|ngefly": "penyalahguna narkotika",
    r"nyolong|maling|nyuri|colong|jambret|begal": "pencurian",
    r"bunuh\w*|ngebunuh|habisin|abisin": "pembunuhan merampas nyawa",
    r"mukul\w*|dipukul|gebuk\w*|digebukin|nonjok|bacok\w*": "penganiayaan",
    r"nipu|ditipu|penipu|tipu\w*": "penipuan",
    r"ngehina|dihina|fitnah|ngatain|dikatain": "pencemaran nama baik",
    r"nyogok|suap|korupsi|korup": "tindak pidana korupsi",
    r"ortu|bokap|nyokap": "ayah ibu",
}
TERAKHIR = {}


def pahami(pertanyaan, pengguna):
    teks = pertanyaan.lower()
    istilah = [arti for pola, arti in KAMUS.items() if re.search(rf"\b(?:{pola})\b", teks)]
    lama = TERAKHIR.get(pengguna)
    # pertanyaan pendek tanpa topik = lanjutan dari pertanyaan sebelumnya
    if not istilah and len(teks.split()) <= 6 and lama and time.time() - lama[1] < 300:
        return f"{lama[0]} Pertanyaan lanjutan: {pertanyaan}"
    hasil = f"{pertanyaan} (istilah hukum: {', '.join(istilah)})" if istilah else pertanyaan
    TERAKHIR[pengguna] = (hasil, time.time())
    return hasil