<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/admin_functions.php';
require_once __DIR__ . '/../includes/general_functions.php';

requireRole('admin');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $code = sanitizeInput($_POST['code'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    
    if (empty($name) || empty($code)) {
        $error = 'Необходимо заполнить название и код предмета';
    } else {
        $result = addSubject($name, $code, $description);
        
        if ($result['success']) {
            setFlashMessage('success', 'Предмет добавлен успешно');
            redirect('subjects_manage.php');
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = 'Добавление предмета';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3><i class="bi bi-plus-circle"></i> Добавление предмета</h3>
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
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="name" class="form-label">Название предмета *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               placeholder="Например: Базы данных" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="code" class="form-label">Код предмета *</label>
                        <input type="text" class="form-control" id="code" name="code" 
                               placeholder="Например: ИСП.01" required>
                        <small class="form-text text-muted">Уникальный код предмета</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Описание</label>
                        <textarea class="form-control" id="description" name="description" 
                                  rows="4" placeholder="Описание предмета..."></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="subjects_manage.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Отмена
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Добавить предмет
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

