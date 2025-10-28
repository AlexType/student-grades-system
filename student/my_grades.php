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
$stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
$stmt->execute([$userId]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: ../logout.php');
    exit;
}

// Получение списка семестров для фильтра
$stmt = $pdo->query("SELECT * FROM semesters ORDER BY start_date DESC");
$semesters = $stmt->fetchAll();

// Получение выбранного семестра
$selected_semester = isset($_GET['semester_id']) ? intval($_GET['semester_id']) : 0;

// Получение оценок
if ($selected_semester) {
    $stmt = $pdo->prepare("
        SELECT g.*, s.name as subject_name, sem.name as semester_name
        FROM grades g
        LEFT JOIN subjects s ON g.subject_id = s.id
        LEFT JOIN semesters sem ON g.semester_id = sem.id
        WHERE g.student_id = ? AND g.semester_id = ?
        ORDER BY s.name, g.date DESC
    ");
    $stmt->execute([$student['id'], $selected_semester]);
} else {
    $stmt = $pdo->prepare("
        SELECT g.*, s.name as subject_name, sem.name as semester_name
        FROM grades g
        LEFT JOIN subjects s ON g.subject_id = s.id
        LEFT JOIN semesters sem ON g.semester_id = sem.id
        WHERE g.student_id = ?
        ORDER BY g.date DESC
    ");
    $stmt->execute([$student['id']]);
}
$grades = $stmt->fetchAll();

// Подсчет статистики
$totalGrades = count($grades);
$avgGrade = 0;
if ($totalGrades > 0) {
    $sum = array_sum(array_column($grades, 'grade'));
    $avgGrade = $sum / $totalGrades;
}

$pageTitle = 'Мои оценки';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-journal-text"></i> Мои оценки</h1>
            <hr>
        </div>
    </div>
    
    <!-- Статистика -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5>Всего оценок: <strong><?php echo $totalGrades; ?></strong></h5>
                    <h5>Средний балл: <strong><?php echo number_format($avgGrade, 2); ?></strong></h5>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5>Фильтр по семестру</h5>
                    <form method="GET" class="d-flex gap-2">
                        <select name="semester_id" class="form-select">
                            <option value="">Все семестры</option>
                            <?php foreach ($semesters as $semester): ?>
                            <option value="<?php echo $semester['id']; ?>" 
                                <?php echo ($selected_semester == $semester['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($semester['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary">Применить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Таблица оценок -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Список оценок</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Предмет</th>
                            <th>Оценка</th>
                            <th>Тип</th>
                            <th>Семестр</th>
                            <th>Дата</th>
                            <th>Комментарий</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($grades): ?>
                            <?php foreach ($grades as $grade): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                <td>
                                    <?php 
                                    $class = 'grade-excellent';
                                    if ($grade['grade'] < 5) $class = 'grade-good';
                                    if ($grade['grade'] < 4) $class = 'grade-satisfactory';
                                    if ($grade['grade'] < 3) $class = 'grade-poor';
                                    ?>
                                    <span class="<?php echo $class; ?>">
                                        <?php echo $grade['grade']; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $typeLabels = [
                                        'exam' => 'Экзамен',
                                        'test' => 'Зачет',
                                        'coursework' => 'Курсовая',
                                        'practice' => 'Практика'
                                    ];
                                    echo $typeLabels[$grade['type']] ?? $grade['type'];
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($grade['semester_name']); ?></td>
                                <td><?php echo date('d.m.Y', strtotime($grade['date'])); ?></td>
                                <td><?php echo htmlspecialchars($grade['teacher_comment'] ?? ''); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Нет оценок</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
