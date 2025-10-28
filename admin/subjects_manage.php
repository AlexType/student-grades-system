<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();

// Получение списка предметов
$stmt = $pdo->query("SELECT * FROM subjects ORDER BY name");
$subjects = $stmt->fetchAll();

$pageTitle = 'Управление предметами';
include __DIR__ . '/../includes/header.php';

// Обработка сообщений
$successMessage = '';
$errorMessage = '';
if (isset($_GET['success'])) {
    $successMessage = '<div class="alert alert-success alert-dismissible fade show" role="alert">Предмет успешно удален<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'cannot_delete_has_grades') {
        $errorMessage = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Нельзя удалить предмет, по которому есть оценки<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        $errorMessage = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Ошибка при удалении<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-book"></i> Управление предметами</h1>
            <hr>
        </div>
    </div>
    
    <?php echo $successMessage . $errorMessage; ?>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Список предметов</h5>
            <a href="subject_add.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Добавить предмет
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Код</th>
                            <th>Название</th>
                            <th>Описание</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjects as $subject): ?>
                        <tr>
                            <td><?php echo $subject['id']; ?></td>
                            <td><code><?php echo htmlspecialchars($subject['code']); ?></code></td>
                            <td><?php echo htmlspecialchars($subject['name']); ?></td>
                            <td><?php echo htmlspecialchars($subject['description'] ?? ''); ?></td>
                            <td>
                                <a href="subject_edit.php?id=<?php echo $subject['id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="subject_delete.php" style="display:inline;" onsubmit="return confirm('Вы уверены, что хотите удалить этот предмет?');">
                                    <input type="hidden" name="id" value="<?php echo $subject['id']; ?>">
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
