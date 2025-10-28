<?php
require_once 'includes/session.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

require_once 'config/database.php';

$pdo = getConnection();
$userId = getUserId();
$userRole = getUserRole();

// Получение информации о пользователе
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_password') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $message = '<div class="alert alert-danger">Заполните все поля</div>';
    } elseif ($newPassword !== $confirmPassword) {
        $message = '<div class="alert alert-danger">Новые пароли не совпадают</div>';
    } elseif (strlen($newPassword) < 6) {
        $message = '<div class="alert alert-danger">Пароль должен быть не менее 6 символов</div>';
    } else {
        // Проверка текущего пароля
        if (password_verify($currentPassword, $user['password'])) {
            // Обновление пароля
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashedPassword, $userId]);
            $message = '<div class="alert alert-success">Пароль успешно изменен</div>';
        } else {
            $message = '<div class="alert alert-danger">Неверный текущий пароль</div>';
        }
    }
}

$pageTitle = 'Профиль';
include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-person"></i> Мой профиль</h1>
            <hr>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Личная информация</h5>
                </div>
                <div class="card-body">
                    <p><strong>Логин:</strong> <?php echo htmlspecialchars($user['login']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p><strong>Роль:</strong> 
                        <?php
                        $roleLabels = [
                            'admin' => 'Администратор',
                            'teacher' => 'Преподаватель',
                            'student' => 'Студент'
                        ];
                        echo $roleLabels[$user['role']] ?? $user['role'];
                        ?>
                    </p>
                    <p><strong>Дата регистрации:</strong> <?php echo date('d.m.Y', strtotime($user['created_at'])); ?></p>
                    <?php if ($user['last_login']): ?>
                        <p><strong>Последний вход:</strong> <?php echo date('d.m.Y H:i', strtotime($user['last_login'])); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-key"></i> Смена пароля</h5>
                </div>
                <div class="card-body">
                    <?php echo $message; ?>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <input type="hidden" name="action" value="change_password">
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Текущий пароль *</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Новый пароль *</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6">
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Подтвердите новый пароль *</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Изменить пароль
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
