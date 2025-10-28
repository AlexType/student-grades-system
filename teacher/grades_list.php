<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/teacher_functions.php';
require_once __DIR__ . '/../includes/general_functions.php';

requireRole('teacher');

$pdo = require_once __DIR__ . '/../config/database.php';
$pdo = getDBConnection();

$groups = getAllGroups();
$subjects = getAllSubjects();
$semesters = getAllSemesters();

// Получение истории оценок
$selectedGroup = isset($_GET['group_id']) ? (int)$_GET['group_id'] : null;
$selectedSubject = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : null;
$selectedSemester = isset($_GET['semester_id']) ? (int)$_GET['semester_id'] : null;

$grades = [];
if ($selectedGroup && $selectedSubject) {
    $grades = getGradeHistory($selectedSubject, $selectedGroup, $selectedSemester);
}

$pageTitle = 'Список оценок';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h2><i class="bi bi-list-ul"></i> Список оценок</h2>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="filters">
            <form method="GET" action="">
                <div class="row">
                    <div class="col-md-4">
                        <label for="group_id" class="form-label">Группа</label>
                        <select class="form-select" id="group_id" name="group_id" required>
                            <option value="">Выберите группу</option>
                            <?php foreach ($groups as $group): ?>
                                <option value="<?php echo $group['id']; ?>" 
                                        <?php echo $selectedGroup == $group['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($group['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="subject_id" class="form-label">Предмет</label>
                        <select class="form-select" id="subject_id" name="subject_id" required>
                            <option value="">Выберите предмет</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>" 
                                        <?php echo $selectedSubject == $subject['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($subject['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="semester_id" class="form-label">Семестр</label>
                        <select class="form-select" id="semester_id" name="semester_id">
                            <option value="">Все семестры</option>
                            <?php foreach ($semesters as $semester): ?>
                                <option value="<?php echo $semester['id']; ?>" 
                                        <?php echo $selectedSemester == $semester['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($semester['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel"></i> Поиск
                        </button>
                        <?php if ($selectedGroup || $selectedSubject): ?>
                            <a href="grades_list.php" class="btn btn-secondary">
                                <i class="bi bi-x"></i> Сбросить
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if (!empty($grades)): ?>
<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-table"></i> Результаты поиска</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Студент</th>
                                <th>Номер зачетной книжки</th>
                                <th>Оценка</th>
                                <th>Тип</th>
                                <th>Дата</th>
                                <th>Комментарий</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($grades as $grade): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($grade['last_name'] . ' ' . $grade['first_name'] . ' ' . ($grade['middle_name'] ?? '')); ?></td>
                                    <td><code><?php echo htmlspecialchars($grade['student_number']); ?></code></td>
                                    <td>
                                        <?php 
                                        $gradeValue = $grade['grade'];
                                        $class = '';
                                        if ($gradeValue >= 4.5) $class = 'grade-excellent';
                                        elseif ($gradeValue >= 3.5) $class = 'grade-good';
                                        elseif ($gradeValue >= 3.0) $class = 'grade-satisfactory';
                                        else $class = 'grade-<｜place▁holder▁no▁149｜>';
                                        ?>
                                        <span class="<?php echo $class; ?>"><?php echo $gradeValue; ?></span>
                                    </td>
                                    <td>
                                        <?php 
                                        $types = [
                                            'exam' => '<span class="badge bg-danger">Экзамен</span>',
                                            'test' => '<span class="badge bg-info">Зачет</span>',
                                            'coursework' => '<span class="badge bg-warning text-dark">Курсовая</span>',
                                            'practice' => '<span class="badge bg-secondary">Практика</span>'
                                        ];
                                        echo $types[$grade['type']] ?? $grade['type'];
                                        ?>
                                    </td>
                                    <td><?php echo formatDate($grade['date']); ?></td>
                                    <td><?php echo htmlspecialchars($grade['teacher_comment'] ?? ''); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php elseif ($selectedGroup && $selectedSubject): ?>
    <div class="alert alert-info mt-3" role="alert">
        <i class="bi bi-info-circle"></i> Оценок по заданным критериям не найдено.
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

