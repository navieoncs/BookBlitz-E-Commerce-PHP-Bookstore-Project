<?php
/**
 * Debug Contact Messages - Check what's happening
 */

require_once 'config/database.php';

echo "<h2>🔍 Contact Messages Debug</h2>";

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    echo "<h3>✅ Database Connection: SUCCESS</h3>";
    
    // Check if contacts table exists
    try {
        $result = $conn->query("DESCRIBE contacts");
        echo "<h3>✅ Contacts Table: EXISTS</h3>";
        
        // Show table structure
        echo "<h4>Table Structure:</h4>";
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        while ($row = $result->fetch()) {
            echo "<tr>";
            echo "<td>{$row['Field']}</td>";
            echo "<td>{$row['Type']}</td>";
            echo "<td>{$row['Null']}</td>";
            echo "<td>{$row['Key']}</td>";
            echo "<td>{$row['Default']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
    } catch (Exception $e) {
        echo "<h3>❌ Contacts Table: NOT FOUND</h3>";
        echo "<p>Error: " . $e->getMessage() . "</p>";
        echo "<p><a href='setup-contacts.php'>Create Contacts Table</a></p>";
        exit;
    }
    
    // Count messages
    $stmt = $conn->query("SELECT COUNT(*) as count FROM contacts");
    $count = $stmt->fetch()['count'];
    
    echo "<h3>📊 Total Messages in Database: {$count}</h3>";
    
    if ($count > 0) {
        // Show all messages
        echo "<h4>All Messages:</h4>";
        $stmt = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
        $messages = $stmt->fetchAll();
        
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Status</th><th>Created</th></tr>";
        
        foreach ($messages as $msg) {
            echo "<tr>";
            echo "<td>{$msg['id']}</td>";
            echo "<td>" . htmlspecialchars($msg['name']) . "</td>";
            echo "<td>" . htmlspecialchars($msg['email']) . "</td>";
            echo "<td>" . htmlspecialchars($msg['subject'] ?: 'No subject') . "</td>";
            echo "<td>" . htmlspecialchars(substr($msg['message'], 0, 50)) . "...</td>";
            echo "<td>{$msg['status']}</td>";
            echo "<td>{$msg['created_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Show statistics
        $stats = $conn->query("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'unread' THEN 1 ELSE 0 END) as unread,
            SUM(CASE WHEN status = 'read' THEN 1 ELSE 0 END) as read,
            SUM(CASE WHEN status = 'replied' THEN 1 ELSE 0 END) as replied
            FROM contacts")->fetch();
            
        echo "<h4>📈 Statistics:</h4>";
        echo "<ul>";
        echo "<li>Total: {$stats['total']}</li>";
        echo "<li>Unread: {$stats['unread']}</li>";
        echo "<li>Read: {$stats['read']}</li>";
        echo "<li>Replied: {$stats['replied']}</li>";
        echo "</ul>";
    } else {
        echo "<p>❌ No messages found in database.</p>";
        echo "<p><a href='add-sample-contacts.php'>Add Sample Messages</a></p>";
    }
    
    // Check session and admin status
    echo "<h3>🔐 Session Information:</h3>";
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    if (isset($_SESSION['user_id'])) {
        echo "<p>✅ User logged in with ID: {$_SESSION['user_id']}</p>";
        
        // Get user info
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if ($user) {
            echo "<p>✅ User: {$user['full_name']} ({$user['username']})</p>";
            echo "<p>✅ Role: {$user['role']}</p>";
            
            if ($user['role'] === 'admin') {
                echo "<p style='color: green;'>✅ ADMIN ACCESS CONFIRMED</p>";
            } else {
                echo "<p style='color: red;'>❌ NOT AN ADMIN - You need admin privileges to access contact messages</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ User data not found</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ NOT LOGGED IN - You must be logged in as admin</p>";
        echo "<p><a href='admin/login.php'>Login to Admin Panel</a></p>";
    }
    
    echo "<h3>🔗 Quick Links:</h3>";
    echo "<ul>";
    echo "<li><a href='admin/login.php'>Admin Login</a></li>";
    echo "<li><a href='admin/contacts.php'>Contact Messages (Admin)</a></li>";
    echo "<li><a href='view-messages.php'>View Messages (Public)</a></li>";
    echo "<li><a href='contact.php'>Submit Test Message</a></li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<h3>❌ Database Error:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Make sure your XAMPP MySQL service is running and database is properly configured.</p>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 1000px;
    margin: 20px auto;
    padding: 20px;
    background: #f5f5f5;
}
h2, h3, h4 {
    color: #1a4d2e;
}
table {
    background: white;
    padding: 10px;
}
th {
    background: #1a4d2e;
    color: white;
    padding: 8px;
}
td {
    padding: 8px;
}
a {
    color: #1a4d2e;
    text-decoration: none;
    background: white;
    padding: 8px 12px;
    border-radius: 4px;
    display: inline-block;
    margin: 5px;
}
a:hover {
    background: #ff9f29;
    color: white;
}
</style>
