<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/student_functions.php';

requireRole('student');

$user = getCurrentUser();
$student = getStudentInfo($user['id']);
$average = calculateAverageGrade($student['id']);
$attendanceStats = getAttendanceStats($student['id']);
$lastGrades = getLastGrades($student['id'], 5);

$pageTitle = 'Панель студента';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="dashboard-welcome">
            <h2><i class="bi bi-person-circle"></i> Добро пожаловать, <?php echo htmlspecialchars($student['first_name']); ?>!</h2>
            <p class="mb-0">Ваша группа: <strong><?php echo htmlspecialchars($student['group_name']); ?></strong></p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-number"><?php echo $average; ?></div>
            <div class="stats-label">Средний балл</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-number"><?php echo $attendanceStats['percent']; ?>%</div>
            <div class="stats-label">Посещаемость</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-number"><?php echo $attendanceStats['total']; ?></div>
            <div class="stats-label">Всего занятий</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card">
            <div class="stats-number"><?php echo $attendanceStats['absent']; ?></div>
            <div class="stats-label">Пропусков</div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Последние оценки</h5>
            </div>
            <div class="card-body">
                <?php if (empty($lastGrades)): ?>
                    <div class="empty-state">
                        <i class="bi bi-journal"></i>
                        <p>Нет оценок</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Предмет</th>
                                    <th>Оценка</th>
                                    <th>Тип</th>
                                    <th>Дата</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lastGrades as $grade): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                        <td>
                                            <?php 
                                            $gradeValue = $grade['grade'];
                                            $class = '';
                                            if ($gradeValue >= 4.5) $class = 'grade-excellent';
                                            elseif ($gradeValue >= 3.5) $class = 'grade-good';
                                            elseif ($gradeValue >= 3.0) $class = 'grade-satisfactory';
                                            else $class = 'grade-unsatisfactory';
                                            ?>
                                            <span class="<?php echo $class; ?>"><?php echo $gradeValue; ?></span>
                                        </td>
                                        <td>
                                            <?php 
                                            $types = ['exam' => 'Экзамен', 'test' => 'Зачет', 'coursework' => 'Курсовая', 'practice' => 'Практика'];
                                            echo $types[$grade['type']] ?? $grade['type'];
                                            ?>
                                        </td>
                                        <td><?php echo formatDate($grade['date']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

