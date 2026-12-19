import pypdf, glob, os
for f in sorted(glob.glob("docs/*.pdf")):
    r = pypdf.PdfReader(f)
    n = len(r.pages)
    idx = [n // 4, n // 2, (3 * n) // 4]
    teks = " ".join((r.pages[i].extract_text() or "") for i in idx)
    kata = teks.split()
    tunggal = sum(1 for k in kata if len(k) == 1 and k.isalpha())
    rasio = tunggal / len(kata) if kata else 1
    status = "OK" if len(teks) > 1500 and rasio < 0.15 else "CEK MANUAL"
    print(f"{os.path.basename(f)[:40]:40} hal={n:4} karakter={len(teks):6} huruf-tunggal={rasio:.0%} -> {status}")
