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
        // Удаление студента (связанные оценки и посещаемость удалятся автоматически через CASCADE)
        $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
        $stmt->execute([$id]);
        
        header('Location: students_manage.php?success=1');
        exit;
    } catch (PDOException $e) {
        header('Location: students_manage.php?error=1');
        exit;
    }
}

header('Location: students_manage.php');
exit;
?>
