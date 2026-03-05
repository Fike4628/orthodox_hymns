<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/../logs/php_errors.log');

// Database configuration with performance optimizations
class Database {
    private $host = 'localhost';
    private $db_name = 'ethiopian_orthodox_hymns';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    
    public $conn;
    private static $instance = null;
    
    // Singleton pattern for connection pooling
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        if ($this->conn === null) {
            $this->connect();
        }
        return $this->conn;
    }
    
    private function connect() {
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            
            // PDO options for performance and debugging
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_PERSISTENT => false, // Disable for debugging
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                PDO::ATTR_TIMEOUT => 30,
            ];
            
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
            // Log successful connection
            error_log("Database connection successful");
            
        } catch(PDOException $exception) {
            // Log detailed error
            error_log("Database connection error: " . $exception->getMessage());
            error_log("Connection details - Host: " . $this->host . ", DB: " . $this->db_name);
            
            // Return user-friendly error with details for debugging
            throw new Exception("Database connection failed: " . $exception->getMessage());
        }
    }
    
    public function closeConnection() {
        $this->conn = null;
    }
    
    // Test connection method
    public function testConnection() {
        try {
            $this->getConnection();
            return [
                'success' => true,
                'message' => 'Database connection successful'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}
?>
