<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/admin_functions.php';
require_once __DIR__ . '/../includes/general_functions.php';

requireRole('admin');

// Обработка изменения роли
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role'])) {
    $user_id = sanitizeInput($_POST['user_id']);
    $new_role = sanitizeInput($_POST['role']);
    
    $result = updateUserRole($user_id, $new_role);
    if ($result['success']) {
        setFlashMessage('success', 'Роль обновлена');
    } else {
        setFlashMessage('error', $result['message']);
    }
    redirect('users_manage.php');
}

$users = getAllUsers();

$pageTitle = 'Управление пользователями';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h2><i class="bi bi-person-gear"></i> Управление пользователями</h2>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-list"></i> Пользователи системы</h5>
            </div>
            <div class="card-body">
                <?php if (empty($users)): ?>
                    <div class="empty-state">
                        <i class="bi bi-people"></i>
                        <p>Нет пользователей</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Логин</th>
                                    <th>Email</th>
                                    <th>Роль</th>
                                    <th>Регистрация</th>
                                    <th>Последний вход</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td><?php echo htmlspecialchars($user['login']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <?php 
                                            $roles = [
                                                'admin' => '<span class="badge bg-danger">Администратор</span>',
                                                'teacher' => '<span class="badge bg-info">Преподаватель</span>',
                                                'student' => '<span class="badge bg-success">Студент</span>'
                                            ];
                                            echo $roles[$user['role']] ?? $user['role'];
                                            ?>
                                        </td>
                                        <td><?php echo formatDate($user['created_at']); ?></td>
                                        <td><?php echo $user['last_login'] ? formatDateTime($user['last_login']) : '-' ; ?></td>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <select name="role" class="form-select form-select-sm d-inline-block" style="width: auto;">
                                                    <option value="student" <?php echo $user['role'] == 'student' ? 'selected' : ''; ?>>Студент</option>
                                                    <option value="teacher" <?php echo $user['role'] == 'teacher' ? 'selected' : ''; ?>>Преподаватель</option>
                                                    <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Администратор</option>
                                                </select>
                                                <button type="submit" name="change_role" class="btn btn-sm btn-primary">
                                                    <i class="bi bi-check"></i> Изменить
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

