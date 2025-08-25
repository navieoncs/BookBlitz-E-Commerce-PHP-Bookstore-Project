<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'bookblitz_db');

class Database {
    private $connection;
    
    public function __construct() {
        $this->connect();
    }
      private function connect() {
        try {
            $this->connection = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USERNAME,
                DB_PASSWORD,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            // Check if database doesn't exist
            if (strpos($e->getMessage(), 'Unknown database') !== false) {
                // Try to create database
                try {
                    $tempConn = new PDO(
                        "mysql:host=" . DB_HOST . ";charset=utf8",
                        DB_USERNAME,
                        DB_PASSWORD
                    );
                    $tempConn->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                    
                    // Now try to connect to the created database
                    $this->connection = new PDO(
                        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                        DB_USERNAME,
                        DB_PASSWORD,
                        [
                            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                            PDO::ATTR_EMULATE_PREPARES => false
                        ]
                    );
                    
                    // Database created but might be empty, show setup message
                    if (!$this->tableExists('users')) {
                        $this->showSetupMessage();
                    }
                    
                } catch (PDOException $e2) {
                    $this->showErrorMessage("Database connection failed: " . $e2->getMessage());
                }
            } else {
                $this->showErrorMessage("Database connection failed: " . $e->getMessage());
            }
        }
    }
    
    private function tableExists($tableName) {
        try {
            $result = $this->connection->query("SELECT 1 FROM {$tableName} LIMIT 1");
            return $result !== false;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function showSetupMessage() {
        echo '<!DOCTYPE html>
<html>
<head>
    <title>BookBlitz Setup Required</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; text-align: center; }
        .btn { background: #1a4d2e; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px; }
        .btn:hover { background: #ff9f29; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 BookBlitz Setup Required</h1>
        <p>The database has been created but needs to be set up with tables and data.</p>
        <a href="setup-database.php" class="btn">Setup Database Now</a>
        <a href="debug-login.php" class="btn">Debug Information</a>
    </div>
</body>
</html>';
        exit();
    }
    
    private function showErrorMessage($message) {
        echo '<!DOCTYPE html>
<html>
<head>
    <title>BookBlitz Database Error</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; background: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; text-align: center; }
        .error { color: #dc3545; }
        .btn { background: #1a4d2e; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px; }
        .btn:hover { background: #ff9f29; }
    </style>
</head>
<body>
    <div class="container">
        <h1>❌ Database Connection Error</h1>
        <p class="error">' . htmlspecialchars($message) . '</p>
        <h3>Troubleshooting Steps:</h3>
        <ol style="text-align: left;">
            <li>Make sure XAMPP MySQL service is running</li>
            <li>Check if database credentials are correct</li>
            <li>Try running the setup script</li>
        </ol>
        <a href="setup-database.php" class="btn">Setup Database</a>
        <a href="debug-login.php" class="btn">Debug Info</a>
    </div>
</body>
</html>';
        exit();
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function query($sql, $params = []) {
        try {
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            throw new Exception("Query failed: " . $e->getMessage());
        }
    }
    
    public function fetchAll($sql, $params = []) {
        return $this->query($sql, $params)->fetchAll();
    }
    
    public function fetch($sql, $params = []) {
        return $this->query($sql, $params)->fetch();
    }
    
    public function execute($sql, $params = []) {
        return $this->query($sql, $params)->rowCount();
    }
    
    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }
}
?>
