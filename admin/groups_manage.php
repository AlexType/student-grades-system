<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/admin_functions.php';

requireRole('admin');

$groups = getAllGroupsForAdmin();

$pageTitle = 'Управление группами';

// Определяем базовый путь
$basePath = '/student-grades-system';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h2><i class="bi bi-people"></i> Управление группами</h2>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <a href="<?php echo $basePath; ?>/admin/group_add.php" class="btn btn-primary mb-3">
            <i class="bi bi-plus-circle"></i> Добавить группу
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-list"></i> Список групп</h5>
            </div>
            <div class="card-body">
                <?php if (empty($groups)): ?>
                    <div class="empty-state">
                        <i class="bi bi-people"></i>
                        <p>Нет групп</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Название</th>
                                    <th>Курс</th>
                                    <th>Факультет</th>
                                    <th>Студентов</th>
                                    <th>Создана</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($groups as $group): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($group['name']); ?></strong></td>
                                        <td><?php echo $group['course']; ?></td>
                                        <td><?php echo htmlspecialchars($group['faculty']); ?></td>
                                        <td><span class="badge bg-primary"><?php echo $group['student_count']; ?></span></td>
                                        <td><?php echo date('d.m.Y', strtotime($group['created_at'])); ?></td>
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

