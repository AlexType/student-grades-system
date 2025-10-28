<?php
require_once 'includes/session.php';

// Проверка авторизации
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Редирект в зависимости от роли
$role = getUserRole();
if ($role === 'admin') {
    header('Location: admin/dashboard.php');
} elseif ($role === 'teacher') {
    header('Location: teacher/dashboard.php');
} else {
    header('Location: student/dashboard.php');
}
exit;
?>
