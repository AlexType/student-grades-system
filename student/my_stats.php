<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['student'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$userId = getUserId();

// Получение информации о студенте
$stmt = $pdo->prepare("SELECT id, first_name, last_name FROM students WHERE user_id = ?");
$stmt->execute([$userId]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: ../logout.php');
    exit;
}

// Общая статистика
$stmt = $pdo->prepare("
    SELECT AVG(grade) as avg_grade, COUNT(*) as total_grades,
           SUM(CASE WHEN grade = 5 THEN 1 ELSE 0 END) as excellent,
           SUM(CASE WHEN grade = 4 THEN 1 ELSE 0 END) as good,
           SUM(CASE WHEN grade = 3 THEN 1 ELSE 0 END) as satisfactory,
           SUM(CASE WHEN grade < 3 THEN 1 ELSE 0 END) as poor
    FROM grades
    WHERE student_id = ?
");
$stmt->execute([$student['id']]);
$generalStats = $stmt->fetch();

// Статистика по предметам
$stmt = $pdo->prepare("
    SELECT s.name, s.id,
           AVG(g.grade) as avg_grade,
           COUNT(g.id) as grades_count
    FROM subjects s
    LEFT JOIN grades g ON s.id = g.subject_id AND g.student_id = ?
    GROUP BY s.id, s.name
    HAVING grades_count > 0
    ORDER BY s.name
");
$stmt->execute([$student['id']]);
$subjectStats = $stmt->fetchAll();

$pageTitle = 'Статистика';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-graph-up"></i> Статистика успеваемости</h1>
            <hr>
        </div>
    </div>
    
    <!-- Общая статистика -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-award" style="font-size: 2rem; color: #28a745;"></i>
                    <h3><?php echo $generalStats['avg_grade'] ? number_format($generalStats['avg_grade'], 2) : '0'; ?></h3>
                    <p class="text-muted">Средний балл</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-journal-text" style="font-size: 2rem; color: #667eea;"></i>
                    <h3><?php echo $generalStats['total_grades']; ?></h3>
                    <p class="text-muted">Всего оценок</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-star-fill" style="font-size: 2rem; color: #ffc107;"></i>
                    <h3><?php echo $generalStats['excellent']; ?></h3>
                    <p class="text-muted">Отлично (5)</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-star" style="font-size: 2rem; color: #17a2b8;"></i>
                    <h3><?php echo $generalStats['good']; ?></h3>
                    <p class="text-muted">Хорошо (4)</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Статистика по предметам -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Статистика по предметам</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Предмет</th>
                                    <th>Количество оценок</th>
                                    <th>Средний балл</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($subjectStats as $stat): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($stat['name']); ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo $stat['grades_count']; ?></span>
                                    </td>
                                    <td>
                                        <?php 
                                        $avg = $stat['avg_grade'];
                                        $class = 'grade-excellent';
                                        if ($avg < 5) $class = 'grade-good';
                                        if ($avg < 4) $class = 'grade-satisfactory';
                                        if ($avg < 3) $class = 'grade-poor';
                                        ?>
                                        <span class="<?php echo $class; ?>">
                                            <?php echo number_format($avg, 2); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
