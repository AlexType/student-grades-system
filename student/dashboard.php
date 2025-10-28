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
$stmt = $pdo->prepare("
    SELECT s.*, g.name as group_name, u.email
    FROM students s
    LEFT JOIN groups g ON s.group_id = g.id
    LEFT JOIN users u ON s.user_id = u.id
    WHERE s.user_id = ?
");
$stmt->execute([$userId]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: ../logout.php');
    exit;
}

// Получение средней статистики
$stmt = $pdo->prepare("
    SELECT AVG(grade) as avg_grade, COUNT(*) as total_grades
    FROM grades
    WHERE student_id = ?
");
$stmt->execute([$student['id']]);
$stats = $stmt->fetch();

// Получение последних оценок
$stmt = $pdo->prepare("
    SELECT g.*, s.name as subject_name, sem.name as semester_name
    FROM grades g
    LEFT JOIN subjects s ON g.subject_id = s.id
    LEFT JOIN semesters sem ON g.semester_id = sem.id
    WHERE g.student_id = ?
    ORDER BY g.date DESC
    LIMIT 5
");
$stmt->execute([$student['id']]);
$recentGrades = $stmt->fetchAll();

$pageTitle = 'Панель студента';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-person-circle"></i> Моя панель</h1>
            <hr>
        </div>
    </div>
    
    <!-- Информация о студенте -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-person-badge"></i> Личная информация</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Фамилия:</strong> <?php echo htmlspecialchars($student['last_name']); ?></p>
                            <p><strong>Имя:</strong> <?php echo htmlspecialchars($student['first_name']); ?></p>
                            <?php if ($student['middle_name']): ?>
                            <p><strong>Отчество:</strong> <?php echo htmlspecialchars($student['middle_name']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Номер зачетной книжки:</strong> <code><?php echo htmlspecialchars($student['student_number']); ?></code></p>
                            <p><strong>Группа:</strong> <?php echo htmlspecialchars($student['group_name']); ?></p>
                            <p><strong>Год поступления:</strong> <?php echo $student['enrollment_year']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card card-stat">
                <div class="card-body text-center">
                    <div class="stat-number"><?php echo $stats['avg_grade'] ? number_format($stats['avg_grade'], 2) : 'Нет данных'; ?></div>
                    <div class="stat-label">Средний балл</div>
                    <hr>
                    <div class="stat-label">Всего оценок: <?php echo $stats['total_grades']; ?></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Б grooming реакции -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-journal-text" style="font-size: 3rem; color: #667eea;"></i>
                    <h5>Мои оценки</h5>
                    <a href="my_grades.php" class="btn btn-primary">Открыть</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-graph-up" style="font-size: 3rem; color: #667eea;"></i>
                    <h5>Статистика</h5>
                    <a href="my_stats.php" class="btn btn-primary">Открыть</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-calendar-check" style="font-size: 3rem; color: #667eea;"></i>
                    <h5>Посещаемость</h5>
                    <a href="my_attendance.php" class="btn btn-primary">Открыть</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Последние оценки -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Последние оценки</h5>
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
                                <?php if ($recentGrades): ?>
                                    <?php foreach ($recentGrades as $grade): ?>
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
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
