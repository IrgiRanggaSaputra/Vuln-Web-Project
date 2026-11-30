@echo off
echo Mereset database dan berkas upload...
if exist app\data\app.db del /f /q app\data\app.db
for /f "delims=" %%i in ('dir /b app\uploads 2^>nul') do del /f /q "app\uploads\%%i"
echo Reset selesai! Database akan di-generate ulang otomatis saat aplikasi dibuka.
pause
