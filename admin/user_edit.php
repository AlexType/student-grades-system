<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Получение данных пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: users_manage.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? 'student';
    $password = $_POST['password'] ?? '';
    
    if (empty($login) || empty($email)) {
        $message = '<div class="alert alert-danger">Заполните все обязательные поля</div>';
    } else {
        try {
            if (!empty($password)) {
                // Обновление с паролем
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET login = ?, email = ?, role = ?, password = ? WHERE id = ?");
                $stmt->execute([$login, $email, $role, $hashedPassword, $id]);
            } else {
                // Обновление без пароля
                $stmt = $pdo->prepare("UPDATE users SET login = ?, email = ?, role = ? WHERE id = ?");
                $stmt->execute([$login, $email, $role, $id]);
            }
            $message = '<div class="alert alert-success">Пользователь обновлен успешно</div>';
            // Обновляем данные
            $user['login'] = $login;
            $user['email'] = $email;
            $user['role'] = $role;
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Ошибка: ' . $e->getMessage() . '</div>';
        }
    }
}

$pageTitle = 'Редактирование пользователя';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-pencil"></i> Редактирование пользователя</h1>
            <hr>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Изменение данных</h5>
                </div>
                <div class="card-body">
                    <?php echo $message; ?>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="login" class="form-label">Логин *</label>
                            <input type="text" class="form-control" id="login" name="login" required
                                   value="<?php echo htmlspecialchars($user['login']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required
                                   value="<?php echo htmlspecialchars($user['email']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="role" class="form-label">Роль *</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="student" <?php echo $user['role'] === 'student' ? 'selected' : ''; ?>>Студент</option>
                                <option value="teacher" <?php echo $user['role'] === 'teacher' ? 'selected' : ''; ?>>Преподаватель</option>
                                <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Администратор</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Новый пароль (оставьте пустым, чтобы не менять)</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                        <a href="users_manage.php" class="btn btn-secondary">Отмена</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
