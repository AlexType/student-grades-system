<?php
/**
 * Общие вспомогательные функции
 */

/**
 * Очистка входных данных от HTML тегов и спец. символов
 * @param string $data - входные данные
 * @return string - очищенные данные
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Валидация email
 * @param string $email - email для проверки
 * @return bool - true если валидный
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Валидация логина (латинские буквы, цифры, длина 3-20)
 * @param string $login - логин для проверки
 * @return bool - true если валидный
 */
function validateLogin($login) {
    return preg_match('/^[a-zA-Z0-9]{3,20}$/', $login) === 1;
}

/**
 * Форматирование даты для отображения
 * @param string $date - дата в формате Y-m-d или timestamp
 * @return string - отформатированная дата
 */
function formatDate($date) {
    $timestamp = is_numeric($date) ? $date : strtotime($date);
    return date('d.m.Y', $timestamp);
}

/**
 * Форматирование даты и времени
 * @param string $datetime - дата и время
 * @return string - отформатированная дата и время
 */
function formatDateTime($datetime) {
    return date('d.m.Y H:i', strtotime($datetime));
}

/**
 * Редирект на указанный URL
 * @param string $url - URL для редиректа
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Получить значение из GET или POST запроса
 * @param string $key - ключ
 * @param mixed $default - значение по умолчанию
 * @return mixed - значение параметра
 */
function getRequest($key, $default = null) {
    if (isset($_GET[$key])) {
        return sanitizeInput($_GET[$key]);
    }
    if (isset($_POST[$key])) {
        return sanitizeInput($_POST[$key]);
    }
    return $default;
}

/**
 * Получить текущий URL
 * @return string - текущий URL
 */
function getCurrentUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Запуск сессии если еще не запущена
 */
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Получить сообщение об ошибке или успехе
 * @param bool $clearAfterGet - очищать после получения
 * @return array|null - массив ['type' => 'success|error', 'message' => '']
 */
function getFlashMessage($clearAfterGet = true) {
    startSession();
    
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        if ($clearAfterGet) {
            unset($_SESSION['flash_message']);
        }
        return $message;
    }
    
    return null;
}

/**
 * Установить сообщение об ошибке или успехе
 * @param string $type - тип сообщения (success, error, info, warning)
 * @param string $message - текст сообщения
 */
function setFlashMessage($type, $message) {
    startSession();
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Вывести сообщение об ошибке или успехе в HTML
 */
function displayFlashMessage() {
    $flash = getFlashMessage();
    if ($flash) {
        $type = $flash['type'];
        $message = htmlspecialchars($flash['message']);
        
        $alertClass = 'alert-success';
        if ($type === 'error') $alertClass = 'alert-danger';
        if ($type === 'warning') $alertClass = 'alert-warning';
        if ($type === 'info') $alertClass = 'alert-info';
        
        echo "<div class='alert {$alertClass}' role='alert'>{$message}</div>";
    }
}

/**
 * Вычислить среднее значение из массива чисел
 * @param array $values - массив чисел
 * @return float - среднее значение
 */
function calculateAverage($values) {
    if (empty($values)) {
        return 0;
    }
    return round(array_sum($values) / count($values), 2);
}

