
-- Script de criação do banco para TILearning (Laragon / MySQL)
CREATE DATABASE IF NOT EXISTS tilearning CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tilearning;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','instructor','admin') NOT NULL DEFAULT 'student',
    created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(100) NOT NULL DEFAULT 'Programação',
    level ENUM('iniciante','intermediario','avancado') NOT NULL DEFAULT 'iniciante',
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_by INT NOT NULL,
    created_at DATETIME NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (created_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at DATETIME NOT NULL,
    status ENUM('ativo','concluido') NOT NULL DEFAULT 'ativo',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (course_id) REFERENCES courses(id),
    UNIQUE KEY uniq_enrollment (user_id, course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    video_url VARCHAR(255) NULL,
    content TEXT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    FOREIGN KEY (course_id) REFERENCES courses(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_id INT NOT NULL,
    lesson_id INT NOT NULL,
    completed TINYINT(1) NOT NULL DEFAULT 0,
    completed_at DATETIME NULL,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id),
    FOREIGN KEY (lesson_id) REFERENCES lessons(id),
    UNIQUE KEY uniq_progress (enrollment_id, lesson_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_id INT NOT NULL,
    certificate_code VARCHAR(64) NOT NULL UNIQUE,
    issued_at DATETIME NOT NULL,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Usuário administrador padrão (senha: admin123)
INSERT INTO users (name, email, password, role, created_at)
VALUES ('Administrador TILearning', 'admin@tilearning.local',
        '$2y$10$1c2C8t5oY1dpZl2O9dLIhOOkQfL2S2sKXcQhJH2uZ4pdGJqh7/d8C',
        'admin', NOW());

-- Curso exemplo
INSERT INTO courses (title, description, category, level, price, created_by, created_at, is_active)
VALUES ('Fundamentos de PHP para Web',
        'Curso introdutório de PHP para desenvolvimento web sem frameworks. Ideal para estudantes de TI.',
        'Programação', 'iniciante', 49.90, 1, NOW(), 1);

INSERT INTO lessons (course_id, title, video_url, content, sort_order)
VALUES
(1, 'Introdução ao PHP', 'https://www.youtube.com/embed/OK_JCtrrv-c', 'Visão geral da linguagem PHP e ambiente de desenvolvimento.', 1),
(1, 'Variáveis e Tipos', 'https://www.youtube.com/embed/2eebptXfEvw', 'Trabalhando com variáveis, tipos de dados e operadores.', 2),
(1, 'Formulários e Superglobais', 'https://www.youtube.com/embed/qj9sMPuUSX8', 'Uso de $_GET, $_POST e validação básica.', 3);
