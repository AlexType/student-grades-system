<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/admin_functions.php';
require_once __DIR__ . '/../includes/general_functions.php';

requireRole('admin');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $course = (int)($_POST['course'] ?? 0);
    $faculty = sanitizeInput($_POST['faculty'] ?? '');
    
    if (empty($name) || empty($faculty) || $course < 1 || $course > 6) {
        $error = 'Необходимо заполнить все поля. Курс должен быть от 1 до 6';
    } else {
        $result = addGroup($name, $course, $faculty);
        
        if ($result['success']) {
            setFlashMessage('success', 'Группа добавлена успешно');
            redirect('groups_manage.php');
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = 'Добавление группы';

// Определяем базовый путь
$basePath = '/student-grades-system';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3><i class="bi bi-plus-circle"></i> Добавление группы</h3>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="name" class="form-label">Название группы *</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               placeholder="Например: ИСП-21-1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="course" class="form-label">Курс *</label>
                        <select class="form-control" id="course" name="course" required>
                            <option value="">Выберите курс</option>
                            <option value="1">1 курс</option>
                            <option value="2">2 курс</option>
                            <option value="3">3 курс</option>
                            <option value="4">4 курс</option>
                            <option value="5">5 курс</option>
                            <option value="6">6 курс</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="faculty" class="form-label">Факультет *</label>
                        <input type="text" class="form-control" id="faculty" name="faculty" 
                               placeholder="Например: Информационные системы и программирование" required>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="groups_manage.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Отмена
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Добавить группу
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

