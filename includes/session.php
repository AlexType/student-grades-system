<?php
// Управление сессиями
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Проверка авторизации пользователя
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

/**
 * Получение роли текущего пользователя
 * @return string|null
 */
function getUserRole() {
    return $_SESSION['role'] ?? null;
}

/**
 * Получение ID текущего пользователя
 * @return int|null
 */
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Проверка прав доступа
 * @param array $allowedRoles Массив разрешенных ролей
 * @return bool
 */
function hasAccess($allowedRoles) {
    if (!isLoggedIn()) {
        return false;
    }
    return in_array($_SESSION['role'], $allowedRoles);
}

/**
 * Завершение сессии
 */
function logout() {
    $_SESSION = array();
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time()-3600, '/');
    }
    session_destroy();
}

/**
 * Установка пользователя в сессию
 * @param int $userId
 * @param string $role
 */
function setUser($userId, $role) {
    $_SESSION['user_id'] = $userId;
    $_SESSION['role'] = $role;
}
?>
