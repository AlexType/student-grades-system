<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Получение данных студента
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: students_manage.php');
    exit;
}

// Получение списка групп
$stmt = $pdo->query("SELECT * FROM groups ORDER BY name");
$groups = $stmt->fetchAll();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $middle_name = trim($_POST['middle_name'] ?? '');
    $group_id = intval($_POST['group_id'] ?? 0);
    $student_number = trim($_POST['student_number'] ?? '');
    $enrollment_year = intval($_POST['enrollment_year'] ?? date('Y'));
    
    if (empty($first_name) || empty($last_name) || $group_id <= 0 || empty($student_number)) {
        $message = '<div class="alert alert-danger">Заполните все обязательные поля</div>';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE students SET first_name = ?, last_name = ?, middle_name = ?, group_id = ?, student_number = ?, enrollment_year = ? WHERE id = ?");
            $stmt->execute([$first_name, $last_name, $middle_name, $group_id, $student_number, $enrollment_year, $id]);
            $message = '<div class="alert alert-success">Студент обновлен успешно</div>';
            // Обновляем данные
            $student['first_name'] = $first_name;
            $student['last_name'] = $last_name;
            $student['middle_name'] = $middle_name;
            $student['group_id'] = $group_id;
            $student['student_number'] = $student_number;
            $student['enrollment_year'] = $enrollment_year;
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Ошибка: ' . $e->getMessage() . '</div>';
        }
    }
}

$pageTitle = 'Редактирование студента';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-pencil"></i> Редактирование студента</h1>
            <hr>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Изменение данных</h5>
                </div>
                <div class="card-body">
                    <?php echo $message; ?>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="last_name" class="form-label">Фамилия *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required
                                       value="<?php echo htmlspecialchars($student['last_name']); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="first_name" class="form-label">Имя *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required
                                       value="<?php echo htmlspecialchars($student['first_name']); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="middle_name" class="form-label">Отчество</label>
                                <input type="text" class="form-control" id="middle_name" name="middle_name"
                                       value="<?php echo htmlspecialchars($student['middle_name'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="group_id" class="form-label">Группа *</label>
                            <select class="form-select" id="group_id" name="group_id" required>
                                <option value="">Выберите группу</option>
                                <?php foreach ($groups as $group): ?>
                                <option value="<?php echo $group['id']; ?>" 
                                    <?php echo ($student['group_id'] == $group['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($group['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="student_number" class="form-label">Номер зачетной книжки *</label>
                            <input type="text" class="form-control" id="student_number" name="student_number" required
                                   value="<?php echo htmlspecialchars($student['student_number']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="enrollment_year" class="form-label">Год поступления *</label>
                            <input type="number" class="form-control" id="enrollment_year" name="enrollment_year" 
                                   min="2000" max="<?php echo date('Y'); ?>" required
                                   value="<?php echo $student['enrollment_year']; ?>">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                        <a href="students_manage.php" class="btn btn-secondary">Отмена</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
