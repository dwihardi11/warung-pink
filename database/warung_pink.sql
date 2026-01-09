-- =====================================================
-- WARUNG PINK PRASMANAN - Database Setup
-- Run this script in phpMyAdmin or MySQL CLI
-- =====================================================

-- Create database
CREATE DATABASE IF NOT EXISTS warung_pink CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE warung_pink;

-- =====================================================
-- TABLE: users (Admin users)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default admin (password: admin123)
INSERT INTO users (username, password, name, email) VALUES 
('admin', '$2y$10$r3EDy6nOIswXhE2uBZr2TustB819Z3kf77CtA6Al4EoqedzQN0GsG', 'Administrator', 'admin@warungpink.id');

-- =====================================================
-- TABLE: settings (Website settings)
-- =====================================================
CREATE TABLE IF NOT EXISTS settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(50) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default settings
INSERT INTO settings (setting_key, setting_value) VALUES 
('site_name', 'Warung Pink Prasmanan'),
('tagline', 'Catering Prasmanan Terbaik untuk Momen Spesial Anda'),
('phone', '+62 812-3456-7890'),
('whatsapp', '6281234567890'),
('email', 'info@warungpink.id'),
('address', 'Jl. Mawar Pink No. 123, Kebayoran Baru, Jakarta Selatan 12345'),
('instagram', 'https://instagram.com/warungpink'),
('facebook', 'https://facebook.com/warungpink'),
('tiktok', 'https://tiktok.com/@warungpink'),
('youtube', 'https://youtube.com/@warungpink'),
('operating_hours', 'Senin - Sabtu: 08.00 - 20.00 WIB'),
('about_title', 'Berpengalaman Melayani Ribuan Pelanggan Sejak 2015'),
('about_description', 'Warung Pink Prasmanan adalah usaha catering prasmanan yang berdiri sejak tahun 2015 dengan komitmen menyajikan hidangan berkualitas tinggi untuk berbagai acara spesial Anda.'),
('vision', 'Menjadi penyedia jasa catering prasmanan terkemuka di Indonesia yang dikenal dengan kualitas rasa, pelayanan prima, dan sentuhan kehangatan dalam setiap hidangan.'),
('min_order', '50');

-- =====================================================
-- TABLE: services (Paket prasmanan)
-- =====================================================
CREATE TABLE IF NOT EXISTS services (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    badge VARCHAR(50),
    badge_color VARCHAR(100) DEFAULT 'linear-gradient(135deg, #FF6B9D, #C44569)',
    image VARCHAR(255),
    price INT NOT NULL,
    features TEXT,
    is_popular BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default services
INSERT INTO services (name, description, badge, badge_color, image, price, features, is_popular, sort_order) VALUES 
(
    'Paket Silver',
    'Paket ekonomis dengan pilihan menu lezat, cocok untuk acara sederhana dan gathering kecil.',
    'Hemat',
    'linear-gradient(135deg, #FF6B9D, #C44569)',
    'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400&h=250&fit=crop',
    35000,
    '["5 Pilihan Menu Utama", "3 Jenis Sayuran", "Nasi Putih & Kerupuk", "Es Teh Manis", "Buah Potong"]',
    FALSE,
    1
),
(
    'Paket Gold',
    'Paket favorit dengan variasi menu lengkap, sempurna untuk acara kantor dan keluarga.',
    'Terpopuler',
    'linear-gradient(135deg, #FFD700, #FFA500)',
    'https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=400&h=250&fit=crop',
    55000,
    '["8 Pilihan Menu Utama", "4 Jenis Sayuran", "Nasi Putih/Goreng & Kerupuk", "2 Pilihan Minuman", "Dessert & Buah", "Free Dekorasi Meja"]',
    TRUE,
    2
),
(
    'Paket Platinum',
    'Paket premium dengan menu mewah dan layanan eksklusif, ideal untuk pernikahan & event besar.',
    'Premium',
    'linear-gradient(135deg, #E5E4E2, #A8A8A8)',
    'https://images.unsplash.com/photo-1544025162-d76694265947?w=400&h=250&fit=crop',
    85000,
    '["12+ Pilihan Menu Premium", "6 Jenis Sayuran", "Live Cooking Station", "Unlimited Minuman", "Dessert Table", "Full Service & Dekorasi"]',
    FALSE,
    3
);

-- =====================================================
-- TABLE: gallery (Menu gallery)
-- =====================================================
CREATE TABLE IF NOT EXISTS gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description VARCHAR(255),
    image VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default gallery items
INSERT INTO gallery (title, category, description, image, sort_order) VALUES 
('Ayam Goreng Kremes', 'lauk', 'Lauk Pauk Favorit', 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=400&h=300&fit=crop', 1),
('Rendang Daging Sapi', 'lauk', 'Hidangan Istimewa', 'https://images.unsplash.com/photo-1432139555190-58524dae6a55?w=400&h=300&fit=crop', 2),
('Ikan Bakar Bumbu Padang', 'lauk', 'Seafood Spesial', 'https://images.unsplash.com/photo-1580476262798-bddd9f4b7369?w=400&h=300&fit=crop', 3),
('Tumis Sayuran Segar', 'sayur', 'Sayuran Sehat', 'https://images.unsplash.com/photo-1512058564366-18510be2db19?w=400&h=300&fit=crop', 4),
('Capcay Special', 'sayur', 'Mix Vegetables', 'https://images.unsplash.com/photo-1547592180-85f173990554?w=400&h=300&fit=crop', 5),
('Nasi Goreng Spesial', 'nasi', 'Comfort Food', 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=400&h=300&fit=crop', 6),
('Mie Goreng Jawa', 'nasi', 'Noodle Favorit', 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=400&h=300&fit=crop', 7),
('Pudding Rainbow', 'dessert', 'Dessert Manis', 'https://images.unsplash.com/photo-1551024601-bec78aea704b?w=400&h=300&fit=crop', 8),
('Buah Segar Potong', 'dessert', 'Fresh & Healthy', 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=400&h=300&fit=crop', 9);

-- =====================================================
-- TABLE: testimonials (Partner testimonials)
-- =====================================================
CREATE TABLE IF NOT EXISTS testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(100),
    company VARCHAR(100),
    photo VARCHAR(255),
    content TEXT NOT NULL,
    rating INT DEFAULT 5,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default testimonials
INSERT INTO testimonials (name, position, company, photo, content, rating) VALUES 
(
    'Budi Santoso',
    'HR Manager',
    'PT. Maju Bersama',
    'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop',
    'Warung Pink sudah menjadi partner catering tetap kami selama 3 tahun. Pelayanan sangat memuaskan, makanan selalu fresh dan enak. Sangat direkomendasikan untuk acara perusahaan!',
    5
),
(
    'Sarah Amanda',
    'Owner',
    'Dreamscape WO',
    'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop',
    'Sebagai wedding organizer, kami butuh partner catering yang reliable. Warung Pink selalu deliver beyond expectation. Klien kami selalu puas!',
    5
);

-- =====================================================
-- TABLE: messages (Contact form submissions)
-- =====================================================
CREATE TABLE IF NOT EXISTS messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    event_type VARCHAR(50),
    event_date DATE,
    guests INT,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABLE: statistics (For dashboard counters)
-- =====================================================
CREATE TABLE IF NOT EXISTS statistics (
    id INT PRIMARY KEY AUTO_INCREMENT,
    stat_key VARCHAR(50) UNIQUE NOT NULL,
    stat_value INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default statistics
INSERT INTO statistics (stat_key, stat_value) VALUES 
('events_completed', 500),
('happy_customers', 10000),
('menu_items', 50),
('years_experience', 10);

-- =====================================================
-- Done!
-- =====================================================
SELECT 'Database warung_pink created successfully!' AS Status;
