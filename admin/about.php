<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/admin_functions.php';

requireRole('admin');

$pageTitle = 'О системе';

// Определяем базовый путь
$basePath = '/student-grades-system';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3><i class="bi bi-info-circle"></i> О системе</h3>
            </div>
            <div class="card-body">
                <h4 class="mb-4">Информационная система учета успеваемости студентов</h4>
                
                <div class="mb-4">
                    <h5><i class="bi bi-gear"></i> Версия системы</h5>
                    <p>Версия: 1.0.0</p>
                    <p>Дата разработки: 2024</p>
                </div>

                <div class="mb-4">
                    <h5><i class="bi bi-pc-display"></i> Технологии</h5>
                    <ul class="list-group mb-3">
                        <li class="list-group-item"><strong>Backend:</strong> PHP 8.0+</li>
                        <li class="list-group-item"><strong>Frontend:</strong> HTML5, CSS3, JavaScript, Bootstrap 5</li>
                        <li class="list-group-item"><strong>База данных:</strong> MySQL 5.7+</li>
                        <li class="list-group-item"><strong>Веб-сервер:</strong> Apache</li>
                    </ul>
                </div>

                <div class="mb-4">
                    <h5><i class="bi bi-diagram-3"></i> Структура системы</h5>
                    <ul class="list-group mb-3">
                        <li class="list-group-item"><strong>Администратор:</strong> Полное управление системой</li>
                        <li class="list-group-item"><strong>Преподаватель:</strong> Ввод оценок и просмотр студентов</li>
                        <li class="list-group-item"><strong>Студент:</strong> Просмотр своих оценок</li>
                    </ul>
                </div>

                <div class="mb-4">
                    <h5><i class="bi bi-shield-check"></i> Безопасность</h5>
                    <ul class="list-group">
                        <li class="list-group-item">Хэширование паролей (bcrypt)</li>
                        <li class="list-group-item">Подготовленные SQL запросы</li>
                        <li class="list-group-item">Защита от XSS</li>
                        <li class="list-group-item">Проверка авторизации</li>
                    </ul>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-lightbulb"></i> 
                    <strong>Примечание:</strong> Разработано в рамках курсового проекта по дисциплине 
                    "Технология кроссплатформенного программирования"
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

