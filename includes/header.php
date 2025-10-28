<?php
require_once __DIR__ . '/general_functions.php';
require_once __DIR__ . '/auth_functions.php';
startSession();

// Определяем базовый путь проекта динамически
$basePath = '';
if (isset($_SERVER['HTTP_HOST']) && isset($_SERVER['REQUEST_URI'])) {
    $scriptPath = dirname($_SERVER['PHP_SELF']);
    // Убираем лишние папки (admin, student, teacher, includes)
    $basePath = preg_replace('/(.*)(\/admin|\/student|\/teacher|\/includes)/', '$1', $scriptPath);
    if ($basePath == '/') $basePath = '';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Система Учета Успеваемости'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo $basePath; ?>/css/styles.css">
</head>
<body>
    <?php if (isLoggedIn()): ?>
    <nav class="navbar navbar-expand-lg modern-navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo $basePath . '/' . getDashboardUrl(); ?>">
                <i class="bi bi-mortarboard"></i> Система Учета Успеваемости
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php 
                    $role = getCurrentRole(); 
                    $currentPage = basename($_SERVER['PHP_SELF']);
                    ?>
                    
                    <?php if ($role === 'student'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/student/dashboard.php">
                                <i class="bi bi-house"></i> Главная
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($currentPage == 'my_grades.php') ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/student/my_grades.php">
                                <i class="bi bi-journal-bookmark"></i> Мои оценки
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($currentPage == 'student_stats.php') ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/reports/student_stats.php">
                                <i class="bi bi-graph-up"></i> Статистика
                            </a>
                        </li>
                    <?php elseif ($role === 'teacher'): ?>
                        <li class="nav-item Emissions">
                            <a class="nav-link <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/teacher/dashboard.php">
                                <i class="bi bi-house"></i> Главная
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($currentPage == 'grades_input.php') ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/teacher/grades_input.php">
                                <i class="bi bi-pencil-square"></i> Ввод оценок
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($currentPage == 'grades_list.php') ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/teacher/grades_list.php">
                                <i class="bi bi-list-ul"></i> Список оценок
                            </a>
                        </li>
                    <?php elseif ($role === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/admin/dashboard.php">
                                <i class="bi bi-house"></i> Главная
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo (in_array($currentPage, ['subjects_manage.php', 'subject_add.php', 'subject_edit.php'])) ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/admin/subjects_manage.php">
                                <i class="bi bi-book"></i> Предметы
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo (in_array($currentPage, ['groups_manage.php', 'group_add.php', 'group_edit.php'])) ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/admin/groups_manage.php">
                                <i class="bi bi-people"></i> Группы
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($currentPage == 'users_manage.php') ? 'active' : ''; ?>" href="<?php echo $basePath; ?>/admin/users_manage.php">
                                <i class="bi bi-person-gear"></i> Пользователи
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-dropdown" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> <span style="font-weight: 500;"><?php echo getCurrentUser()['login']; ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <h6 class="dropdown-header text-uppercase mb-0">
                                    <i class="bi bi-person-badge"></i> Аккаунт
                                </h6>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo $basePath; ?>/admin/profile.php"><i class="bi bi-person"></i> Мой профиль</a></li>
                            <li><a class="dropdown-item" href="<?php echo $basePath; ?>/admin/settings.php"><i class="bi bi-gear"></i> Настройки</a></li>
                            <li><a class="dropdown-item" href="<?php echo $basePath; ?>/admin/about.php"><i class="bi bi-info-circle"></i> О системе</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?php echo $basePath; ?>/logout.php">
                                    <i class="bi bi-box-arrow-right"></i> Выход
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>

    <div class="container mt-4">
        <?php displayFlashMessage(); ?>

