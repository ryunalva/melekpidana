@echo off
cd /d "%~dp0"
call venv\Scripts\activate.bat
echo Backend chatbot jalan di http://127.0.0.1:8000  (tutup jendela ini untuk menghentikan)
python -m uvicorn main:app --host 127.0.0.1 --port 8000
pause
