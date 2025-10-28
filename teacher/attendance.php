<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin', 'teacher'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$message = '';

// Получение списков
$stmt = $pdo->query("SELECT * FROM students ORDER BY last_name, first_name");
$students = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM subjects ORDER BY name");
$subjects = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM semesters ORDER BY start_date DESC");
$semesters = $stmt->fetchAll();

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_ids'])) {
    $subject_id = intval($_POST['subject_id'] ?? 0);
    $semester_id = intval($_POST['semester_id'] ?? 0);
    $date = $_POST['date'] ?? '';
    $attendances = $_POST['attendances'] ?? [];
    
    if ($subject_id && $semester_id && $date) {
        try {
            foreach ($_POST['student_ids'] as $student_id) {
                $status = $attendances[$student_id] ?? 'present';
                
                // Проверка существования записи
                $stmt = $pdo->prepare("
                    SELECT id FROM attendance 
                    WHERE student_id = ? AND subject_id = ? AND semester_id = ? AND date = ?
                ");
                $stmt->execute([$student_id, $subject_id, $semester_id, $date]);
                $existing = $stmt->fetch();
                
                if ($existing) {
                    // Обновление
                    $stmt = $pdo->prepare("UPDATE attendance SET status = ? WHERE id = ?");
                    $stmt->execute([$status, $existing['id']]);
                } else {
                    // Вставка
                    $stmt = $pdo->prepare("
                        INSERT INTO attendance (student_id, subject_id, semester_id, date, status) 
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$student_id, $subject_id, $semester_id, $date, $status]);
                }
            }
            $message = '<div class="alert alert-success">Посещаемость сохранена</div>';
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Ошибка: ' . $e->getMessage() . '</div>';
        }
    }
}

$pageTitle = 'Учет посещаемости';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-calendar-check"></i> Учет посещаемости</h1>
            <hr>
        </div>
    </div>
    
    <?php echo $message; ?>
    
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Параметры занятия</h5>
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Предмет *</label>
                    <select name="subject_id" class="form-select" required>
                        <option value="">Выберите предмет</option>
                        <?php foreach ($subjects as $subject): ?>
                        <option value="<?php echo $subject['id']; ?>" 
                            <?php echo (isset($_GET['subject_id']) && $_GET['subject_id'] == $subject['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($subject['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Семестр *</label>
                    <select name="semester_id" class="form-select" required>
                        <option value="">Выберите семестр</option>
                        <?php foreach ($semesters as $semester): ?>
                        <option value="<?php echo $semester['id']; ?>" 
                            <?php echo (isset($_GET['semester_id']) && $_GET['semester_id'] == $semester['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($semester['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Дата *</label>
                    <input type="date" name="date" class="form-control" required
                           value="<?php echo $_GET['date'] ?? date('Y-m-d'); ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Загрузить
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <?php if (isset($_GET['subject_id']) && isset($_GET['semester_id']) && isset($_GET['date'])): ?>
    <form method="POST">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Отметка посещаемости</h5>
            </div>
            <div class="card-body">
                <input type="hidden" name="subject_id" value="<?php echo $_GET['subject_id']; ?>">
                <input type="hidden" name="semester_id" value="<?php echo $_GET['semester_id']; ?>">
                <input type="hidden" name="date" value="<?php echo $_GET['date']; ?>">
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Студент</th>
                                <th>Присутствовал</th>
                                <th>Отсутствовал</th>
                                <th>Опоздал</th>
                                <th>Болел</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['last_name'] . ' ' . $student['first_name']); ?></td>
                                <td>
                                    <input type="radio" name="attendances[<?php echo $student['id']; ?>]" 
                                           value="present" class="form-check-input" required checked>
                                    <input type="hidden" name="student_ids[]" value="<?php echo $student['id']; ?>">
                                </td>
                                <td>
                                    <input type="radio" name="attendances[<?php echo $student['id']; ?>]" 
                                           value="absent" class="form-check-input">
                                </td>
                                <td>
                                    <input type="radio" name="attendances[<?php echo $student['id']; ?>]" 
                                           value="late" class="form-check-input">
                                </td>
                                <td>
                                    <input type="radio" name="attendances[<?php echo $student['id']; ?>]" 
                                           value="ill" class="form-check-input">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Сохранить посещаемость
                </button>
            </div>
        </div>
    </form>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
