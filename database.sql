CREATE DATABASE IF NOT EXISTS student_management
CHARACTER SET utf8mb4;

USE student_management;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    major VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (name, email, major) VALUES
('Raghad', 'raghad@gmail.com', 'Information Technology'),
('Tala', 'tala@gmail.com', 'Computer Science'),
('Sara', 'sara@gmail.com', 'Software Engineering'),
('Ahmad', 'ahmad@hotmail.com', 'Information Technology'),
('Omar', 'omar@hotmail.com', 'Computer Science'),
('Lina', 'lina@gmail.com', 'Software Engineering'),
('Noor', 'noor@gmail.com', 'Information Technology'),
('Alla', 'alla@gmail.com', 'Computer Science'),
('Ali', 'ali@gmail.com', 'Software Engineering'),
('Anas', 'anas@gmail.com', 'Information Technology'),
('Enas', 'enas@hotmail.com', 'Computer Science'),
('Reem', 'reem@gmail.com', 'Software Engineering');