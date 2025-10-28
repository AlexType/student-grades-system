@echo off
chcp 65001 >nul
echo ========================================
echo Запуск веб-сервера
echo ========================================
echo.

:: Проверка XAMPP
if exist "C:\xampp\apache_start.bat" (
    echo Запуск Apache и MySQL (XAMPP)...
    call "C:\xampp\apache_start.bat"
    call "C:\xampp\mysql_start.bat"
    timeout /t 3 /nobreak >nul
    echo Сервер запущен!
    echo.
    echo Открываю проект в браузере...
    start http://localhost/student-grades-system/login.php
    goto :end
)

:: Проверка OpenServer
if exist "C:\OpenServer" (
    echo Запустите OpenServer через панель управления!
    echo Проект: http://localhost/student-grades-system/
    goto :end
)

echo Веб-сервер не найден!
echo Установите XAMPP или OpenServer
pause

:end

