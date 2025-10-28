<?php
require_once __DIR__ . '/general_functions.php';
require_once __DIR__ . '/auth_functions.php';
startSession();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Система Учета Успеваемости'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <?php if (isLoggedIn()): ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo getDashboardUrl(); ?>">
                <i class="bi bi-mortarboard"></i> Система Учета Успеваемости
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php $role = getCurrentRole(); ?>
                    
                    <?php if ($role === 'student'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="student/dashboard.php">
                                <i class="bi bi-house"></i> Главная
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="student/my_grades.php">
                                <i class="bi bi-journal-bookmark"></i> Мои оценки
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="reports/student_stats.php">
                                <i class="bi bi-graph-up"></i> Статистика
                            </a>
                        </li>
                    <?php elseif ($role === 'teacher'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="teacher/dashboard.php">
                                <i class="bi bi-house"></i> Главная
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="teacher/grades_input.php">
                                <i class="bi bi-pencil-square"></i> Ввод оценок
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="teacher/grades_list.php">
                                <i class="bi bi-list-ul"></i> Список оценок
                            </a>
                        </li>
                    <?php elseif ($role === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/dashboard.php">
                                <i class="bi bi-house"></i> Главная
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/subjects_manage.php">
                                <i class="bi bi-book"></i> Предметы
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/groups_manage.php">
                                <i class="bi bi-people"></i> Группы
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admin/users_manage.php">
                                <i class="bi bi-person-gear"></i> Пользователи
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo getCurrentUser()['login']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Профиль</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Выход</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>

    <div class="container mt-4">
        <?php displayFlashMessage(); ?>

