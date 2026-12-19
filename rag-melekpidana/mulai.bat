@echo off
setlocal
cd /d "%~dp0"
title Asisten hukum - backend lokal

echo [1/5] Memeriksa Ollama...
curl -s -o nul http://127.0.0.1:11434/api/tags
if errorlevel 1 goto ollama_mati

echo [2/5] Memeriksa model...
ollama list | findstr /i "qwen3" >nul
if errorlevel 1 goto model_qwen
ollama list | findstr /i "embeddinggemma" >nul
if errorlevel 1 goto model_embed

echo [3/5] Menyiapkan Python...
where python >nul 2>nul
if errorlevel 1 goto python_hilang
if not exist venv\Scripts\python.exe python -m venv venv
if errorlevel 1 goto gagal
call venv\Scripts\activate.bat
if exist venv\.siap goto indeks
pip install -r requirements.txt
if errorlevel 1 goto gagal
echo ok> venv\.siap

:indeks
if exist venv\.diindeks goto jalan
echo [4/5] Membaca dokumen di folder docs (pertama kali, bisa lama)...
python ingest.py
if errorlevel 1 goto gagal
echo ok> venv\.diindeks

:jalan
echo [5/5] Asisten menyala di http://127.0.0.1:8000
echo Biarkan jendela ini tetap terbuka. Tutup jendela ini untuk mematikan asisten.
python -m uvicorn main:app --host 127.0.0.1 --port 8000
goto selesai

:ollama_mati
echo.
echo Ollama belum menyala. Buka aplikasi Ollama dari menu Start, tunggu ikon domba muncul di dekat jam, lalu jalankan file ini lagi.
goto selesai
:model_qwen
echo.
echo Model qwen3:1.7b belum ada. Jalankan di terminal: ollama pull qwen3:1.7b
goto selesai
:model_embed
echo.
echo Model embeddinggemma belum ada. Jalankan di terminal: ollama pull embeddinggemma
goto selesai
:python_hilang
echo.
echo Python tidak ditemukan. Pasang Python 3.12 dan centang Add python.exe to PATH.
goto selesai
:gagal
echo.
echo Ada langkah yang gagal. Baca pesan merah di atas lalu kirim screenshot-nya.

:selesai
pause
