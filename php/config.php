<?php
/**
 * Database Configuration File
 * Radiant Beauty Aesthetic
 */

// Error Reporting (Set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'radiant_beauty');
define('DB_USER', 'root'); // Change in production
define('DB_PASS', 'root'); // Change in production
define('DB_CHARSET', 'utf8mb4');

// Site Configuration
define('SITE_NAME', 'Radiant Beauty Aesthetic');
define('SITE_URL', 'https://radiant-beauty-aesthetic-pjm1k76cp-bholes-projects-cec516d2.vercel.app'); // Change to your URL
define('SITE_EMAIL', 'dusaradineth2004125@gmail.com');
define('ADMIN_EMAIL', 'dusaradineth2004125@gmail.com');

// Paths
define('BASE_PATH', __DIR__);
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('ASSETS_URL', SITE_URL . '/assets');

// Security
define('SECURE_KEY', 'ygijsdhgoiujewsdhgioedpiijkligherhgipjerhgoigio'); // Generate a secure key
define('SESSION_LIFETIME', 3600); // 1 hour

// Email Configuration (for contact forms)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'dusaradineth2004125@gmail.com');
define('SMTP_PASS', 'sqgw mukm bvlh kecg'); // Use app password for Gmail
define('SMTP_ENCRYPTION', 'tls');

// Timezone
date_default_timezone_set('Asia/Colombo');

// Database Connection Class
class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    // Prevent cloning of the instance
    private function __clone() {}
    
    // Prevent unserializing of the instance
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

// Helper Functions
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function send_json_response($success, $message, $data = null) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

function generate_slug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

function format_phone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($phone) == 10) {
        return sprintf("(%s) %s-%s", 
            substr($phone, 0, 3), 
            substr($phone, 3, 3), 
            substr($phone, 6)
        );
    }
    return $phone;
}

function format_currency($amount) {
    return '$' . number_format($amount, 2);
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize database connection
$db = Database::getInstance()->getConnection();
?>