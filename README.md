# MelekPidana

Portal edukasi hukum pidana Indonesia (tema WordPress buatan sendiri) dengan chatbot RAG lokal.

Isi repo:
- `tema/melekpidana/` : tema WordPress
- (backend chatbot belum ikut di repo ini)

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
1. Pasang Python 3 (centang *Add python.exe to PATH*) dan Ollama (https://ollama.com).
2. Unduh model, satu per satu: `ollama pull NAMA-MODEL`. Model yang dipakai:

```
NAME                     ID              SIZE      MODIFIED    
embeddinggemma:latest    85462619ee72    621 MB    2 weeks ago    
qwen3:1.7b               8f68893c685c    1.4 GB    2 weeks ago    
```
3. Di folder `rag-melekpidana`: jalankan `setup.bat` sekali, lalu `start.bat` dan biarkan jendelanya terbuka.
4. Buka website dan klik **Tanya kasusmu**. Butuh RAM sekitar 8 GB.


## Catatan
Riwayat percakapan chatbot tersimpan di browser masing-masing (tidak di repo).