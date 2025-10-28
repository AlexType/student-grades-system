<?php
/**
 * Функции для работы с преподавателями
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/general_functions.php';

/**
 * Получить все группы
 * @return array
 */
function getAllGroups() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->query("SELECT * FROM groups ORDER BY name");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Получить студентов группы
 * @param int $group_id - ID группы
 * @return array
 */
function getStudentsByGroup($group_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT s.*, u.login, u.email FROM students s 
                               JOIN users u ON s.user_id = u.id 
                               WHERE s.group_id = ? 
                               ORDER BY s.last_name, s.first_name");
        $stmt->execute([$group_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Получить все предметы
 * @return array
 */
function getAllSubjects() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->query("SELECT * FROM subjects ORDER BY name");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Добавить оценку
 * @param array $data - данные оценки
 * @return array
 */
function addGrade($data) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO grades (student_id, subject_id, semester_id, grade, type, date, teacher_comment) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['student_id'],
            $data['subject_id'],
            $data['semester_id'],
            $data['grade'],
            $data['type'],
            $data['date'],
            $data['comment'] ?? null
        ]);
        
        return ['success' => true, 'message' => 'Оценка успешно добавлена'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Ошибка: ' . $e->getMessage()];
    }
}

/**
 * Обновить оценку
 * @param int $grade_id
 * @param float $grade
 * @param string $comment
 * @return array
 */
function updateGrade($grade_id, $grade, $comment = null) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("UPDATE grades SET grade = ?, teacher_comment = ? WHERE id = ?");
        $stmt->execute([$grade, $comment, $grade_id]);
        
        return ['success' => true, 'message' => 'Оценка обновлена'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Ошибка: ' . $e->getMessage()];
    }
}

/**
 * Удалить оценку
 * @param int $grade_id
 * @return array
 */
function deleteGrade($grade_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("DELETE FROM grades WHERE id = ?");
        $stmt->execute([$grade_id]);
        
        return ['success' => true, 'message' => 'Оценка удалена'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Ошибка: ' . $e->getMessage()];
    }
}

/**
 * Получить все семестры
 * @return array
 */
function getAllSemesters() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->query("SELECT * FROM semesters ORDER BY start_date DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Получить историю оценок по предмету и группе
 * @param int $subject_id
 * @param int $group_id
 * @param int|null $semester_id
 * @return array
 */
function getGradeHistory($subject_id, $group_id, $semester_id = null) {
    try {
        $pdo = getDBConnection();
        
        if ($semester_id) {
            $stmt = $pdo->prepare("SELECT g.*, s.first_name, s.last_name, s.middle_name, s.student_number 
                                   FROM grades g 
                                   JOIN students s ON g.student_id = s.id 
                                   WHERE g.subject_id = ? AND s.group_id = ? AND g.semester_id = ? 
                                   ORDER BY g.date DESC, s.last_name");
            $stmt->execute([$subject_id, $group_id, $semester_id]);
        } else {
            $stmt = $pdo->prepare("SELECT g.*, s.first_name, s.last_name, s.middle_name, s.student_number 
                                   FROM grades g 
                                   JOIN students s ON g.student_id = s.id 
                                   WHERE g.subject_id = ? AND s.group_id = ? 
                                   ORDER BY g.date DESC, s.last_name");
            $stmt->execute([$subject_id, $group_id]);
        }
        
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

