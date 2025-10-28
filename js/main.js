/**
 * Основной JavaScript файл
 * ИС Учета Успеваемости Студентов
 */

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    initTooltips();
    initConfirmDialogs();
    autoHideAlerts();
});

/**
 * Инициализация tooltips Bootstrap
 */
function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

/**
 * Инициализация подтверждающих диалогов
 */
function initConfirmDialogs() {
    const confirmButtons = document.querySelectorAll('[data-confirm]');
    confirmButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm(this.dataset.confirm)) {
                e.preventDefault();
                return false;
            }
        });
    });
}

/**
 * Автоматическое скрытие alert сообщений
 */
function autoHideAlerts() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
}

/**
 * AJAX загрузка студентов группы
 * @param {string} groupId - ID группы
 * @param {string} selectId - ID select элемента
 */
function loadStudentsByGroup(groupId, selectId) {
    if (!groupId) {
        document.getElementById(selectId).innerHTML = '<option>Сначала выберите группу</option>';
        return;
    }
    
    fetch(`api/get_students.php?group_id=${groupId}`)
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById(selectId);
            select.innerHTML = '<option value="">Выберите студента</option>';
            
            data.forEach(student => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = `${student.last_name} ${student.first_name} ${student.middle_name || ''}`;
                select.appendChild(option);
            });
        })
        .catch(error => {
            console.error('Ошибка загрузки студентов:', error);
        });
}

/**
 * AJAX загрузка предметов
 */
function loadSubjects() {
    fetch('api/get_subjects.php')
        .then(response => response.json())
        .then(data => {
            console.log('Предметы загружены:', data);
        })
        .catch(error => {
            console.error('Ошибка загрузки предметов:', error);
        });
}

/**
 * Валидация формы
 * @param {HTMLFormElement} form - форма
 * @returns {boolean}
 */
function validateForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('is-invalid');
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

/**
 * Показать loading состояние
 */
function showLoading() {
    const loadingHTML = `
        <div class="loading-overlay">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Загрузка...</span>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', loadingHTML);
}

/**
 * Скрыть loading состояние
 */
function hideLoading() {
    const overlay = document.querySelector('.loading-overlay');
    if (overlay) {
        overlay.remove();
    }
}

/**
 * Форматирование числа (округление до 2 знаков)
 */
function formatNumber(num) {
    return parseFloat(num).toFixed(2);
}

/**
 * Отобразить toast уведомление
 */
function showToast(message, type = 'info') {
    const toastContainer = document.getElementById('toast-container') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} alert-dismissible fade show`;
    toast.role = 'alert';
    toast.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    toastContainer.appendChild(toast);
    
    setTimeout(() => {
        const bsAlert = new bootstrap.Alert(toast);
        bsAlert.close();
    }, 3000);
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

