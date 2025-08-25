<?php
/**
 * Setup script to add contacts table to existing BookBlitz database
 * Run this once to add contact functionality
 */

require_once 'config/database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Check if contacts table already exists
    $tableExists = false;
    try {
        $result = $conn->query("SELECT 1 FROM contacts LIMIT 1");
        $tableExists = true;
    } catch (Exception $e) {
        $tableExists = false;
    }
    
    if ($tableExists) {
        echo "✅ Contacts table already exists!<br>";
    } else {
        // Create contacts table
        $createTableSQL = "
        CREATE TABLE `contacts` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `name` varchar(100) NOT NULL,
          `email` varchar(100) NOT NULL,
          `subject` varchar(255) DEFAULT NULL,
          `message` text NOT NULL,
          `status` enum('unread','read','replied') DEFAULT 'unread',
          `admin_notes` text DEFAULT NULL,
          `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
          `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
          PRIMARY KEY (`id`),
          KEY `email` (`email`),
          KEY `status` (`status`),
          KEY `created_at` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";
        
        $conn->exec($createTableSQL);
        echo "✅ Successfully created contacts table!<br>";
    }
    
    echo "<br><strong>Contact functionality is now ready!</strong><br>";
    echo "<a href='contact.php'>Test Contact Form</a> | ";
    echo "<a href='admin/contacts.php'>Admin Contact Messages</a> | ";
    echo "<a href='admin/dashboard.php'>Admin Dashboard</a><br>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
    echo "Make sure your database is properly configured and accessible.<br>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background: #f5f5f5;
}
a {
    color: #1a4d2e;
    text-decoration: none;
    padding: 8px 16px;
    background: #fff;
    border-radius: 4px;
    margin-right: 10px;
    display: inline-block;
}
a:hover {
    background: #ff9f29;
    color: white;
}
</style>
