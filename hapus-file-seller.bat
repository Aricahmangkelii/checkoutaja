@echo off
cd /d "%~dp0"
echo Menghapus file seller yang tidak terpakai...
if exist "app\Http\Controllers\SellerController.php" del /q "app\Http\Controllers\SellerController.php"
if exist "resources\views\seller" rmdir /s /q "resources\views\seller"
if exist "resources\views\pembeli\pembeli.blade.php" del /q "resources\views\pembeli\pembeli.blade.php"
echo.
echo Membersihkan cache Laravel...
php artisan route:clear
php artisan view:clear
php artisan optimize:clear
echo.
echo Selesai. Silakan refresh browser (Ctrl+F5).
pause
