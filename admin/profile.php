<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/admin_functions.php';
require_once __DIR__ . '/../includes/general_functions.php';

requireRole('admin');

$error = '';
$success = '';

$user = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (!empty($new_password)) {
        if ($new_password !== $confirm_password) {
            $error = 'Пароли не совпадают';
        } elseif (strlen($new_password) < 6) {
            $error = 'Пароль должен быть не менее 6 символов';
        } else {
            try {
                $pdo = getDBConnection();
                $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$password_hash, $user['id']]);
                
                $success = 'Пароль успешно изменен';
            } catch (PDOException $e) {
                $error = 'Ошибка обновления пароля: ' . $e->getMessage();
            }
        }
    }
}

$pageTitle = 'Мой профиль';

// Определяем базовый путь
$basePath = '/student-grades-system';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3><i class="bi bi-person-circle"></i> Мой профиль</h3>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <div class="mb-4">
                    <h5 class="border-bottom pb-2">Информация о пользователе</h5>
                    <div class="row mt-3">
                        <div class="col-sm-3"><strong>Логин:</strong></div>
                        <div class="col-sm-9"><?php echo htmlspecialchars($user['login']); ?></div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-sm-3"><strong>Email:</strong></div>
                        <div class="col-sm-9"><?php echo htmlspecialchars($user['email']); ?></div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-sm-3"><strong>Роль:</strong></div>
                        <div class="col-sm-9">
                            <span class="badge bg-primary">
                                <?php 
                                $roles = ['admin' => 'Администратор', 'teacher' => 'Преподаватель', 'student' => 'Студент'];
                                echo $roles[$user['role']] ?? $user['role']; 
                                ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="border-top pt-4">
                    <h5 class="mb-3">Изменить пароль</h5>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Новый пароль</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" 
                                   placeholder="Введите новый пароль" minlength="6">
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Подтвердите пароль</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   placeholder="Введите пароль еще раз">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-lock"></i> Изменить пароль
                        </button>
                    </form>
                </div>

                <div class="alert alert-info mt-4">
                    <i class="bi bi-info-circle"></i> 
                    <strong>Информация:</strong> Для изменения email или логина обратитесь к администратору системы.
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

