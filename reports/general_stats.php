<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/admin_functions.php';

requireLogin(); // Доступ для всех

$user = getCurrentUser();
$stats = getGeneralStats();

if ($user['role'] === 'admin') {
    $pageTitle = 'Общая статистика';
    require_once __DIR__ . '/../includes/header.php';
    ?>
    
    <div class="row">
        <div class="col-12">
            <h2><i class="bi bi-graph-up"></i> Общая статистика системы</h2>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-number"><?php echo $stats['total_users'] ?? 0; ?></div>
                <div class="stats-label">Пользователей</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-number"><?php echo $stats['total_students'] ?? 0; ?></div>
                <div class="stats-label">Студентов</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-number"><?php echo $stats['total_groups'] ?? 0; ?></div>
                <div class="stats-label">Групп</div>
            </div>
        </div>
    </div>
    
    <div class="row mt-3">
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-number"><?php echo $stats['total_subjects'] ?? 0; ?></div>
                <div class="stats-label">Предметов</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-number text-primary"><?php echo $stats['total_grades'] ?? 0; ?></div>
                <div class="stats-label">Оценок</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-number text-success"><?php echo $stats['average_grade'] ?? 0; ?></div>
                <div class="stats-label">Средний балл</div>
            </div>
        </div>
    </div>
    
    <?php
} else {
    redirect('../index.php');
}
    
require_once __DIR__ . '/../includes/footer.php';
?>

