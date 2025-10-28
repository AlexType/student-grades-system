<?php
require_once __DIR__ . '/../includes/auth_functions.php';
require_once __DIR__ . '/../includes/student_functions.php';
require_once __DIR__ . '/../includes/general_functions.php';

requireRole('student');

$pdo = require_once __DIR__ . '/../config/database.php';
$pdo = getDBConnection();

$user = getCurrentUser();
$student = getStudentInfo($user['id']);

// Получить список семестров
$stmt = $pdo->query("SELECT * FROM semesters ORDER BY start_date DESC");
$semesters = $stmt->fetchAll();

// Выбранный семестр
$selectedSemester = isset($_GET['semester_id']) ? (int)$_GET['semester_id'] : null;

// Получить оценки
$grades = getStudentGrades($student['id'], $selectedSemester);
$average = calculateAverageGrade($student['id'], $selectedSemester);

$pageTitle = 'Мои оценки';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h2><i class="bi bi-journal-bookmark"></i> Мои оценки</h2>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-12">
        <div class="filters">
            <form method="GET" action="">
                <div class="row">
                    <div class="col-md-4">
                        <label for="semester_id" class="form-label">Семестр</label>
                        <select class="form-select" id="semester_id" name="semester_id">
                            <option value="">Все семестры</option>
                            <?php foreach ($semesters as $sem): ?>
                                <option value="<?php echo $sem['id']; ?>" 
                                        <?php echo $selectedSemester == $sem['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($sem['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel"></i> Фильтровать
                        </button>
                        <?php if ($selectedSemester): ?>
                            <a href="my_grades.php" class="btn btn-secondary ms-2">
                                <i class="bi bi-x"></i> Сбросить
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4 text-end">
                        <h5>Средний балл: <span class="text-primary"><?php echo $average; ?></span></h5>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <?php 
                    $semName = $selectedSemester 
                        ? ' - ' . htmlspecialchars($semesters[array_search($selectedSemester, array_column($semesters, 'id'))]['name'])
                        : ' - Все семестры';
                    ?>
                    <i class="bi bi-table"></i> Оценки<?php echo $semName; ?>
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($grades)): ?>
                    <div class="empty-state">
                        <i class="bi bi-journal"></i>
                        <p>Нет оценок для отображения</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Предмет</th>
                                    <th>Код</th>
                                    <th>Оценка</th>
                                    <th>Тип</th>
                                    <th>Дата</th>
                                    <th>Семестр</th>
                                    <th>Комментарий</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($grades as $grade): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($grade['subject_name']); ?></td>
                                        <td><code><?php echo htmlspecialchars($grade['subject_code']); ?></code></td>
                                        <td>
                                            <?php 
                                            $gradeValue = $grade['grade'];
                                            $class = '';
                                            if ($gradeValue >= 4.5) $class = 'grade-excellent';
                                            elseif ($gradeValue >= 3.5) $class = 'grade-good';
                                            elseif ($gradeValue >= 3.0) $class = 'grade-satisfactory';
                                            else $class = 'grade-unsatisfactory';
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
                                        <td><?php echo htmlspecialchars($grade['semester_name']); ?></td>
                                        <td><?php echo htmlspecialchars($grade['teacher_comment'] ?? ''); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

