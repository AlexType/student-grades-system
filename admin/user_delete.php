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
        // Удаление пользователя (внешние ключи могут удалить связанные данные)
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        
        header('Location: users_manage.php?success=1');
        exit;
    } catch (PDOException $e) {
        header('Location: users_manage.php?error=1');
        exit;
    }
}

header('Location: users_manage.php');
exit;
?>
