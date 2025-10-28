<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();

// Получение списка групп с количеством студентов
$stmt = $pdo->query("
    SELECT g.*, COUNT(s.id) as students_count 
    FROM groups g 
    LEFT JOIN students s ON g.id = s.group_id 
    GROUP BY g.id 
    ORDER BY g.name
");
$groups = $stmt->fetchAll();

$pageTitle = 'Управление группами';
include __DIR__ . '/../includes/header.php';

// Обработка сообщений
$successMessage = '';
$errorMessage = '';
if (isset($_GET['success'])) {
    $successMessage = '<div class="alert alert-success alert-dismissible fade show" role="alert">Группа успешно удалена<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'cannot_delete_students') {
        $errorMessage = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Нельзя удалить группу, в которой есть студенты<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        $errorMessage = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Ошибка при удалении<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-people-fill"></i> Управление группами</h1>
            <hr>
        </div>
    </div>
    
    <?php echo $successMessage . $errorMessage; ?>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Список групп</h5>
            <a href="group_add.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Добавить группу
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Курс</th>
                            <th>Факультет</th>
                            <th>Студентов</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($groups as $group): ?>
                        <tr>
                            <td><?php echo $group['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($group['name']); ?></strong></td>
                            <td><?php echo $group['course']; ?></td>
                            <td><?php echo htmlspecialchars($group['faculty']); ?></td>
                            <td>
                                <span class="badge bg-primary"><?php echo $group['students_count']; ?></span>
                            </td>
                            <td>
                                <a href="group_edit.php?id=<?php echo $group['id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="group_delete.php" style="display:inline;" onsubmit="return confirm('Вы уверены, что хотите удалить эту группу?');">
                                    <input type="hidden" name="id" value="<?php echo $group['id']; ?>">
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
