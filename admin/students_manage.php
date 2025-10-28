<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();

// Получение списка студентов с информацией о группах
$stmt = $pdo->query("
    SELECT s.*, g.name as group_name, u.login 
    FROM students s 
    LEFT JOIN groups g ON s.group_id = g.id 
    LEFT JOIN users u ON s.user_id = u.id
    ORDER BY s.last_name, s.first_name
");
$students = $stmt->fetchAll();

$pageTitle = 'Управление студентами';
include __DIR__ . '/../includes/header.php';

// Обработка сообщений
$successMessage = '';
$errorMessage = '';
if (isset($_GET['success'])) {
    $successMessage = '<div class="alert alert-success alert-dismissible fade show" role="alert">Студент успешно удален<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}
if (isset($_GET['error'])) {
    $errorMessage = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Ошибка при удалении<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-person-badge"></i> Управление студентами</h1>
            <hr>
        </div>
    </div>
    
    <?php echo $successMessage . $errorMessage; ?>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Список студентов</h5>
            <a href="student_add.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Добавить студента
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ФИО</th>
                            <th>Номер зачетной книжки</th>
                            <th>Группа</th>
                            <th>Год поступления</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?php echo $student['id']; ?></td>
                            <td>
                                <?php 
                                $fio = htmlspecialchars($student['last_name'] . ' ' . $student['first_name']);
                                if ($student['middle_name']) {
                                    $fio .= ' ' . htmlspecialchars($student['middle_name']);
                                }
                                echo $fio;
                                ?>
                            </td>
                            <td><code><?php echo htmlspecialchars($student['student_number']); ?></code></td>
                            <td><?php echo htmlspecialchars($student['group_name']); ?></td>
                            <td><?php echo $student['enrollment_year']; ?></td>
                            <td>
                                <a href="student_edit.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-outline-primary btn-action">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="student_delete.php" style="display:inline;" onsubmit="return confirm('Вы уверены, что хотите удалить этого студента?');">
                                    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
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
