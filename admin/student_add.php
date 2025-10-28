<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$message = '';

$pdo = getConnection();

// Получение списка групп
$stmt = $pdo->query("SELECT * FROM groups ORDER BY name");
$groups = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $middle_name = trim($_POST['middle_name'] ?? '');
    $group_id = intval($_POST['group_id'] ?? 0);
    $student_number = trim($_POST['student_number'] ?? '');
    $enrollment_year = intval($_POST['enrollment_year'] ?? date('Y'));
    $login = trim($_POST['login'] ?? '');
    $password = trim($_POST['password'] ?? 'password');
    $email = trim($_POST['email'] ?? '');
    
    if (empty($first_name) || empty($last_name) || $group_id <= 0 || empty($student_number) || empty($login)) {
        $message = '<div class="alert alert-danger">Заполните все обязательные поля</div>';
    } else {
        try {
            // Начинаем транзакцию
            $pdo->beginTransaction();
            
            // Создаем пользователя
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            if (empty($email)) {
                $email = strtolower($login) . '@university.edu';
            }
            
            $stmt = $pdo->prepare("INSERT INTO users (login, password, email, role) VALUES (?, ?, ?, 'student')");
            $stmt->execute([$login, $hashed_password, $email]);
            $user_id = $pdo->lastInsertId();
            
            // Создаем студента
            $stmt = $pdo->prepare("INSERT INTO students (user_id, first_name, last_name, middle_name, group_id, student_number, enrollment_year) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $first_name, $last_name, $middle_name, $group_id, $student_number, $enrollment_year]);
            
            // Подтверждаем транзакцию
            $pdo->commit();
            
            $message = '<div class="alert alert-success">Студент добавлен успешно! Логин: ' . htmlspecialchars($login) . ', Пароль: ' . htmlspecialchars($password) . '</div>';
            $_POST = [];
        } catch (PDOException $e) {
            // Откатываем транзакцию при ошибке
            $pdo->rollBack();
            $message = '<div class="alert alert-danger">Ошибка: ' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    }
}

$pageTitle = 'Добавление студента';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-plus-circle"></i> Добавление студента</h1>
            <hr>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Новый студент</h5>
                </div>
                <div class="card-body">
                    <?php echo $message; ?>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Пользователь будет создан автоматически
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="login" class="form-label">Логин для входа *</label>
                                <input type="text" class="form-control" id="login" name="login" required
                                       value="<?php echo htmlspecialchars($_POST['login'] ?? ''); ?>"
                                       placeholder="Пример: student4">
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label">Пароль *</label>
                                <input type="text" class="form-control" id="password" name="password" required
                                       value="<?php echo htmlspecialchars($_POST['password'] ?? 'password'); ?>"
                                       placeholder="По умолчанию: password">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email (необязательно)</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                   placeholder="Будет сгенерирован автоматически, если не указан">
                        </div>
                        
                        <hr>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="last_name" class="form-label">Фамилия *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required
                                       value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="first_name" class="form-label">Имя *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required
                                       value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="middle_name" class="form-label">Отчество</label>
                                <input type="text" class="form-control" id="middle_name" name="middle_name"
                                       value="<?php echo htmlspecialchars($_POST['middle_name'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="group_id" class="form-label">Группа *</label>
                            <select class="form-select" id="group_id" name="group_id" required>
                                <option value="">Выберите группу</option>
                                <?php foreach ($groups as $group): ?>
                                <option value="<?php echo $group['id']; ?>">
                                    <?php echo htmlspecialchars($group['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="student_number" class="form-label">Номер зачетной книжки *</label>
                            <input type="text" class="form-control" id="student_number" name="student_number" required
                                   value="<?php echo htmlspecialchars($_POST['student_number'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="enrollment_year" class="form-label">Год поступления *</label>
                            <input type="number" class="form-control" id="enrollment_year" name="enrollment_year" 
                                   min="2000" max="<?php echo date('Y'); ?>" required
                                   value="<?php echo htmlspecialchars($_POST['enrollment_year'] ?? date('Y')); ?>">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Добавить</button>
                        <a href="students_manage.php" class="btn btn-secondary">Отмена</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

