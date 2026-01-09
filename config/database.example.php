<?php
/**
 * Database Configuration Template
 * Copy this file to database.php and update with your credentials
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'warung_pink');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_CHARSET', 'utf8mb4');

/**
 * Get PDO Database Connection
 * @return PDO|null
 */
function getDB() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            return null;
        }
    }
    
    return $pdo;
}

/**
 * Get setting value by key
 * @param string $key
 * @param string $default
 * @return string
 */
function getSetting($key, $default = '') {
    $db = getDB();
    if (!$db) return $default;
    
    try {
        $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['setting_value'] : $default;
    } catch (PDOException $e) {
        return $default;
    }
}

/**
 * Get all settings as associative array
 * @return array
 */
function getAllSettings() {
    $db = getDB();
    if (!$db) return [];
    
    try {
        $stmt = $db->query("SELECT setting_key, setting_value FROM settings");
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get all active services
 * @return array
 */
function getServices() {
    $db = getDB();
    if (!$db) return [];
    
    try {
        $stmt = $db->query("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get all active gallery items
 * @param string|null $category
 * @return array
 */
function getGallery($category = null) {
    $db = getDB();
    if (!$db) return [];
    
    try {
        if ($category) {
            $stmt = $db->prepare("SELECT * FROM gallery WHERE is_active = 1 AND category = ? ORDER BY sort_order ASC");
            $stmt->execute([$category]);
        } else {
            $stmt = $db->query("SELECT * FROM gallery WHERE is_active = 1 ORDER BY sort_order ASC");
        }
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get unique gallery categories
 * @return array
 */
function getGalleryCategories() {
    $db = getDB();
    if (!$db) return [];
    
    try {
        $stmt = $db->query("SELECT DISTINCT category FROM gallery WHERE is_active = 1 ORDER BY category");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get all active testimonials
 * @return array
 */
function getTestimonials() {
    $db = getDB();
    if (!$db) return [];
    
    try {
        $stmt = $db->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY id DESC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Get statistics
 * @return array
 */
function getStatistics() {
    $db = getDB();
    if (!$db) return [];
    
    try {
        $stmt = $db->query("SELECT stat_key, stat_value FROM statistics");
        $stats = [];
        while ($row = $stmt->fetch()) {
            $stats[$row['stat_key']] = $row['stat_value'];
        }
        return $stats;
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Save contact message
 * @param array $data
 * @return bool
 */
function saveMessage($data) {
    $db = getDB();
    if (!$db) return false;
    
    try {
        $stmt = $db->prepare("
            INSERT INTO messages (name, email, phone, event_type, event_date, guests, message) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['event_type'] ?? null,
            $data['event_date'] ?? null,
            $data['guests'] ?? null,
            $data['message']
        ]);
    } catch (PDOException $e) {
        error_log("Save Message Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Format price to Rupiah
 * @param int $price
 * @return string
 */
function formatRupiah($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}

/**
 * Sanitize output
 * @param string $str
 * @return string
 */
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
