<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/teacher_functions.php';
require_once __DIR__ . '/../includes/general_functions.php';

requireRole('teacher');

$error = '';
$success = '';
$pdo = require_once __DIR__ . '/../config/database.php';
$pdo = getDBConnection();

$groups = getAllGroups();
$subjects = getAllSubjects();
$semesters = getAllSemesters();

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = sanitizeInput($_POST['student_id'] ?? '');
    $subject_id = sanitizeInput($_POST['subject_id'] ?? '');
    $semester_id = sanitizeInput($_POST['semester_id'] ?? '');
    $grade = sanitizeInput($_POST['grade'] ?? '');
    $type = sanitizeInput($_POST['type'] ?? '');
    $date = sanitizeInput($_POST['date'] ?? '');
    $comment = sanitizeInput($_POST['comment'] ?? '');
    
    if (empty($student_id) || empty($subject_id) || empty($semester_id) || empty($grade) || empty($type) || empty($date)) {
        $error = 'Заполните все обязательные поля';
    } else {
        $result = addGrade([
            'student_id' => $student_id,
            'subject_id' => $subject_id,
            'semester_id' => $semester_id,
            'grade' => $grade,
            'type' => $type,
            'date' => $date,
            'comment' => $comment
        ]);
        
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = 'Ввод оценок';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h2><i class="bi bi-pencil-square"></i> Ввод оценок</h2>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success" role="alert">
        <i class="bi bi-check-circle"></i> <?php echo $success; ?>
    </div>
<?php endif; ?>

<div class="row mt-3">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clipboard-plus"></i> Новая оценка</h5>
            </div>
            <div class="card-body">
                <form method="POST" id="gradeForm">
                    <div class="mb-3">
                        <label for="group_id" class="form-label">Группа *</label>
                        <select class="form-select" id="group_id" name="group_id" required onchange="loadStudents()">
                            <option value="">Выберите группу</option>
                            <?php foreach ($groups as $group): ?>
                                <option value="<?php echo $group['id']; ?>">
                                    <?php echo htmlspecialchars($group['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="student_id" class="form-label">Студент *</label>
                        <select class="form-select" id="student_id" name="student_id" required>
                            <option value="">Сначала выберите группу</option>
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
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
                        <div class="col-md-6">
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
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <label for="grade" class="form-label">Оценка *</label>
                            <input type="number" class="form-control" id="grade" name="grade" 
                                   min="2" max="5" step="0.5" placeholder="2.0 - 5.0" required>
                        </div>
                        <div class="col-md-4">
                            <label for="type" class="form-label">Тип *</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Выберите тип</option>
                                <option value="exam">Экзамен</option>
                                <option value="test">Зачет</option>
                                <option value="coursework">Курсовая</option>
                                <option value="practice">Практика</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="date" class="form-label">Дата *</label>
                            <input type="date" class="form-control" id="date" name="date" required>
                        </div>
                    </div>
                    
                    <div class="mb-3 mt-3">
                        <label for="comment" class="form-label">Комментарий</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3"></textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-check-circle"></i> Сохранить оценку
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Установить сегодняшнюю дату по умолчанию
document.getElementById('date').valueAsDate = new Date();

function loadStudents() {
    const groupId = document.getElementById('group_id').value;
    if (!groupId) {
        document.getElementById('student_id').innerHTML = '<option value="">Сначала выберите группу</option>';
        return;
    }
    
    fetch(`../api/get_students.php?group_id=${groupId}`)
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('student_id');
            select.innerHTML = '<option value="">Выберите студента</option>';
            data.forEach(student => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = `${student.last_name} ${student.first_name} ${student.middle_name || ''}`;
                select.appendChild(option);
            });
        })
        .catch(error => console.error('Ошибка:', error));
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

