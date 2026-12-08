CREATE DATABASE IF NOT EXISTS library_borrowing_a4 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_borrowing_a4;
CREATE TABLE IF NOT EXISTS borrow_records (
 id INT AUTO_INCREMENT PRIMARY KEY,
 student_name VARCHAR(100) NOT NULL,
 student_id VARCHAR(30) NOT NULL,
 book_title VARCHAR(150) NOT NULL,
 borrow_date DATE NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO borrow_records (student_name, student_id, book_title, borrow_date) VALUES
('Alex Santos','2026-001','Introduction to Information Systems','2026-12-08'),
('Jamie Reyes','2026-002','Database Management Fundamentals','2026-12-08');
