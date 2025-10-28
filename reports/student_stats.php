<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/student_functions.php';

requireLogin(); // Доступ для всех зарегистрированных

$user = getCurrentUser();

if ($user['role'] === 'student') {
    requireRole('student');
    $student = getStudentInfo($user['id']);
    $average = calculateAverageGrade($student['id']);
    $attendanceStats = getAttendanceStats($student['id']);
    $grades = getStudentGrades($student['id']);
    
    $pageTitle = 'Статистика';
    require_once __DIR__ . '/../includes/header.php';
    ?>
    
    <div class="row">
        <div class="col-12">
            <h2><i class="bi bi-graph-up"></i> Моя статистика</h2>
        </div>
    </div>
    
    <div class="row mt-3">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clipboard-data"></i> Общая информация</h5>
                </div>
                <div class="card-body">
                    <p><strong>Средний балл:</strong> <span class="text-primary"><?php echo $average; ?></span></p>
                    <p><strong>Посещаемость:</strong> 
                        <span class="badge bg-<?php echo $attendanceStats['percent'] >= 80 ? 'success' : ($attendanceStats['percent'] >= 60 ? 'warning' : 'danger'); ?>">
                            <?php echo $attendanceStats['percent']; ?>%
                        </span>
                    </p>
                    <p><strong>Всего занятий:</strong> <?php echo $attendanceStats['total']; ?></p>
                    <p><strong>Посещено:</strong> <?php echo $attendanceStats['present']; ?></p>
                    <p><strong>Пропусков:</strong> <?php echo $attendanceStats['absent']; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Распределение оценок</h5>
                </div>
                <div class="card-body">
                    <?php
                    $gradeCounts = ['5' => 0, '4' => 0, '3' => 0, '2' => 0];
                    foreach ($grades as $g) {
                        $grade = round($g['grade']);
                        if (isset($gradeCounts[$grade])) {
                            $gradeCounts[$grade]++;
                        }
                    }
                    ?>
                    <p>Отлично (5): <span class="badge bg-success"><?php echo $gradeCounts['5']; ?></span></p>
                    <p>Хорошо (4): <span class="badge bg-info"><?php echo $gradeCounts['4']; ?></span></p>
                    <p>Удовлетворительно (3): <span class="badge bg-warning"><?php echo $gradeCounts['3']; ?></span></p>
                    <p>Неудовлетворительно (2): <span class="badge bg-danger"><?php echo $gradeCounts['2']; ?></span></p>
                </div>
            </div>
        </div>
    </div>
    
    <?php
} else {
    redirect('../index.php');
}
    
require_once __DIR__ . '/../includes/footer.php';
?>

