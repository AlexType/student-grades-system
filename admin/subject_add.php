<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $code = trim($_POST['code'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($name) || empty($code)) {
        $message = '<div class="alert alert-danger">Заполните обязательные поля</div>';
    } else {
        $pdo = getConnection();
        try {
            $stmt = $pdo->prepare("INSERT INTO subjects (name, code, description) VALUES (?, ?, ?)");
            $stmt->execute([$name, $code, $description]);
            $message = '<div class="alert alert-success">Предмет добавлен успешно</div>';
            $_POST = [];
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Ошибка: ' . $e->getMessage() . '</div>';
        }
    }
}

$pageTitle = 'Добавление предмета';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-plus-circle"></i> Добавление предмета</h1>
            <hr>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Новый предмет</h5>
                </div>
                <div class="card-body">
                    <?php echo $message; ?>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="name" class="form-label">Название предмета *</label>
                            <input type="text" class="form-control" id="name" name="name" required
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="code" class="form-label">Код предмета *</label>
                            <input type="text" class="form-control" id="code" name="code" required
                                   placeholder="WEB-PROG" value="<?php echo htmlspecialchars($_POST['code'] ?? ''); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Описание</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Добавить</button>
                        <a href="subjects_manage.php" class="btn btn-secondary">Отмена</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
