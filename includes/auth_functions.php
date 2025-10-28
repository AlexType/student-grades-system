<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/session.php';

/**
 * Авторизация пользователя
 * @param string $login
 * @param string $password
 * @return array
 */
function loginUser($login, $password) {
    $pdo = getConnection();
    if (!$pdo) {
        return ['success' => false, 'message' => 'Ошибка подключения к базе данных'];
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, password, role, email FROM users WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'Неверный логин или пароль'];
        }
        
        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Неверный логин или пароль'];
        }
        
        // Обновление времени последнего входа
        $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        
        // Установка сессии
        setUser($user['id'], $user['role']);
        
        return ['success' => true, 'message' => 'Авторизация успешна', 'role' => $user['role']];
        
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Ошибка при авторизации'];
    }
}

/**
 * Регистрация нового пользователя
 * @param string $login
 * @param string $password
 * @param string $email
 * @param string $role
 * @return array
 */
function registerUser($login, $password, $email, $role = 'student') {
    $pdo = getConnection();
    if (!$pdo) {
        return ['success' => false, 'message' => 'Ошибка подключения к базе данных'];
    }
    
    try {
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
        
        // Хеширование пароля
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Добавление пользователя
        $stmt = $pdo->prepare("INSERT INTO users (login, password, email, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$login, $hashedPassword, $email, $role]);
        
        return ['success' => true, 'message' => 'Пользователь успешно зарегистрирован'];
        
    } catch (PDOException $e) {
        error_log("Registration error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Ошибка при регистрации'];
    }
}
?>
