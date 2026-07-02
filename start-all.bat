@echo off
start "Laravel Server" cmd /k "php artisan serve --host=0.0.0.0 --port=8000"
start "Electron App"   cmd /k "cd electron-app && npm start"