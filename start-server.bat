@echo off
chcp 65001 >nul
cd /d "%~dp0"
echo Запускаю портфолио на http://127.0.0.1:8080
echo Не закрывайте это окно, пока работаете с сайтом.
start "" chrome "http://127.0.0.1:8080/"
"C:\OSPanel\modules\PHP-8.3\php.exe" -d upload_max_filesize=20M -d post_max_size=25M -S 127.0.0.1:8080 -t .
pause
