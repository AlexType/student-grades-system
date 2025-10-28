<?php
/**
 * Функции для работы со студентами
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/general_functions.php';

/**
 * Получить информацию о студенте по user_id
 * @param int $user_id - ID пользователя
 * @return array|null - данные студента
 */
function getStudentInfo($user_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT s.*, g.name as group_name FROM students s 
                               JOIN groups g ON s.group_id = g.id 
                               WHERE s.user_id = ?");
        $stmt->execute([$user_id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

/**
 * Получить оценки студента
 * @param int $student_id - ID студента
 * @param int|null $semester_id - ID семестра (null = все семестры)
 * @return array - массив оценок
 */
function getStudentGrades($student_id, $semester_id = null) {
    try {
        $pdo = getDBConnection();
        
        if ($semester_id) {
            $stmt = $pdo->prepare("SELECT g.*, s.name as subject_name, s.code as subject_code, 
                                  sem.name as semester_name 
                                  FROM grades g 
                                  JOIN subjects s ON g.subject_id = s.id 
                                  JOIN semesters sem ON g.semester_id = sem.id 
                                  WHERE g.student_id = ? AND g.semester_id = ? 
                                  ORDER BY g.date DESC");
            $stmt->execute([$student_id, $semester_id]);
        } else {
            $stmt = $pdo->prepare("SELECT g.*, s.name as subject_name, s.code as subject_code, 
                                  sem.name as semester_name 
                                  FROM grades g 
                                  JOIN subjects s ON g.subject_id = s.id 
                                  JOIN semesters sem ON g.semester_id = sem.id 
                                  WHERE g.student_id = ? 
                                  ORDER BY g.date DESC");
            $stmt->execute([$student_id]);
        }
        
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Рассчитать средний балл студента
 * @param int $student_id - ID студента
 * @param int|null $semester_id - ID семестра (null = за все время)
 * @return float - средний балл
 */
function calculateAverageGrade($student_id, $semester_id = null) {
    try {
        $pdo = getDBConnection();
        
        if ($semester_id) {
            $stmt = $pdo->prepare("SELECT AVG(grade) as avg_grade FROM grades WHERE student_id = ? AND semester_id = ?");
            $stmt->execute([$student_id, $semester_id]);
        } else {
            $stmt = $pdo->prepare("SELECT AVG(grade) as avg_grade FROM grades WHERE student_id = ?");
            $stmt->execute([$student_id]);
        }
        
        $result = $stmt->fetch();
        return $result['avg_grade'] ? round($result['avg_grade'], 2) : 0;
    } catch (PDOException $e) {
        return 0;
    }
}

/**
 * Получить статистику посещаемости
 * @param int $student_id - ID студента
 * @param int|null $semester_id - ID семестра
 * @return array - статистика посещаемости
 */
function getAttendanceStats($student_id, $semester_id = null) {
    try {
        $pdo = getDBConnection();
        
        if ($semester_id) {
            $stmt = $pdo->prepare("SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN status = 'ill' THEN 1 ELSE 0 END) as ill
                FROM attendance WHERE student_id = ? AND semester_id = ?");
            $stmt->execute([$student_id, $semester_id]);
        } else {
            $stmt = $pdo->prepare("SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late,
                SUM(CASE WHEN status = 'ill' THEN 1 ELSE 0 END) as ill
                FROM attendance WHERE student_id = ?");
            $stmt->execute([$student_id]);
        }
        
        $stats = $stmt->fetch();
        $stats['percent'] = $stats['total'] > 0 
            ? round(($stats['present'] / $stats['total']) * 100, 2) 
            : 0;
        
        return $stats;
    } catch (PDOException $e) {
        return ['total' => 0, 'present' => 0, 'absent' => 0, 'late' => 0, 'ill' => 0, 'percent' => 0];
    }
}

/**
 * Получить все предметы студента
 * @param int $student_id - ID студента
 * @return array - массив предметов
 */
function getStudentSubjects($student_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT DISTINCT s.* FROM subjects s 
                               JOIN grades g ON s.id = g.subject_id 
                               WHERE g.student_id = ?");
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Получить последние оценки студента (N штук)
 * @param int $student_id - ID студента
 * @param int $limit - количество
 * @return array
 */
function getLastGrades($student_id, $limit = 5) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT g.*, s.name as subject_name FROM grades g 
                               JOIN subjects s ON g.subject_id = s.id 
                               WHERE g.student_id = ? 
                               ORDER BY g.date DESC LIMIT ?");
        $stmt->execute([$student_id, $limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

