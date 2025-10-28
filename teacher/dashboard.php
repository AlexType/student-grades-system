<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin', 'teacher'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();

// Получение последних оценок
$stmt = $pdo->query("
    SELECT g.*, s.first_name, s.last_name, sub.name as subject_name, sem.name as semester_name
    FROM grades g
    LEFT JOIN students s ON g.student_id = s.id
    LEFT JOIN subjects sub ON g.subject_id = sub.id
    LEFT JOIN semesters sem ON g.semester_id = sem.id
    ORDER BY g.created_at DESC
    LIMIT 10
");
$recentGrades = $stmt->fetchAll();

$pageTitle = 'Панель преподавателя';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-book-half"></i> Панель преподавателя</h1>
            <hr>
        </div>
    </div>
    
    <!-- Быстрые действия -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-pencil-square" style="font-size: 3rem; color: #667eea;"></i>
                    <h5>Ввод оценок</h5>
                    <a href="grades_input.php" class="btn btn-primary">Открыть</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-calendar-check" style="font-size: 3rem; color: #667eea;"></i>
                    <h5>Посещаемость</h5>
                    <a href="attendance.php" class="btn btn-primary">Открыть</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-journal-text" style="font-size: 3rem; color: #667eea;"></i>
                    <h5>Список оценок</h5>
                    <a href="grades_list.php" class="btn btn-primary">Открыть</a>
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
                                    <th>Студент</th>
                                    <th>Предмет</th>
                                    <th>Оценка</th>
                                    <th>Тип</th>
                                    <th>Семестр</th>
                                    <th>Дата</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentGrades as $grade): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($grade['last_name'] . ' ' . $grade['first_name']); ?></td>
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
