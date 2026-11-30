@echo off
echo ========================================================
echo  Menjalankan DILAPOK Lab di Localhost (Port 8000)
echo  Buka browser: http://127.0.0.1:8000
echo  Tekan Ctrl+C untuk menghentikan server.
echo ========================================================
php -S 127.0.0.1:8000 -t app
