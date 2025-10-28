<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/admin_functions.php';

requireRole('admin');

$stats = getGeneralStats();

$pageTitle = 'Панель администратора';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="dashboard-welcome">
            <h2><i class="bi bi-shield-check"></i> Панель администратора</h2>
            <p class="mb-0">Управление системой учета успеваемости</p>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-number"><?php echo $stats['total_users'] ?? 0; ?></div>
            <div class="stats-label">Пользователей</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-number"><?php echo $stats['total_students'] ?? 0; ?></div>
            <div class="stats-label">Студентов</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-number"><?php echo $stats['total_groups'] ?? 0; ?></div>
            <div class="stats-label">Групп</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-number"><?php echo $stats['total_subjects'] ?? 0; ?></div>
            <div class="stats-label">Предметов</div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-number"><?php echo $stats['total_grades'] ?? 0; ?></div>
            <div class="stats-label">Оценок</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-number text-success"><?php echo $stats['average_grade'] ?? 0; ?></div>
            <div class="stats-label">Средний балл</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-number text-info"><?php echo round(($stats['average_grade'] ?? 0) * 20); ?>%</div>
            <div class="stats-label">Успеваемость</div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-grid"></i> Управление системой</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="subjects_manage.php" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="bi bi-book"></i> Предметы
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="groups_manage.php" class="btn btn-info btn-lg w-100 mb-3">
                            <i class="bi bi-people"></i> Группы
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="users_manage.php" class="btn btn-success btn-lg w-100 mb-3">
                            <i class="bi bi-person-gear"></i> Пользователи
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="../reports/general_stats.php" class="btn btn-warning btn-lg w-100 mb-3">
                            <i class="bi bi-graph-up"></i> Отчеты
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

