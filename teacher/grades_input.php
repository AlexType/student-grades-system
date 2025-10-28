<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin', 'teacher'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$message = '';

// Получение списков для выпадающих меню
$stmt = $pdo->query("SELECT * FROM students ORDER BY last_name, first_name");
$students = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM subjects ORDER BY name");
$subjects = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM semesters ORDER BY start_date DESC");
$semesters = $stmt->fetchAll();

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id'] ?? 0);
    $subject_id = intval($_POST['subject_id'] ?? 0);
    $semester_id = intval($_POST['semester_id'] ?? 0);
    $grade = floatval($_POST['grade'] ?? 0);
    $type = $_POST['type'] ?? '';
    $date = $_POST['date'] ?? '';
    $comment = trim($_POST['comment'] ?? '');
    
    if ($student_id && $subject_id && $semester_id && $grade >= 2 && $grade <= 5 && $date) {
        try {
            // Проверка существования оценки для этой комбинации
            $stmt = $pdo->prepare("
                SELECT id FROM grades 
                WHERE student_id = ? AND subject_id = ? AND semester_id = ? AND date = ?
            ");
            $stmt->execute([$student_id, $subject_id, $semester_id, $date]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                // Обновление существующей оценки
                $stmt = $pdo->prepare("
                    UPDATE grades 
                    SET grade = ?, type = ?, teacher_comment = ? 
                    WHERE id = ?
                ");
                $stmt->execute([$grade, $type, $comment, $existing['id']]);
                $message = '<div class="alert alert-success">Оценка обновлена успешно</div>';
            } else {
                // Добавление новой оценки
                $stmt = $pdo->prepare("
                    INSERT INTO grades (student_id, subject_id, semester_id, grade, type, date, teacher_comment) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$student_id, $subject_id, $semester_id, $grade, $type, $date, $comment]);
                $message = '<div class="alert alert-success">Оценка добавлена успешно</div>';
            }
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Ошибка: ' . $e->getMessage() . '</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">Заполните все обязательные поля корректно</div>';
    }
}

$pageTitle = 'Ввод оценок';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-pencil-square"></i> Ввод оценок</h1>
            <hr>
        </div>
    </div>
    
    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Добавить оценку</h5>
                </div>
                <div class="card-body">
                    <?php echo $message; ?>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="student_id" class="form-label">Студент *</label>
                            <select class="form-select" id="student_id" name="student_id" required>
                                <option value="">Выберите студента</option>
                                <?php foreach ($students as $student): ?>
                                <option value="<?php echo $student['id']; ?>">
                                    <?php echo htmlspecialchars($student['last_name'] . ' ' . $student['first_name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject_id" class="form-label">Предмет *</label>
                            <select class="form-select" id="subject_id" name="subject_id" required>
                                <option value="">Выберите предмет</option>
                                <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>">
                                    <?php echo htmlspecialchars($subject['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="semester_id" class="form-label">Семестр *</label>
                            <select class="form-select" id="semester_id" name="semester_id" required>
                                <option value="">Выберите семестр</option>
                                <?php foreach ($semesters as $semester): ?>
                                <option value="<?php echo $semester['id']; ?>">
                                    <?php echo htmlspecialchars($semester['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="type" class="form-label">Тип оценки *</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Выберите тип</option>
                                <option value="exam">Экзамен</option>
                                <option value="test">Зачет</option>
                                <option value="coursework">Курсовая работа</option>
                                <option value="practice">Практика</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="grade" class="form-label">Оценка (2-5) *</label>
                            <input type="number" 
                                   class="form-control" 
                                   id="grade" 
                                   name="grade" 
                                   min="2" 
                                   max="5" 
                                   step="0.1"
                                   required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="date" class="form-label">Дата *</label>
                            <input type="date" 
                                   class="form-control" 
                                   id="date" 
                                   name="date" 
                                   required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="comment" class="form-label">Комментарий преподавателя</label>
                            <textarea class="form-control" 
                                      id="comment" 
                                      name="comment" 
                                      rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Сохранить оценку
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Информация</h5>
                </div>
                <div class="card-body">
                    <p><strong>Оценки:</strong></p>
                    <ul>
                        <li>5 (Отлично)</li>
                        <li>4 (Хорошо)</li>
                        <li>3 (Удовлетворительно)</li>
                        <li>2 (Неудовлетворительно)</li>
                    </ul>
                    <hr>
                    <p><strong>Типы оценок:</strong></p>
                    <ul>
                        <li><strong>Экзамен</strong> - итоговый экзамен</li>
                        <li><strong>Зачет</strong> - зачетное задание</li>
                        <li><strong>Курсовая работа</strong> - курсовая работа</li>
                        <li><strong>Практика</strong> - практические занятия</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
