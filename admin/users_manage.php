<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$users = [];

// Получение списка пользователей
$stmt = $pdo->query("SELECT id, login, email, role, created_at, last_login FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

$pageTitle = 'Управление пользователями';
include __DIR__ . '/../includes/header.php';

// Обработка сообщений
$successMessage = '';
$errorMessage = '';
if (isset($_GET['success'])) {
    $successMessage = '<div class="alert alert-success alert-dismissible fade show" role="alert">Пользователь успешно удален<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}
if (isset($_GET['error'])) {
    $errorMessage = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Ошибка при удалении<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-people"></i> Управление пользователями</h1>
            <hr>
        </div>
    </div>
    
    <?php echo $successMessage . $errorMessage; ?>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Список пользователей</h5>
            <a href="user_add.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Добавить пользователя
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Логин</th>
                            <th>Email</th>
                            <th>Роль</th>
                            <th>Дата регистрации</th>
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
                                $roleColors = [
                                    'admin' => 'danger',
                                    'teacher' => 'info',
                                    'student' => 'success'
                                ];
                                $roleLabels = [
                                    'admin' => 'Администратор',
                                    'teacher' => 'Преподаватель',
                                    'student' => 'Студент'
                                ];
                                $color = $roleColors[$user['role']] ?? 'secondary';
                                $label = $roleLabels[$user['role']] ?? $user['role'];
                                ?>
                                <span class="badge bg-<?php echo $color; ?>"><?php echo $label; ?></span>
                            </td>
                            <td><?php echo date('d.m.Y', strtotime($user['created_at'])); ?></td>
                            <td><?php echo $user['last_login'] ? date('d.m.Y H:i', strtotime($user['last_login'])) : 'Никогда'; ?></td>
                            <td>
                                <a href="user_edit.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="user_delete.php" style="display:inline;" onsubmit="return confirm('Вы уверены, что хотите удалить этого пользователя?');">
                                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-action">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
