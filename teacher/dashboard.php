<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/teacher_functions.php';

requireRole('teacher');

$groups = getAllGroups();
$subjects = getAllSubjects();
$semesters = getAllSemesters();

$pdo = require_once __DIR__ . '/../config/database.php';
$pdo = getDBConnection();

// Получить статистику
$totalStudents = $pdo->query("SELECT COUNT(*) as count FROM students")->fetch()['count'];
$totalGrades = $pdo->query("SELECT COUNT(*) as count FROM grades")->fetch()['count'];
$totalSubjects = count($subjects);

$pageTitle = 'Панель преподавателя';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="dashboard-welcome">
            <h2><i class="bi bi-person-badge"></i> Панель преподавателя</h2>
            <p class="mb-0">Добро пожаловать в систему учета успеваемости!</p>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-number"><?php echo $totalStudents; ?></div>
            <div class="stats-label">Студентов</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-number"><?php echo $totalSubjects; ?></div>
            <div class="stats-label">Предметов</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card">
            <div class="stats-number"><?php echo $totalGrades; ?></div>
            <div class="stats-label">Оценок</div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-people"></i> Группы</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <?php foreach ($groups as $group): ?>
                        <a href="students_by_group.php?group_id=<?php echo $group['id']; ?>" class="list-group-item">
                            <i class="bi bi-bookmark"></i> <?php echo htmlspecialchars($group['name']); ?>
                            <small class="text-muted">- <?php echo htmlspecialchars($group['faculty']); ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-book"></i> Предметы</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <?php foreach ($subjects as $subject): ?>
                        <div class="list-group-item">
                            <strong><?php echo htmlspecialchars($subject['name']); ?></strong>
                            <small class="text-muted">(<?php echo htmlspecialchars($subject['code']); ?>)</small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Быстрые действия</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <a href="grades_input.php" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="bi bi-pencil-square"></i> Ввод оценок
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="grades_list.php" class="btn btn-info btn-lg w-100 mb-3">
                            <i class="bi bi-list-ul"></i> Список оценок
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="../reports/group_stats.php" class="btn btn-success btn-lg w-100 mb-3">
                            <i class="bi bi-graph-up"></i> Статистика
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

