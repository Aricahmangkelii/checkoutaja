@echo off
cd /d "%~dp0"
if not exist artisan (
  echo GAGAL: file ini harus ada di folder utama proyek ^(sejajar dengan artisan^).
  pause
  exit /b 1
)
findstr /C:"WHATSAPP_ADMIN" .env >nul 2>&1 || (
  echo.>>.env
  echo WHATSAPP_ADMIN=6281234567890>>.env
)
php artisan config:clear
php artisan view:clear
echo.
echo Selesai. Ganti nomor WhatsApp di file .env (WHATSAPP_ADMIN), lalu jalankan:
echo   php artisan migrate:fresh --seed   ^(PERHATIAN: menghapus semua data^)
pause
