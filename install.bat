@echo off
chcp 65001 >nul
echo ========================================================================
echo   АВТОМАТИЧЕСКАЯ УСТАНОВКА СИСТЕМЫ УЧЕТА УСПЕВАЕМОСТИ
echo ========================================================================
echo.

REM Проверка наличия XAMPP
if not exist "C:\xampp" (
    echo [ОШИБКА] XAMPP не найден!
    echo Пожалуйста, установите XAMPP с https://www.apachefriends.org/
    echo.
    pause
    exit /b 1
)

echo [OK] XAMPP найден
echo.

REM Создание папки в htdocs
echo [1/4] Копирование файлов проекта...
if not exist "C:\xampp\htdocs\student-grades-system" (
    mkdir "C:\xampp\htdocs\student-grades-system"
)
xcopy /E /I /Y /Q /EXCLUDE:install.log "%~dp0*" "C:\xampp\htdocs\student-grades-system\"
echo [OK] Файлы скопированы!
echo.

REM Импорт базы данных
echo [2/4] Создание базы данных...
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS student_grades_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>nul
if %errorlevel% neq 0 (
    echo [ПРОБЛЕМА] Не удалось создать базу данных
    echo Попробуйте запустить MySQL в XAMPP Control Panel
    echo.
    pause
    exit /b 1
)
echo [OK] База данных создана!
echo.

echo [3/4] Импорт данных...
C:\xampp\mysql\bin\mysql.exe -u root student_grades_db < "%~dp0sql\database.sql" 2>nul
if %errorlevel% neq 0 (
    echo [ВНИМАНИЕ] Возможна проблема с импортом данных
    echo Рекомендуется импортировать через phpMyAdmin
    echo Откройте http://localhost/phpmyadmin
) else (
    echo [OK] Данные импортированы!
)
echo.

echo [4/4] Проверка установки...
if exist "C:\xampp\htdocs\student-grades-system\login.php" (
    echo [OK] Установка завершена успешно!
) else (
    echo [ОШИБКА] Файлы не скопированы
    echo.
    pause
    exit /b 1
)

echo.
echo ========================================================================
echo   УСТАНОВКА ЗАВЕРШЕНА!
echo ========================================================================
echo.
echo Адрес системы: http://localhost/student-grades-system/
echo.
echo Тестовые учетные данные:
echo   Администратор: admin / 123456
echo   Преподаватель: teacher1 / 123456
echo   Студент: student1 / 123456
echo.
echo Открыть в браузере? (Y/N)
set /p choice=
if /i "%choice%"=="y" (
    start http://localhost/student-grades-system/login.php
)
echo.
pause

