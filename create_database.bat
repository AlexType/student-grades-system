@echo off
chcp 65001 >nul
echo ========================================
echo Создание базы данных
echo ========================================
echo.

echo Попытка подключения к MySQL...
mysql -u root -e "SELECT 1" >nul 2>&1

if errorlevel 1 (
    echo.
    echo Не удается подключиться к MySQL!
    echo.
    echo Возможные причины:
    echo 1. MySQL не запущен
    echo 2. Требуется пароль для пользователя root
    echo.
    echo Если нужен пароль, введите команду вручную:
    echo mysql -u root -p ^< database\database.sql
    echo.
    echo Или создайте базу через phpMyAdmin:
    echo 1. Откройте http://localhost/phpmyadmin
    echo 2. Нажмите "Создать"
    echo 3. Имя: student_grades_db
    echo 4. Кодировка: utf8mb4_unicode_ci
    echo 5. Нажмите "Создать"
    echo 6. Выберите базу → Вкладка "Импорт" → database\database.sql
    echo.
    pause
    exit
)

echo Создание базы данных student_grades_db...
mysql -u root -e "DROP DATABASE IF EXISTS student_grades_db;"
mysql -u root -e "CREATE DATABASE student_grades_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

if errorlevel 1 (
    echo Ошибка создания базы данных!
    pause
    exit
)

echo Импорт структуры и данных...
mysql -u root student_grades_db < database\database.sql

if errorlevel 1 (
    echo Ошибка импорта данных!
    pause
    exit
)

echo.
echo ========================================
echo База данных успешно создана!
echo ========================================
echo.
echo База данных: student_grades_db
echo Создано таблиц: 7
echo Тестовых записей: добавлены
echo.
pause

