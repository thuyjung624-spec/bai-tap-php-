-- Database: taskforge_db
CREATE DATABASE IF NOT EXISTS taskforge_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE taskforge_db;

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: tasks
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    due_date DATE,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data
INSERT INTO users (username, password, email) VALUES
('dao_van_f', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'daovanf@gmail.com'),
('bui_thi_g', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buithig@gmail.com'),
('duong_quan_ly', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'duongquanly@gmail.com');

-- Note: Password for all sample users is 'password'

INSERT INTO tasks (user_id, title, description, due_date, status) VALUES
(1, 'Xây dựng REST API', 'Tạo các endpoint quản lý người dùng', '2024-12-29', 'in_progress'),
(1, 'Viết Unit Test', 'Kiểm thử tất cả các chức năng ứng dụng', '2024-12-23', 'pending'),
(1, 'Triển khai lên môi trường sản xuất', 'Thiết lập server sản xuất', '2024-12-31', 'pending'),
(2, 'Thiết kế logo công ty', 'Tạo các biến thể logo cho công ty', '2024-12-17', 'completed'),
(2, 'Cập nhật hướng dẫn thương hiệu', 'Xem xét lại bộ quy tắc phong cách thương hiệu', '2024-12-26', 'in_progress'),
(3, 'Cuộc họp nhóm', 'Cuộc họp đồng bộ hàng tuần của nhóm', '2024-12-20', 'pending');

