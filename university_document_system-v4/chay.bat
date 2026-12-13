@echo off
cd /d "%~dp0"
set "PHP=php"
where php >nul 2>nul && goto run
for /d %%D in (C:\wamp64\bin\php\php8.3* C:\wamp64\bin\php\php8.4* C:\wamp64\bin\php\php8.5*) do set "PHP=%%D\php.exe"
:run
"%PHP%" artisan config:clear
echo Mo trinh duyet: http://localhost:8000
start "" http://localhost:8000
"%PHP%" -d upload_max_filesize=25M -d post_max_size=30M artisan serve
pause
