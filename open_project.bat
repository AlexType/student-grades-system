@echo off
chcp 65001 >nul
echo Открытие проекта...
echo.

:: Проверка XAMPP
if exist "C:\xampp\htdocs\student-grades-system" (
    start http://localhost/student-grades-system/login.php
    goto :end
)

:: Проверка OpenServer
if exist "C:\OpenServer\domains\student-grades-system" (
    start http://localhost/student-grades-system/login.php
    goto :end
)

:: Текущая директория
if exist "login.php" (
    echo Запуск встроенного PHP сервера...
    start http://localhost:8000/login.php
    echo Сервер запущен на порту 8000
    echo Для остановки нажмите Ctrl+C
    php -S localhost:8000
) else (
    echo Файл login.php не найден!
    echo Убедитесь, что вы находитесь в директории проекта
    pause
)

:end

