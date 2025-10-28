<?php
/**
 * API: Получить список студентов группы
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/general_functions.php';

header('Content-Type: application/json');

try {
    startSession();
    
    // Проверка авторизации
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Не авторизован');
    }
    
    $group_id = isset($_GET['group_id']) ? (int)$_GET['group_id'] : 0;
    
    if (!$group_id) {
        echo json_encode([]);
        exit;
    }
    
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT id, last_name, first_name, middle_name, student_number 
                           FROM students 
                           WHERE group_id = ? 
                           ORDER BY last_name, first_name");
    $stmt->execute([$group_id]);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($students);
    
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

