<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/admin_functions.php';

requireRole('admin');

$pdo = require_once __DIR__ . '/../config/database.php';
$pdo = getDBConnection();

$subjects = $pdo->query("SELECT * FROM subjects ORDER BY name")->fetchAll();

$pageTitle = 'Управление предметами';

// Определяем базовый путь
$basePath = '/student-grades-system';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h2><i class="bi bi-book"></i> Управление предметами</h2>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <a href="<?php echo $basePath; ?>/admin/subject_add.php" class="btn btn-primary mb-3">
            <i class="bi bi-plus-circle"></i> Добавить предмет
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-list"></i> Список предметов</h5>
            </div>
            <div class="card-body">
                <?php if (empty($subjects)): ?>
                    <div class="empty-state">
                        <i class="bi bi-book"></i>
                        <p>Нет предметов</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Код</th>
                                    <th>Описание</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($subjects as $subject): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($subject['name']); ?></td>
                                        <td><code><?php echo htmlspecialchars($subject['code']); ?></code></td>
                                        <td><?php echo htmlspecialchars($subject['description']); ?></td>
                                        <td>
                                            <a href="<?php echo $basePath; ?>/admin/subject_edit.php?id=<?php echo $subject['id']; ?>" 
                                               class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i> Редактировать
                                            </a>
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

