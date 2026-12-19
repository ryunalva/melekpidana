# Mengunduh PDF resmi ke folder docs. Jalankan lewat unduh-dokumen.bat
$ErrorActionPreference = 'Stop'
$docs = Join-Path $PSScriptRoot 'docs'
New-Item -ItemType Directory -Force $docs | Out-Null

$items = @(
  @{ Name = 'KUHP UU 1 Tahun 2023.pdf'; Url = 'https://jdih.setkab.go.id/puu/buka_puu/176887/UU_Nomor_1_Tahun_2023.pdf' }
)

foreach ($it in $items) {
  $out = Join-Path $docs $it.Name
  Write-Host ('Mengunduh ' + $it.Name + ' ...')
  try {
    Invoke-WebRequest -Uri $it.Url -OutFile $out -UserAgent 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/124 Safari/537.36' -TimeoutSec 300
    $head = [System.IO.File]::ReadAllBytes($out)[0..3]
    $isPdf = ([System.Text.Encoding]::ASCII.GetString($head) -eq '%PDF')
    if (-not $isPdf) { Remove-Item $out -Force; throw 'Isi unduhan bukan PDF (situs mungkin menolak).' }
    Write-Host ('  OK: ' + [math]::Round((Get-Item $out).Length / 1MB, 1) + ' MB')
  } catch {
    Write-Host ('  GAGAL: ' + $_.Exception.Message) -ForegroundColor Red
    Write-Host '  Unduh manual lewat browser (lihat docs\CARA-ISI-DOKUMEN.txt).'
  }
}
Write-Host ''
Write-Host 'Selesai. Dokumen lain (KUHAP, perdata, bantuan hukum) diunduh manual, lihat docs\CARA-ISI-DOKUMEN.txt'
Write-Host 'Lalu jalankan ingest.bat (atau hapus venv\.diindeks lalu jalankan mulai.bat).'
