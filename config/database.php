<?php
/**
 * Конфигурация подключения к базе данных
 */

// Настройки подключения к БД
define('DB_HOST', 'localhost');      // Хост БД
define('DB_NAME', 'student_grades_db'); // Имя БД
define('DB_USER', 'root');            // Пользователь БД
define('DB_PASSWORD', '');            // Пароль БД (по умолчанию пустой)
define('DB_CHARSET', 'utf8mb4');

/**
 * Получить соединение с базой данных
 * @return PDO - объект подключения к БД
 */
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);
        return $pdo;
        
    } catch (PDOException $e) {
        // В случае ошибки выводим информацию
        die("Ошибка подключения к базе данных: " . $e->getMessage());
    }
}

