<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin', 'teacher'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();

// Получение параметров фильтрации
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
$subject_id = isset($_GET['subject_id']) ? intval($_GET['subject_id']) : 0;
$semester_id = isset($_GET['semester_id']) ? intval($_GET['semester_id']) : 0;

// Получение списков для фильтрации
$stmt = $pdo->query("SELECT * FROM students ORDER BY last_name, first_name");
$students = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM subjects ORDER BY name");
$subjects = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM semesters ORDER BY start_date DESC");
$semesters = $stmt->fetchAll();

// Получение оценок с фильтрацией
$where = ["1=1"];
$params = [];

if ($student_id > 0) {
    $where[] = "g.student_id = ?";
    $params[] = $student_id;
}

if ($subject_id > 0) {
    $where[] = "g.subject_id = ?";
    $params[] = $subject_id;
}

if ($semester_id > 0) {
    $where[] = "g.semester_id = ?";
    $params[] = $semester_id;
}

$sql = "
    SELECT g.*, s.first_name, s.last_name, sub.name as subject_name, sem.name as semester_name
    FROM grades g
    LEFT JOIN students s ON g.student_id = s.id
    LEFT JOIN subjects sub ON g.subject_id = sub.id
    LEFT JOIN semesters sem ON g.semester_id = sem.id
    WHERE " . implode(" AND ", $where) . "
    ORDER BY g.date DESC, g.created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$grades = $stmt->fetchAll();

$pageTitle = 'Список оценок';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-journal-text"></i> Список оценок</h1>
            <hr>
        </div>
    </div>
    
    <!-- Фильтры -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="bi bi-funnel"></i> Фильтры</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Студент</label>
                    <select name="student_id" class="form-select">
                        <option value="">Все студенты</option>
                        <?php foreach ($students as $student): ?>
                        <option value="<?php echo $student['id']; ?>" 
                            <?php echo ($student_id == $student['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($student['last_name'] . ' ' . $student['first_name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Предмет</label>
                    <select name="subject_id" class="form-select">
                        <option value="">Все предметы</option>
                        <?php foreach ($subjects as $subject): ?>
                        <option value="<?php echo $subject['id']; ?>" 
                            <?php echo ($subject_id == $subject['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($subject['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Семестр</label>
                    <select name="semester_id" class="form-select">
                        <option value="">Все семестры</option>
                        <?php foreach ($semesters as $semester): ?>
                        <option value="<?php echo $semester['id']; ?>" 
                            <?php echo ($semester_id == $semester['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($semester['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Применить
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Таблица оценок -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Результаты поиска (найдено: <?php echo count($grades); ?>)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Студент</th>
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
                                <td><?php echo $grade['id']; ?></td>
                                <td><?php echo htmlspecialchars($grade['last_name'] . ' ' . $grade['first_name']); ?></td>
                                <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                <td>
                                    <?php 
                                    $class = getGradeClass($grade['grade']);
                                    ?>
                                    <span class="<?php echo $class; ?>">
                                        <?php echo $grade['grade']; ?>
                                    </span>
                                </td>
                                <td><?php echo getGradeTypeLabel($grade['type']); ?></td>
                                <td><?php echo htmlspecialchars($grade['semester_name']); ?></td>
                                <td><?php echo formatDate($grade['date']); ?></td>
                                <td><?php echo htmlspecialchars($grade['teacher_comment'] ?? ''); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">Нет данных</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
