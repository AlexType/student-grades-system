<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'Система учета успеваемости студентов'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php 
        $path = dirname($_SERVER['PHP_SELF']);
        if (strpos($path, '/admin') !== false || strpos($path, '/teacher') !== false || strpos($path, '/student') !== false || strpos($path, '/reports') !== false) {
            echo '../css/styles.css';
        } else {
            echo 'css/styles.css';
        }
    ?>">
</head>
<body>
    <?php if (isLoggedIn()): ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-mortarboard-fill"></i> Система учета успеваемости
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php 
                            $path = dirname($_SERVER['PHP_SELF']);
                            if (strpos($path, '/admin') !== false) echo 'dashboard.php';
                            elseif (strpos($path, '/teacher') !== false) echo 'dashboard.php';
                            elseif (strpos($path, '/student') !== false) echo 'dashboard.php';
                            elseif (strpos($path, '/reports') !== false) echo '../dashboard.php';
                            else echo 'dashboard.php';
                        ?>">
                            <i class="bi bi-house-door"></i> Главная
                        </a>
                    </li>
                    <?php if (hasAccess(['admin'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-gear"></i> Управление
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo (strpos(dirname($_SERVER['PHP_SELF']), '/admin') !== false) ? 'users_manage.php' : '../admin/users_manage.php'; ?>"><i class="bi bi-people"></i> Пользователи</a></li>
                            <li><a class="dropdown-item" href="<?php echo (strpos(dirname($_SERVER['PHP_SELF']), '/admin') !== false) ? 'groups_manage.php' : '../admin/groups_manage.php'; ?>"><i class="bi bi-people-fill"></i> Группы</a></li>
                            <li><a class="dropdown-item" href="<?php echo (strpos(dirname($_SERVER['PHP_SELF']), '/admin') !== false) ? 'subjects_manage.php' : '../admin/subjects_manage.php'; ?>"><i class="bi bi-book"></i> Предметы</a></li>
                            <li><a class="dropdown-item" href="<?php echo (strpos(dirname($_SERVER['PHP_SELF']), '/admin') !== false) ? 'students_manage.php' : '../admin/students_manage.php'; ?>"><i class="bi bi-person-badge"></i> Студенты</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>
                    <?php if (hasAccess(['admin', 'teacher'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo (strpos(dirname($_SERVER['PHP_SELF']), '/teacher') !== false) ? 'grades_input.php' : '../teacher/grades_input.php'; ?>">
                            <i class="bi bi-pencil-square"></i> Оценки
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo (strpos(dirname($_SERVER['PHP_SELF']), '/teacher') !== false) ? 'attendance.php' : '../teacher/attendance.php'; ?>">
                            <i class="bi bi-calendar-check"></i> Посещаемость
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (hasAccess(['student'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo (strpos(dirname($_SERVER['PHP_SELF']), '/student') !== false) ? 'my_grades.php' : '../student/my_grades.php'; ?>">
                            <i class="bi bi-journal-text"></i> Мои оценки
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo (strpos(dirname($_SERVER['PHP_SELF']), '/student') !== false) ? 'my_stats.php' : '../student/my_stats.php'; ?>">
                            <i class="bi bi-graph-up"></i> Статистика
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['role'] ?? 'Пользователь'); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo (strpos(dirname($_SERVER['PHP_SELF']), '/admin') !== false || strpos(dirname($_SERVER['PHP_SELF']), '/teacher') !== false || strpos(dirname($_SERVER['PHP_SELF']), '/student') !== false || strpos(dirname($_SERVER['PHP_SELF']), '/reports') !== false) ? '../profile.php' : 'profile.php'; ?>"><i class="bi bi-person"></i> Профиль</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo (strpos(dirname($_SERVER['PHP_SELF']), '/admin') !== false || strpos(dirname($_SERVER['PHP_SELF']), '/teacher') !== false || strpos(dirname($_SERVER['PHP_SELF']), '/student') !== false || strpos(dirname($_SERVER['PHP_SELF']), '/reports') !== false) ? '../logout.php' : 'logout.php'; ?>"><i class="bi bi-box-arrow-right"></i> Выход</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    <div class="container-fluid mt-4">
