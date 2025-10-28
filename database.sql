-- Database schema for Qunsulea dynamic website
-- Create database
CREATE DATABASE IF NOT EXISTS qunsulea_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE qunsulea_db;

-- Admin users table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Main news content table
CREATE TABLE IF NOT EXISTS main_news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(500) NOT NULL,
    news_date DATE NOT NULL,
    image_path VARCHAR(255),
    content TEXT NOT NULL,
    video_path VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO admin_users (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@qunsulea.com')
ON DUPLICATE KEY UPDATE username=username;

-- Insert sample main news data
INSERT INTO main_news (title, news_date, image_path, content, video_path) VALUES 
(
    'العنوان الرئيسي للخبر العام',
    CURDATE(),
    'images/FirstSudanese.jpeg',
    'نص الخبر العام - يمكن تحديث هذا المحتوى من لوحة التحكم الإدارية. هذا نص تجريبي يظهر كيفية عرض المحتوى الديناميكي.',
    'video/VisitFirstSudanesCertifcateAudio1%202025-10-25%20at%203.50.57%20PM.ogg'
)
ON DUPLICATE KEY UPDATE title=title;
