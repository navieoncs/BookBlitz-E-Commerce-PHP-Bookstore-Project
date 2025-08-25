<?php
/**
 * Add sample contact messages for testing
 * Run this once to add test data
 */

require_once 'config/database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Sample contact messages
    $sampleMessages = [
        [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Question about book availability',
            'message' => 'Hi, I\'m wondering if you have "The Lord of the Rings" series in stock? I\'d like to purchase all three books.',
            'status' => 'unread'
        ],
        [
            'name' => 'Sarah Johnson',
            'email' => 'sarah@example.com',
            'subject' => 'Delivery inquiry',
            'message' => 'Hello! I placed an order last week and haven\'t received any tracking information. Could you please help me with the status of my order?',
            'status' => 'read'
        ],
        [
            'name' => 'Mike Wilson',
            'email' => 'mike@example.com',
            'subject' => '',
            'message' => 'Great service and fast delivery! I love the quality of the books. Will definitely order again.',
            'status' => 'replied'
        ],
        [
            'name' => 'Sarah Johnson',
            'email' => 'sarah@example.com',
            'subject' => 'Thank you for the update',
            'message' => 'Thanks for letting me know about the shipping delay. I appreciate the communication and will wait for the package.',
            'status' => 'unread'
        ]
    ];
    
    // Insert sample messages
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message, status, created_at) VALUES (?, ?, ?, ?, ?, ?)");
    
    foreach ($sampleMessages as $index => $msg) {
        // Stagger the creation times to simulate real messages
        $createdAt = date('Y-m-d H:i:s', strtotime("-" . ($index * 2) . " hours"));
        
        $stmt->execute([
            $msg['name'],
            $msg['email'],
            $msg['subject'],
            $msg['message'],
            $msg['status'],
            $createdAt
        ]);
    }
    
    echo "✅ Successfully added " . count($sampleMessages) . " sample contact messages!<br>";
    echo "<br><strong>Test the contact system:</strong><br>";
    echo "<a href='contact.php'>Submit a new message</a> | ";
    echo "<a href='admin/contacts.php'>View admin panel</a> | ";
    echo "<a href='admin/dashboard.php'>Admin Dashboard</a><br>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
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
