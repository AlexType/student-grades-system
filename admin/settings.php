<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/admin_functions.php';
require_once __DIR__ . '/../includes/general_functions.php';

requireRole('admin');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $setting_name = sanitizeInput($_POST['setting_name'] ?? '');
    $setting_value = sanitizeInput($_POST['setting_value'] ?? '');
    
    if (!empty($setting_name)) {
        // Здесь можно добавить логику сохранения настроек
        setFlashMessage('success', 'Настройка сохранена');
        redirect('settings.php');
    }
}

$pageTitle = 'Настройки системы';

// Определяем базовый путь
$basePath = '/student-grades-system';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3><i class="bi bi-gear"></i> Настройки системы</h3>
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

                <div class="row">
                    <div class="col-md-6">
                        <h5 class="border-bottom pb-2 mb-3">База данных</h5>
                        <div class="mb-3">
                            <label class="form-label">Хост:</label>
                            <p class="text-muted"><?php echo DB_HOST; ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">База данных:</label>
                            <p class="text-muted"><?php echo DB_NAME; ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Пользователь:</label>
                            <p class="text-muted"><?php echo DB_USER; ?></p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h5 class="border-bottom pb-2 mb-3">Системная информация</h5>
                        <div class="mb-3">
                            <label class="form-label">PHP версия:</label>
                            <p class="text-muted"><?php echo PHP_VERSION; ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Версия MySQL:</label>
                            <?php
                            try {
                                $pdo = getDBConnection();
                                $version = $pdo->query('SELECT VERSION()')->fetchColumn();
                                echo '<p class="text-muted">' . $version . '</p>';
                            } catch (Exception $e) {
                                echo '<p class="text-muted">Не доступно</p>';
                            }
                            ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Часовой пояс:</label>
                            <p class="text-muted"><?php echo date_default_timezone_get(); ?></p>
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning mt-4">
                    <i class="bi bi-exclamation-triangle"></i> 
                    Для изменения настроек базы данных отредактируйте файл 
                    <code>config/database.php</code>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

