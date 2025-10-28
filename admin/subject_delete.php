<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($id > 0) {
    try {
        // Проверка существования предмета
        $stmt = $pdo->prepare("SELECT id FROM subjects WHERE id = ?");
        $stmt->execute([$id]);
        
        if ($stmt->fetch()) {
            // Удаление предмета (если есть оценки, удаление будет заблокировано RESTRICT)
            $stmt = $pdo->prepare("DELETE FROM subjects WHERE id = ?");
            $stmt->execute([$id]);
        }
        
        header('Location: subjects_manage.php?success=1');
        exit;
    } catch (PDOException $e) {
        // Если есть оценки по предмету, вернем ошибку
        if (strpos($e->getMessage(), 'foreign key constraint') !== false) {
            header('Location: subjects_manage.php?error=cannot_delete_has_grades');
        } else {
            header('Location: subjects_manage.php?error=1');
        }
        exit;
    }
}

header('Location: subjects_manage.php');
exit;
?>
