@echo off
cd /d "%~dp0"
if not exist venv python -m venv venv
call venv\Scripts\activate.bat
python -m pip install --upgrade pip
python -m pip install -r requirements.txt
if errorlevel 1 (
  echo.
  echo GAGAL memasang paket. Baca pesan galat di atas.
  pause
  exit /b 1
)
echo.
echo Selesai. Data vektor sudah ikut, jadi TIDAK perlu ingest.bat. Selanjutnya jalankan start.bat
pause