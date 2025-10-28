<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin', 'teacher'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

// Получение списка студентов
$stmt = $pdo->query("SELECT id, first_name, last_name FROM students ORDER BY last_name, first_name");
$students = $stmt->fetchAll();

$stats = null;
$selectedStudent = null;

if ($student_id > 0) {
    // Получение информации о студенте
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$student_id]);
    $selectedStudent = $stmt->fetch();
    
    if ($selectedStudent) {
        // Получение статистики
        $stmt = $pdo->prepare("
            SELECT 
                AVG(grade) as avg_grade,
                COUNT(*) as total_grades,
                SUM(CASE WHEN grade = 5 THEN 1 ELSE 0 END) as excellent,
                SUM(CASE WHEN grade = 4 THEN 1 ELSE 0 END) as good,
                SUM(CASE WHEN grade = 3 THEN 1 ELSE 0 END) as satisfactory,
                SUM(CASE WHEN grade < 3 THEN 1 ELSE 0 END) as poor
            FROM grades
            WHERE student_id = ?
        ");
        $stmt->execute([$student_id]);
        $stats = $stmt->fetch();
        
        // Статистика по предметам
        $stmt = $pdo->prepare("
            SELECT 
                s.name,
                AVG(g.grade) as avg_grade,
                COUNT(g.id) as grades_count,
                MIN(g.grade) as min_grade,
                MAX(g.grade) as max_grade
            FROM subjects s
            INNER JOIN grades g ON s.id = g.subject_id
            WHERE g.student_id = ?
            GROUP BY s.id, s.name
            ORDER BY s.name
        ");
        $stmt->execute([$student_id]);
        $subjectStats = $stmt->fetchAll();
    }
}

$pageTitle = 'Статистика студента';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-graph-up"></i> Статистика студента</h1>
            <hr>
        </div>
    </div>
    
    <!-- Выбор студента -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Выбор студента</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <select name="student_id" class="form-select" required>
                        <option value="">Выберите студента</option>
                        <?php foreach ($students as $student): ?>
                        <option value="<?php echo $student['id']; ?>" 
                            <?php echo ($student_id == $student['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($student['last_name'] . ' ' . $student['first_name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Показать статистику</button>
                </div>
            </form>
        </div>
    </div>
    
    <?php if ($stats && $selectedStudent): ?>
    <!-- Общая статистика -->
    <div class="row mb-4">
        <div class="col-md-12 mb-3">
            <div class="card">
                <div class="card-body">
                    <h4><?php echo htmlspecialchars($selectedStudent['last_name'] . ' ' . $selectedStudent['first_name']); ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-award" style="font-size: 2rem; color: #28a745;"></i>
                    <h3><?php echo number_format($stats['avg_grade'], 2); ?></h3>
                    <p class="text-muted">Средний балл</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-journal-text" style="font-size: 2rem; color: #667eea;"></i>
                    <h3><?php echo $stats['total_grades']; ?></h3>
                    <p class="text-muted">Всего оценок</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-star-fill" style="font-size: 2rem; color: #ffc107;"></i>
                    <h3><?php echo $stats['excellent']; ?></h3>
                    <p class="text-muted">Отлично</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-star" style="font-size: 2rem; color: #17a2b8;"></i>
                    <h3><?php echo $stats['good']; ?></h3>
                    <p class="text-muted">Хорошо</p>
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
                                    <th>Минимальная</th>
                                    <th>Максимальная</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($subjectStats)): ?>
                                    <?php foreach ($subjectStats as $stat): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($stat['name']); ?></td>
                                        <td><span class="badge bg-primary"><?php echo $stat['grades_count']; ?></span></td>
                                        <td>
                                            <span class="<?php echo getGradeClass($stat['avg_grade']); ?>">
                                                <?php echo number_format($stat['avg_grade'], 2); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $stat['min_grade']; ?></td>
                                        <td><?php echo $stat['max_grade']; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Нет данных</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
