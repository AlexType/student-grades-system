@echo off
chcp 65001 >nul
echo ========================================
echo Автоматическая установка проекта
echo ========================================
echo.

:: Проверка XAMPP
if exist "C:\xampp\htdocs\" (
    echo [1/4] Найден XAMPP
    set XAMPP_PATH=C:\xampp
    goto :setup_xampp
)

:: Проверка OpenServer
if exist "C:\OpenServer\domains\" (
    echo [1/4] Найден OpenServer
    set OPENSERVER_PATH=C:\OpenServer
    goto :setup_openserver
)

echo KendНе найден XAMPP или OpenServer!
echo Установите XAMPP или OpenServer и запустите скрипт снова
pause
exit

:setup_xampp
echo [2/4] Копирование проекта в XAMPP...
set "PROJECT_SOURCE=%~dp0"
set "PROJECT_DEST=C:\xampp\htdocs\student-grades-system"

if exist "%PROJECT_DEST%" (
    echo Удаление старой версии...
    rmdir /S /Q "%PROJECT_DEST%"
)

xcopy /E /I /Y "%PROJECT_SOURCE%*" "%PROJECT_DEST%"
echo Проект скопирован!

:: Запуск Apache и MySQL
echo [3/4] Запуск Apache и MySQL...
call "%XAMPP_PATH%\apache_start.bat" 2>nul
call "%XAMPP_PATH%\mysql_start.bat" 2>nul

timeout /t 3 /nobreak >nulrd

goto :create_database

:setup_openserver
echo [2/4] Копирование проекта в OpenServer...
set "PROJECT_SOURCE=%~dp0"
set "PROJECT_DEST=C:\OpenServer\domains\student-grades-system"

if exist "%PROJECT_DEST%" (
    rmdir /S /Q "%PROJECT_DEST%"
)

xcopy /E /I /Y "%PROJECT_SOURCE%*" "%PROJECT_DEST%"
echo Проект скопирован!
echo Запустите OpenServer вручную!
goto :create_database

:create_database
echo [4/4] Создание базы данных...
echo.

:: Проверка доступности MySQL
mysql -u root -e "SELECT 1" >nul 2>&1
if errorlevel 1 (
    echo Не удается подключиться к MySQL!
    echo Возможно, MySQL не запущен или нужен пароль
    echo.
    echo Создайте базу данных вручную через phpMyAdmin:
    echo 1. Откройте http://localhost/phpmyadmin
    echo 2. Нажмите "Создать"
    echo 3. Имя: student_grades_db
    echo 4. Кодировка: utf8mb4_unicode_ci
    echo 5. Импортируйте файл database\database.sql
    goto :done
)

echo Создание базы данных...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS student_grades_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul

echo Импорт данных...
mysql -u root student_grades_db < "database\database.sql" 2>nul

if errorlevel 1 (
    echo Ошибка импорта данных!
    echo Импортируйте вручную через phpMyAdmin: database\database.sql
) else (
    echo База данных создана и заполнена!
)

:done
echo.
echo ========================================
echo Установка завершена!
echo ========================================
echo.
echo Откройте проект в браузере:
echo http://localhost/student-grades-system/
echo.
echo Данные для входа:
echo Admin: admin / password
echo.
pause

:: Автоматическое открытие браузера
start http://localhost/student-grades-system/login.php

