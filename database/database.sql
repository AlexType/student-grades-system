-- База данных для системы учета успеваемости студентов
-- Создание БД
CREATE DATABASE IF NOT EXISTS student_grades_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_grades_db;

-- Таблица пользователей
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('student', 'teacher', 'admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL DEFAULT NULL,
    INDEX idx_login (login),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица групп
CREATE TABLE IF NOT EXISTS groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(20) NOT NULL UNIQUE,
    course INT NOT NULL,
    faculty VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица студентов
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50) DEFAULT NULL,
    group_id INT NOT NULL,
    student_number VARCHAR(20) NOT NULL UNIQUE,
    enrollment_year YEAR NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_group (group_id),
    INDEX idx_student_number (student_number),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица предметов
CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица семестров
CREATE TABLE IF NOT EXISTS semesters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_current BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_dates (start_date, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица оценок
CREATE TABLE IF NOT EXISTS grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    semester_id INT NOT NULL,
    grade DECIMAL(3,1) NOT NULL CHECK (grade >= 2.0 AND grade <= 5.0),
    type ENUM('exam', 'test', 'coursework', 'practice') NOT NULL,
    date DATE NOT NULL,
    teacher_comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_student (student_id),
    INDEX idx_subject (subject_id),
    INDEX idx_semester (semester_id),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE RESTRICT,
    FOREIGN KEY (semester_id) REFERENCES semesters(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица посещаемости
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    semester_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'ill', 'late') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_student (student_id),
    INDEX idx_subject (subject_id),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE RESTRICT,
    FOREIGN KEY (semester_id) REFERENCES semesters(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Вставка тестовых данных
-- Добавление групп
INSERT INTO groups (name, course, faculty) VALUES
('ИСП-21-1', 2, 'Информационные системы и программирование'),
('ИСП-20-1', 3, 'Информационные системы и программирование'),
('ИСП-19-1', 4, 'Информационные системы и программирование');

-- Добавление предметов
INSERT INTO subjects (name, code, description) VALUES
('Веб-программирование', 'WEB-PROG', 'Разработка веб-приложений на PHP'),
('Базы данных', 'DATABASE', 'Проектирование и разработка баз данных'),
('Информатика', 'INFO', 'Основы информатики'),
('Математика', 'MATH', 'Высшая математика'),
('Физкультура', 'SPORT', 'Физическая культура');

-- Добавление семестров
INSERT INTO semesters (name, start_date, end_date, is_current) VALUES
('Осенний семестр 2023', '2023-09-01', '2023-12-31', FALSE),
('Весенний семестр 2024', '2024-02-01', '2024-05-31', TRUE);

-- Добавление администратора
INSERT INTO users (login, password, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@university.edu', 'admin');
-- Пароль: password

-- Добавление преподавателя
INSERT INTO users (login, password, email, role) VALUES
('teacher1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher1@university.edu', 'teacher');
-- Пароль: password

-- Добавление студентов
INSERT INTO users (login, password, email, role) VALUES
('student1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student1@university.edu', 'student'),
('student2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student2@university.edu', 'student'),
('student3', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student3@university.edu', 'student');

-- Добавление данных о студентах
INSERT INTO students (user_id, first_name, last_name, middle_name, group_id, student_number, enrollment_year) VALUES
(3, 'Иван', 'Петров', 'Сергеевич', 1, '2023001', 2021),
(4, 'Мария', 'Иванова', 'Александровна', 1, '2023002', 2021),
(5, 'Алексей', 'Смирнов', 'Дмитриевич', 1, '2023003', 2021);

-- Добавление оценок
INSERT INTO grades (student_id, subject_id, semester_id, grade, type, date, teacher_comment) VALUES
(1, 1, 1, 5.0, 'exam', '2023-12-20', 'Отличная работа'),
(1, 2, 1, 4.0, 'exam', '2023-12-22', 'Хорошо подготовлен'),
(1, 3, 1, 5.0, 'test', '2023-12-15', 'Отлично'),
(2, 1, 1, 4.0, 'exam', '2023-12-20', 'Хорошая подготовка'),
(2, 2, 1, 5.0, 'exam', '2023-12-22', 'Отлично'),
(3, 1, 1, 3.0, 'exam', '2023-12-20', 'Удовлетворительно');

-- Добавление посещаемости
INSERT INTO attendance (student_id, subject_id, semester_id, date, status) VALUES
(1, 1, 2, '2024-02-05', 'present'),
(1, 1, 2, '2024-02-12', 'present'),
(1, 2, 2, '2024-02-07', 'present'),
(2, 1, 2, '2024-02-05', 'late'),
(2, 1, 2, '2024-02-12', 'present'),
(3, 1, 2, '2024-02-05', 'absent');
