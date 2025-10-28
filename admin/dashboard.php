<?php
require_once __DIR__ . '/../includes/session.php';

// Проверка доступа для администратора
if (!hasAccess(['admin'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

// Получение статистики
$pdo = getConnection();
$stats = [];

// Количество пользователей
$stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
$stats['users'] = $stmt->fetch()['count'];

// Количество групп
$stmt = $pdo->query("SELECT COUNT(*) as count FROM groups");
$stats['groups'] = $stmt->fetch()['count'];

// Количество студентов
$stmt = $pdo->query("SELECT COUNT(*) as count FROM students");
$stats['students'] = $stmt->fetch()['count'];

// Количество предметов
$stmt = $pdo->query("SELECT COUNT(*) as count FROM subjects");
$stats['subjects'] = $stmt->fetch()['count'];

// Количество оценок
$stmt = $pdo->query("SELECT COUNT(*) as count FROM grades");
$stats['grades'] = $stmt->fetch()['count'];

$pageTitle = 'Панель администратора';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-speedometer2"></i> Панель управления</h1>
            <hr>
        </div>
    </div>
    
    <!-- Статистика -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat">
                <div class="card-body text-center">
                    <div class="stat-number"><?php echo $stats['users']; ?></div>
                    <div class="stat-label">
                        <i class="bi bi-people"></i> Пользователей
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat">
                <div class="card-body text-center">
                    <div class="stat-number"><?php echo $stats['groups']; ?></div>
                    <div class="stat-label">
                        <i class="bi bi-people-fill"></i> Групп
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat">
                <div class="card-body text-center">
                    <div class="stat-number"><?php echo $stats['students']; ?></div>
                    <div class="stat-label">
                        <i class="bi bi-person-badge"></i> Студентов
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat">
                <div class="card-body text-center">
                    <div class="stat-number"><?php echo $stats['subjects']; ?></div>
                    <div class="stat-label">
                        <i class="bi bi-book"></i> Предметов
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Быстрые действия -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-gear"></i> Управление данными</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="users_manage.php" class="btn btn-outline-primary">
                            <i class="bi bi-people"></i> Пользователи
                        </a>
                        <a href="groups_manage.php" class="btn btn-outline-primary">
                            <i class="bi bi-people-fill"></i> Группы
                        </a>
                        <a href="subjects_manage.php" class="btn btn-outline-primary">
                            <i class="bi bi-book"></i> Предметы
                        </a>
                        <a href="students_manage.php" class="btn btn-outline-primary">
                            <i class="bi bi-person-badge"></i> Студенты
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Статистика</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Всего оценок:</strong> <?php echo $stats['grades']; ?></p>
                    <p class="mb-0"><strong>Средний балл:</strong> 
                        <?php 
                        $stmt = $pdo->query("SELECT AVG(grade) as avg FROM grades");
                        $avg = $stmt->fetch()['avg'];
                        echo $avg ? number_format($avg, 2) : 'Нет данных';
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
