<?php
require_once __DIR__ . '/../includes/session.php';

if (!hasAccess(['admin'])) {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';

$pdo = getConnection();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Получение данных группы
$stmt = $pdo->prepare("SELECT * FROM groups WHERE id = ?");
$stmt->execute([$id]);
$group = $stmt->fetch();

if (!$group) {
    header('Location: groups_manage.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $course = intval($_POST['course'] ?? 0);
    $faculty = trim($_POST['faculty'] ?? '');
    
    if (empty($name) || $course <= 0 || empty($faculty)) {
        $message = '<div class="alert alert-danger">Заполните все поля</div>';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE groups SET name = ?, course = ?, faculty = ? WHERE id = ?");
            $stmt->execute([$name, $course, $faculty, $id]);
            $message = '<div class="alert alert-success">Группа обновлена успешно</div>';
            // Обновляем данные
            $group['name'] = $name;
            $group['course'] = $course;
            $group['faculty'] = $faculty;
        } catch (PDOException $e) {
            $message = '<div class="alert alert-danger">Ошибка: ' . $e->getMessage() . '</div>';
        }
    }
}

$pageTitle = 'Редактирование группы';
include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h2"><i class="bi bi-pencil"></i> Редактирование группы</h1>
            <hr>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Изменение данных</h5>
                </div>
                <div class="card-body">
                    <?php echo $message; ?>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="name" class="form-label">Название группы *</label>
                            <input type="text" class="form-control" id="name" name="name" required
                                   value="<?php echo htmlspecialchars($group['name']); ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="course" class="form-label">Курс *</label>
                            <input type="number" class="form-control" id="course" name="course" 
                                   min="1" max="6" required value="<?php echo $group['course']; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label for="faculty" class="form-label">Факультет *</label>
                            <input type="text" class="form-control" id="faculty" name="faculty" required
                                   value="<?php echo htmlspecialchars($group['faculty']); ?>">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                        <a href="groups_manage.php" class="btn btn-secondary">Отмена</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
