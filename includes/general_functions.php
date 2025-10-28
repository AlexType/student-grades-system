<?php
// Общие функции системы

/**
 * Запуск сессии, если она еще не запущена
 */
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Перенаправление на указанную страницу
 * @param string $url
 */
function redirect($url) {
    header("Location: $url");
    exit;
}

/**
 * Получение значения из массива с безопасной обработкой
 * @param array $array
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
function getValue($array, $key, $default = '') {
    return isset($array[$key]) ? $array[$key] : $default;
}

/**
 * Экранирование HTML-символов для безопасности
 * @param string $string
 * @return string
 */
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Форматирование даты
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'd.m.Y') {
    return date($format, strtotime($date));
}

/**
 * Получение текстового значения для типа оценки
 * @param string $type
 * @return string
 */
function getGradeTypeLabel($type) {
    $labels = [
        'exam' => 'Экзамен',
        'test' => 'Зачет',
        'coursework' => 'Курсовая работа',
        'practice' => 'Практика'
    ];
    return $labels[$type] ?? $type;
}

/**
 * Получение класса CSS для оценки
 * @param float $grade
 * @return string
 */
function getGradeClass($grade) {
    if ($grade >= 5) return 'grade-excellent';
    if ($grade >= 4) return 'grade-good';
    if ($grade >= 3) return 'grade-satisfactory';
    return 'grade-poor';
}

/**
 * Проверка валидации пароля
 * @param string $password
 * @return bool
 */
function isPasswordValid($password) {
    return strlen($password) >= 6;
}

/**
 * Генерация случайного токена
 * @param int $length
 * @return string
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}
?>
