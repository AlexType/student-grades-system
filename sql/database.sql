-- ================================================================================
-- SQL СКРИПТ СОЗДАНИЯ БАЗЫ ДАННЫХ
-- ИНФОРМАЦИОННАЯ СИСТЕМА УЧЕТА УСПЕВАЕМОСТИ СТУДЕНТОВ
-- ================================================================================

-- Создание базы данных
CREATE DATABASE IF NOT EXISTS student_grades_db 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE student_grades_db;

-- ================================================================================
-- Таблица 1: users - Пользователи системы
-- ================================================================================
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

-- ================================================================================
-- Таблица 2: groups - Группы студентов
-- ================================================================================
CREATE TABLE IF NOT EXISTS groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(20) NOT NULL UNIQUE COMMENT 'Название группы (например, ИСП-21-1)',
    course INT NOT NULL COMMENT 'Курс (1-6)',
    faculty VARCHAR(100) NOT NULL COMMENT 'Факультет',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================================
-- Таблица 3: students - Студенты
-- ================================================================================
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50) DEFAULT NULL,
    group_id INT NOT NULL,
    student_number VARCHAR(20) NOT NULL UNIQUE COMMENT 'Номер зачетной книжки',
    enrollment_year YEAR NOT NULL COMMENT 'Год поступления',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (group_id) REFERENCES groups(id) ON DELETE RESTRICT,
    INDEX idx_group (group_id),
    INDEX idx_student_number (student_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================================
-- Таблица 4: subjects - Предметы
-- ================================================================================
CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL COMMENT 'Название предмета',
    code VARCHAR(20) NOT NULL UNIQUE COMMENT 'Код предмета',
    description TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================================
-- Таблица 5: semesters - Семестры
-- ================================================================================
CREATE TABLE IF NOT EXISTS semesters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL COMMENT 'Название семестра',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_current BOOLEAN DEFAULT FALSE COMMENT 'Текущий семестр',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_dates (start_date, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================================
-- Таблица 6: grades - Оценки
-- ================================================================================
CREATE TABLE IF NOT EXISTS grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    semester_id INT NOT NULL,
    grade DECIMAL(3,1) NOT NULL COMMENT 'Оценка (2.0, 3.0, 4.0, 5.0)',
    type ENUM('exam', 'test', 'coursework', 'practice') NOT NULL COMMENT 'Тип оценки',
    date DATE NOT NULL COMMENT 'Дата выставления',
    teacher_comment TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE RESTRICT,
    FOREIGN KEY (semester_id) REFERENCES semesters(id) ON DELETE RESTRICT,
    INDEX idx_student (student_id),
    INDEX idx_subject (subject_id),
    INDEX idx_semester (semester_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================================
-- Таблица 7: attendance - Посещаемость
-- ================================================================================
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    semester_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'ill', 'late') NOT NULL COMMENT 'Статус посещения',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE RESTRICT,
    FOREIGN KEY (semester_id) REFERENCES semesters(id) ON DELETE RESTRICT,
    INDEX idx_student (student_id),
    INDEX idx_subject (subject_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================================
-- ВСТАВКА ТЕСТОВЫХ ДАННЫХ
-- ================================================================================

-- Тестовые пользователи (пароль для всех: 123456)
INSERT INTO users (login, password, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@university.edu', 'admin'),
('teacher1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher1@university.edu', 'teacher'),
('student1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student1@university.edu', 'student'),
('student2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student2@university.edu', 'student');

-- Группы
INSERT INTO groups (name, course, faculty) VALUES
('ИСП-21-1', 3, 'Информационные системы и программирование'),
('ИСП-22-1', 2, 'Информационные системы и программирование'),
('ПОВТ-21-1', 3, 'Прикладная информатика');

-- Семестры
INSERT INTO semesters (name, start_date, end_date, is_current) VALUES
('Осенний 2024', '2024-09-01', '2024-12-31', TRUE),
('Весенний 2024', '2024-02-01', '2024-05-31', FALSE);

-- Предметы
INSERT INTO subjects (name, code, description) VALUES
('Базы данных', 'ИСП.01', 'Изучение теории и практики работы с базами данных'),
('Web-технологии', 'ИСП.02', 'Разработка веб-приложений'),
('Программирование', 'ИСП.03', 'Объектно-ориентированное программирование'),
('Математика', 'ОБЩ.01', 'Математический анализ');

-- Студенты
INSERT INTO students (user_id, first_name, last_name, middle_name, group_id, student_number, enrollment_year) VALUES
(3, 'Иван', 'Иванов', 'Иванович', 1, 'ИСП-21-123', 2021),
(4, 'Мария', 'Петрова', 'Сергеевна', 1, 'ИСП-21-124', 2021);

-- Оценки
INSERT INTO grades (student_id, subject_id, semester_id, grade, type, date, teacher_comment) VALUES
(1, 1, 1, 5.0, 'exam', '2024-12-15', 'Отличная работа'),
(1, 2, 1, 4.0, 'exam', '2024-12-20', 'Хорошее знание материала'),
(1, 3, 1, 5.0, 'test', '2024-11-10', 'Все верно'),
(2, 1, 1, 4.0, 'exam', '2024-12-15', 'Хорошо подготовлен'),
(2, 2, 1, 5.0, 'exam', '2024-12-20', 'Отличное выполнение');

-- Посещаемость (пример)
INSERT INTO attendance (student_id, subject_id, semester_id, date, status) VALUES
(1, 1, 1, '2024-09-05', 'present'),
(1, 1, 1, '2024-09-12', 'present'),
(1, 1, 1, '2024-09-19', 'late'),
(2, 1, 1, '2024-09-05', 'present'),
(2, 1, 1, '2024-09-12', 'absent');

-- ================================================================================
-- КОНЕЦ СКРИПТА
-- ================================================================================

-- Примечание: Пароли для тестовых пользователей - '123456'
-- В коде используйте password_hash() и password_verify()

