<?php
/**
 * Функции для работы с авторизацией и регистрацией
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/general_functions.php';

/**
 * Регистрация нового пользователя
 * @param string $login - логин
 * @param string $email - email
 * @param string $password - пароль
 * @param string $role - роль (student, teacher, admin)
 * @return array - массив с результатом ['success' => bool, 'message' => string]
 */
function registerUser($login, $email, $password, $role = 'student') {
    try {
        $pdo = getDBConnection();
        
        // Проверка существования логина
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->execute([$login]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Пользователь с таким логином уже существует'];
        }
        
        // Проверка существования email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Пользователь с таким email уже существует'];
        }
        
        // Хэширование пароля
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        
        // Вставка нового пользователя
        $stmt = $pdo->prepare("INSERT INTO users (login, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$login, $email, $passwordHash, $role]);
        
        return ['success' => true, 'message' => 'Пользователь успешно зарегистрирован', 'user_id' => $pdo->lastInsertId()];
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Ошибка регистрации: ' . $e->getMessage()];
    }
}

/**
 * Вход в систему
 * @param string $login - логин
 * @param string $password - пароль
 * @return array - массив с результатом
 */
function loginUser($login, $password) {
    try {
        $pdo = getDBConnection();
        
        // Поиск пользователя
        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'Неверный логин или пароль'];
        }
        
        // Проверка пароля
        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Неверный логин или пароль'];
        }
        
        // Обновление времени последнего входа
        $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        
        // Сохранение данных в сессию
        startSession();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_login'] = $user['login'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'];
        
        return ['success' => true, 'message' => 'Вход выполнен успешно'];
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Ошибка входа: ' . $e->getMessage()];
    }
}

/**
 * Выход из системы
 */
function logoutUser() {
    startSession();
    session_destroy();
    redirect('login.php');
}

/**
 * Проверка авторизации пользователя
 * @return bool - true если авторизован
 */
function isLoggedIn() {
    startSession();
    return isset($_SESSION['user_id']);
}

/**
 * Получить текущего пользователя
 * @return array|null - данные пользователя
 */
function getCurrentUser() {
    startSession();
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'login' => $_SESSION['user_login'],
        'role' => $_SESSION['user_role'],
        'email' => $_SESSION['user_email']
    ];
}

/**
 * Получить роль текущего пользователя
 * @return string|null - роль или null
 */
function getCurrentRole() {
    startSession();
    return $_SESSION['user_role'] ?? null;
}

/**
 * Проверка что пользователь авторизован, иначе редирект на login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        setFlashMessage('error', 'Необходима авторизация');
        redirect('login.php');
    }
}

/**
 * Проверка роли пользователя
 * @param string|array $roles - роль или массив ролей
 */
function requireRole($roles) {
    requireLogin();
    $currentRole = getCurrentRole();
    
    $allowedRoles = is_array($roles) ? $roles : [$roles];
    
    if (!in_array($currentRole, $allowedRoles)) {
        setFlashMessage('error', 'Недостаточно прав доступа');
        redirect('index.php');
    }
}

/**
 * Получить URL для редиректа в зависимости от роли
 * @return string - URL для редиректа
 */
function getDashboardUrl() {
    $role = getCurrentRole();
    switch ($role) {
        case 'student':
            return 'student/dashboard.php';
        case 'teacher':
            return 'teacher/dashboard.php';
        case 'admin':
            return 'admin/dashboard.php';
        default:
            return 'index.php';
    }
}

