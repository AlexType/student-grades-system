// Основные JavaScript функции для системы

// Подтверждение удаления
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Вы уверены, что хотите удалить эту запись?')) {
                e.preventDefault();
            }
        });
    });
    
    // Автоскрытие уведомлений через 5 секунд
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        if (alert.classList.contains('alert-info') || alert.classList.contains('alert-success')) {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }, 5000);
        }
    });
    
    // Валидация форм
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
});

// Валидация оценки (от 2 до 5)
function validateGrade(input) {
    const value = parseFloat(input.value);
    if (value < 2 || value > 5) {
        input.setCustomValidity('Оценка должна быть от 2 до 5');
    } else {
        input.setCustomValidity('');
    }
}

// AJAX загрузка данных
function loadStudents() {
    const groupId = document.getElementById('group_id')?.value;
    if (!groupId) return;
    
    // Здесь можно добавить AJAX запрос для динамической загрузки студентов
    console.log('Loading students for group:', groupId);
}
