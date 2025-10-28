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
        // Проверка существования группы
        $stmt = $pdo->prepare("SELECT id FROM groups WHERE id = ?");
        $stmt->execute([$id]);
        
        if ($stmt->fetch()) {
            // Удаление группы (если есть студенты, удаление будет заблокировано RESTRICT)
            $stmt = $pdo->prepare("DELETE FROM groups WHERE id = ?");
            $stmt->execute([$id]);
        }
        
        header('Location: groups_manage.php?success=1');
        exit;
    } catch (PDOException $e) {
        // Если есть студенты в группе, вернем ошибку
        if (strpos($e->getMessage(), 'foreign key constraint') !== false) {
            header('Location: groups_manage.php?error=cannot_delete_students');
        } else {
            header('Location: groups_manage.php?error=1');
        }
        exit;
    }
}

header('Location: groups_manage.php');
exit;
?>
