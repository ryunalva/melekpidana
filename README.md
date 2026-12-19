# MelekPidana

Portal edukasi hukum pidana Indonesia (tema WordPress buatan sendiri) dengan chatbot RAG lokal.

Isi repo:
- `tema/melekpidana/` : tema WordPress
- `rag-melekpidana/` : backend chatbot (FastAPI + Ollama + ChromaDB), lengkap dengan data vektor dan dokumen undang-undang

Repo ini tidak berisi database, akun, atau sandi WordPress. Kamu membuat WordPress sendiri di komputermu.

## 1. Website (XAMPP)
1. Pasang XAMPP, lalu Start **Apache** dan **MySQL**.
2. Unduh WordPress dari https://wordpress.org/download/ dan ekstrak ke `C:\xampp\htdocs\melekpidana\`.
3. Buat database (PowerShell):
   `C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE melekpidana CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"`
4. Buka http://localhost/melekpidana/ dan ikuti pemasangan: database `melekpidana`, pengguna `root`, sandi kosong,
   host `localhost`. Buat akun admin milikmu sendiri.
5. Salin folder `tema/melekpidana` dari repo ini ke `C:\xampp\htdocs\melekpidana\wp-content\themes\`.
6. Di dasbor: Tampilan > Tema > **Aktifkan** MelekPidana (halaman dan menu dibuat otomatis), lalu
   Pengaturan > Permalink > Simpan Perubahan satu kali.

Tema butuh WordPress 6.3 atau lebih baru.

## 2. Chatbot
Chatbot hanya tampil kalau alamat situs `localhost` atau `127.0.0.1`.

1. Pasang Python **3.12.10** (samakan minor-nya, mis. 3.12.x; centang *Add python.exe to PATH*) dan Ollama (https://ollama.com).
2. Unduh dua model. Keduanya wajib, dan embedding harus persis `embeddinggemma` karena data vektor dibuat dengannya: `ollama pull qwen3:1.7b` dan `ollama pull embeddinggemma`.
3. Di folder `rag-melekpidana` jalankan `setup.bat` **sekali** (butuh internet, beberapa menit).
4. Jalankan `start.bat` setiap kali mau memakai chatbot, dan biarkan jendelanya terbuka.
5. **Jangan jalankan `ingest.bat`.** Data vektor sudah ikut di `chroma_data`, jadi pesan "jalankan ingest.bat" di akhir `setup.bat` boleh diabaikan. Ingest hanya perlu kalau kamu menambah dokumen baru di folder `docs`.
6. Buka http://localhost/melekpidana/ (bukan alamat lain) dan klik **Tanya kasusmu**.

Butuh RAM sekitar 8 GB. Chatbot berjalan di CPU, jadi pertanyaan pertama lambat karena model baru dimuat.

Kalau galat: pastikan Ollama sedang berjalan, `start.bat` masih terbuka, dan alamat di browser memakai `localhost`.

## Catatan
Riwayat percakapan chatbot tersimpan di browser masing-masing (tidak di repo).
## Memperbarui tema
Kalau kamu sudah memasang tema ini dan ada versi baru di GitHub, tarik perubahannya lalu salin ulang temanya. `git pull` saja tidak cukup, karena tema yang dipakai WordPress adalah salinan di folder `htdocs`.

Di folder repo hasil clone, jalankan di PowerShell:

    git pull
    robocopy "tema\melekpidana" "C:\xampp\htdocs\melekpidana\wp-content\themes\melekpidana" /E

Lalu buka http://localhost/melekpidana/ dan muat ulang satu halaman.

Kalau halaman seperti `/pendapat-ahli/` masih "tidak ditemukan":
1. Buka Pengaturan > Permalink > Simpan Perubahan satu kali.
2. Kalau semua halaman selain beranda ikut "tidak ditemukan", aktifkan mod_rewrite di Apache XAMPP: di `C:\xampp\apache\conf\httpd.conf` pastikan baris `LoadModule rewrite_module modules/mod_rewrite.so` tidak diawali `#`, dan di blok `<Directory "C:/xampp/htdocs">` tertulis `AllowOverride All`. Lalu restart Apache dari XAMPP Control Panel.
