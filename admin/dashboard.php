<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/admin_functions.php';

requireRole('admin');

$stats = getGeneralStats();

// Получаем дополнительную статистику
require_once __DIR__ . '/../config/database.php';
$pdo = getDBConnection();

// Последние зарегистрированные пользователи
$recentUsers = $pdo->query("SELECT login, role, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Статистика по ролям
$roleStats = $pdo->query("SELECT role, COUNT(*) as count FROM users GROUP BY role")->fetchAll();

$pageTitle = 'Панель администратора';
require_once __DIR__ . '/../includes/header.php';
?>

<!-- Заголовок дашборда -->
<div class="admin-dashboard fade-in">
    <h2><i class="bi bi-shield-check"></i> Панель администратора</h2>
    <p class="mb-0">Добро пожаловать! Управляйте системой учета успеваемости студентов</p>
</div>

<!-- Статистические карточки -->
<div class="stats-grid fade-in">
    <div class="stat-card users-card">
        <i class="bi bi-people stat-icon" style="color: #667eea;"></i>
        <div class="stat-number"><?php echo $stats['total_users'] ?? 0; ?></div>
        <div class="stat-label">Пользователей</div>
    </div>
    
    <div class="stat-card students-card">
        <i class="bi bi-mortarboard stat-icon" style="color: #f5576c;"></i>
        <div class="stat-number"><?php echo $stats['total_students'] ?? 0; ?></div>
        <div class="stat-label">Студентов</div>
    </div>
    
    <div class="stat-card groups-card">
        <i class="bi bi-people-fill stat-icon" style="color: #4facfe;"></i>
        <div class="stat-number"><?php echo $stats['total_groups'] ?? 0; ?></div>
        <div class="stat-label">Групп</div>
    </div>
    
    <div class="stat-card subjects-card">
        <i class="bi bi-book stat-icon" style="color: #43e97b;"></i>
        <div class="stat-number"><?php echo $stats['total_subjects'] ?? 0; ?></div>
        <div class="stat-label">Предметов</div>
    </div>
    
    <div class="stat-card grades-card">
        <i class="bi bi-journal-check stat-icon" style="color: #fa709a;"></i>
        <div class="stat-number"><?php echo $stats['total_grades'] ?? 0; ?></div>
        <div class="stat-label">Оценок в системе</div>
    </div>
    
    <div class="stat-card average-card">
        <i class="bi bi-graph-up-arrow stat-icon" style="color: #30cfd0;"></i>
        <div class="stat-number"><?php echo number_format($stats['average_grade'] ?? 0, 2); ?></div>
        <div class="stat-label">Средний балл</div>
    </div>
</div>

<!-- Основной контент -->
<div class="content-grid fade-in">
    <!-- Быстрые действия -->
    <div class="quick-access-card">
        <h5><i class="bi bi-grid-3x3-gap"></i> Быстрый доступ</h5>
        <div class="quick-access-grid">
            <a href="subjects_manage.php" class="quick-action-btn subjects">
                <i class="bi bi-book"></i>
                <span>Предметы</span>
            </a>
            <a href="groups_manage.php" class="quick-action-btn groups">
                <i class="bi bi-people-fill"></i>
                <span>Группы</span>
            </a>
            <a href="users_manage.php" class="quick-action-btn users">
                <i class="bi bi-people"></i>
                <span>Пользователи</span>
            </a>
            <a href="../reports/general_stats.php" class="quick-action-btn reports">
                <i class="bi bi-graph-up"></i>
                <span>Отчеты</span>
            </a>
        </div>
    </div>
    
    <!-- Последняя активность -->
    <div class="recent-activity">
        <h5><i class="bi bi-clock-history"></i> Последние регистрации</h5>
        <?php if (!empty($recentUsers)): ?>
            <?php foreach ($recentUsers as $user): ?>
                <div class="activity-item">
                    <div class="activity-icon <?php echo $user['role']; ?>">
                        <i class="bi bi-person-circle"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">
                            <?php echo htmlspecialchars($user['login']); ?>
                            <span class="role-badge <?php echo $user['role']; ?>">
                                <?php 
                                $roles = ['admin' => 'Админ', 'teacher' => 'Преподаватель', 'student' => 'Студент'];
                                echo $roles[$user['role']] ?? $user['role'];
                                ?>
                            </span>
                        </div>
                        <div class="activity-time"><?php echo date('d.m.Y H:i', strtotime($user['created_at'])); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-muted">Нет данных</p>
        <?php endif; ?>
    </div>
</div>

<!-- Статистика по ролям -->
<div class="card fade-in" style="border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
    <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0 !important;">
        <h5 class="mb-0"><i class="bi bi-pie-chart"></i> Распределение по ролям</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <?php 
            $roleLabels = ['admin' => 'Администраторы', 'teacher' => 'Преподаватели', 'student' => 'Студенты'];
            $roleIcons = ['admin' => 'shield-check', 'teacher' => 'person-badge', 'student' => 'mortarboard'];
            $roleColors = ['admin' => '#ffc107', 'teacher' => '#17a2b8', 'student' => '#28a745'];
            foreach ($roleStats as $role): 
                $percentage = $stats['total_users'] > 0 ? round(($role['count'] / $stats['total_users']) * 100, 1) : 0;
            ?>
            <div class="col-md-4 mb-3">
                <div class="d-flex align-items-center p-3" style="background: #f8f9fa; border-radius: 10px;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: <?php echo $roleColors[$role['role']]; ?>; display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                        <i class="bi bi-<?php echo $roleIcons[$role['role']]; ?>" style="color: white; font-size: 1.5rem;"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600; color: #333;"><?php echo $roleLabels[$role['role']]; ?></div>
                        <div style="font-size: 1.5rem; font-weight: 700; color: <?php echo $roleColors[$role['role']]; ?>;">
                            <?php echo $role['count']; ?> (<?php echo $percentage; ?>%)
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

