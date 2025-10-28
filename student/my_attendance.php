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

// Получение посещаемости
$stmt = $pdo->prepare("
    SELECT a.*, s.name as subject_name, sem.name as semester_name
    FROM attendance a
    LEFT JOIN subjects s ON a.subject_id = s.id
    LEFT JOIN semesters sem ON a.semester_id = sem.id
    WHERE a.student_id = ?
    ORDER BY a.date DESC
");
$stmt->execute([$student['id']]);
$attendance = $stmt->fetchAll();

// Подсчет статистики
$presentCount = 0;
$absentCount = 0;
$lateCount = 0;
$illCount = 0;

foreach ($attendance as $record) {
    if ($record['status'] === 'present') $presentCount++;
    if ($record['status'] === 'absent') $absentCount++;
    if ($record['status'] === 'late') $lateCount++;
    if ($record['status'] === 'ill') $illCount++;
}

$total = count($attendance);
$attendancePercent = $total > 0 ? round(($presentCount / $total) * 100, 2) : 0;

$pageTitle = 'Моя посещаемость';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-calendar-check"></i> Моя посещаемость</h1>
            <hr>
        </div>
    </div>
    
    <!-- Статистика посещаемости -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h2><?php echo $attendancePercent; ?>%</h2>
                    <p class="text-muted">Посещаемость</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="text-success"><?php echo $presentCount; ?></h2>
                    <p class="text-muted"><i class="bi bi-check-circle-fill"></i> Присутствовал</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="text-danger"><?php echo $absentCount; ?></h2>
                    <p class="text-muted"><i class="bi bi-x-circle-fill"></i> Отсутствовал</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <h2 class="text-warning"><?php echo $lateCount; ?></h2>
                    <p class="text-muted"><i class="bi bi-clock-history"></i> Опоздал</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Таблица посещаемости -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">История посещаемости</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Предмет</th>
                            <th>Семестр</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($attendance): ?>
                            <?php foreach ($attendance as $record): ?>
                            <tr>
                                <td><?php echo date('d.m.Y', strtotime($record['date'])); ?></td>
                                <td><?php echo htmlspecialchars($record['subject_name']); ?></td>
                                <td><?php echo htmlspecialchars($record['semester_name']); ?></td>
                                <td>
                                    <?php
                                    $statusLabels = [
                                        'present' => ['text' => 'Присутствовал', 'class' => 'attendance-present'],
                                        'absent' => ['text' => 'Отсутствовал', 'class' => 'attendance-absent'],
                                        'late' => ['text' => 'Опоздал', 'class' => 'attendance-late'],
                                        'ill' => ['text' => 'Болел', 'class' => 'attendance-ill']
                                    ];
                                    $statusInfo = $statusLabels[$record['status']] ?? ['text' => $record['status'], 'class' => ''];
                                    ?>
                                    <span class="<?php echo $statusInfo['class']; ?>">
                                        <i class="bi <?php 
                                        echo $record['status'] === 'present' ? 'bi-check-circle-fill' : 
                                            ($record['status'] === 'absent' ? 'bi-x-circle-fill' : 
                                            ($record['status'] === 'late' ? 'bi-clock-history' : 'bi-heart-pulse')); 
                                        ?>"></i>
                                        <?php echo $statusInfo['text']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">Нет данных о посещаемости</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
