<?php
/**
 * Функции для администраторов
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/general_functions.php';

/**
 * Получить всех пользователей
 * @return array
 */
function getAllUsers() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Добавить предмет
 * @param string $name
 * @param string $code
 * @param string $description
 * @return array
 */
function addSubject($name, $code, $description = null) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO subjects (name, code, description) VALUES (?, ?, ?)");
        $stmt->execute([$name, $code, $description]);
        
        return ['success' => true, 'message' => 'Предмет добавлен'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Ошибка: ' . $e->getMessage()];
    }
}

/**
 * Добавить группу
 * @param string $name
 * @param int $course
 * @param string $faculty
 * @return array
 */
function addGroup($name, $course, $faculty) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO groups (name, course, faculty) VALUES (?, ?, ?)");
        $stmt->execute([$name, $course, $faculty]);
        
        return ['success' => true, 'message' => 'Группа добавлена'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Ошибка: ' . $e->getMessage()];
    }
}

/**
 * Получить все группы
 * @return array
 */
function getAllGroupsForAdmin() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->query("SELECT g.*, COUNT(s.id) as student_count 
                            FROM groups g 
                            LEFT JOIN students s ON g.id = s.group_id 
                            GROUP BY g.id 
                            ORDER BY g.name");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Обновить роль пользователя
 * @param int $user_id
 * @param string $role
 * @return array
 */
function updateUserRole($user_id, $role) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$role, $user_id]);
        
        return ['success' => true, 'message' => 'Роль обновлена'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Ошибка: ' . $e->getMessage()];
    }
}

/**
 * Получить общую статистику
 * @return array
 */
function getGeneralStats() {
    try {
        $pdo = getDBConnection();
        
        $stats = [];
        
        // Количество пользователей
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $stats['total_users'] = $stmt->fetch()['count'];
        
        // Количество студентов
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM students");
        $stats['total_students'] = $stmt->fetch()['count'];
        
        // Количество групп
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM groups");
        $stats['total_groups'] = $stmt->fetch()['count'];
        
        // Количество предметов
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM subjects");
        $stats['total_subjects'] = $stmt->fetch()['count'];
        
        // Количество оценок
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM grades");
        $stats['total_grades'] = $stmt->fetch()['count'];
        
        // Средний балл
        $stmt = $pdo->query("SELECT AVG(grade) as avg FROM grades");
        $stats['average_grade'] = round($stmt->fetch()['avg'], 2);
        
        return $stats;
    } catch (PDOException $e) {
        return [];
    }
}

