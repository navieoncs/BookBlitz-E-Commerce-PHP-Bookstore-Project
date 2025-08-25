<?php
/**
 * Quick Contact Messages Viewer
 * Simple page to view all contact form messages
 */

require_once 'config/database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Get all contact messages
    $stmt = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
    $messages = $stmt->fetchAll();
    
    // Get statistics
    $stats = $conn->query("SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'unread' THEN 1 ELSE 0 END) as unread,
        SUM(CASE WHEN status = 'read' THEN 1 ELSE 0 END) as read,
        SUM(CASE WHEN status = 'replied' THEN 1 ELSE 0 END) as replied
        FROM contacts")->fetch();
        
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - BookBlitz</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: #1a4d2e;
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #1a4d2e;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 1.1rem;
        }
        
        .actions {
            margin-bottom: 30px;
            text-align: center;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #1a4d2e;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 10px;
            font-weight: 500;
            transition: background 0.3s ease;
        }
        
        .btn:hover {
            background: #ff9f29;
        }
        
        .btn-secondary {
            background: #6c757d;
        }
        
        .messages {
            display: grid;
            gap: 20px;
        }
        
        .message-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .message-header {
            background: #f8f9fa;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .message-info h3 {
            color: #1a4d2e;
            margin-bottom: 5px;
        }
        
        .message-meta {
            color: #666;
            font-size: 0.9rem;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .status-unread {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-read {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .status-replied {
            background: #dcfce7;
            color: #166534;
        }
        
        .message-content {
            padding: 20px;
        }
        
        .message-subject {
            font-weight: bold;
            margin-bottom: 10px;
            color: #1a4d2e;
        }
        
        .message-text {
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        .message-actions {
            background: #f8f9fa;
            padding: 15px 20px;
            border-top: 1px solid #eee;
        }
        
        .no-messages {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .no-messages i {
            font-size: 4rem;
            margin-bottom: 20px;
            display: block;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .stats {
                grid-template-columns: 1fr;
            }
            
            .message-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📧 Contact Messages</h1>
            <p>View and manage all contact form submissions</p>
        </div>

        <!-- Statistics -->
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total']; ?></div>
                <div class="stat-label">Total Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['unread']; ?></div>
                <div class="stat-label">Unread</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['read']; ?></div>
                <div class="stat-label">Read</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['replied']; ?></div>
                <div class="stat-label">Replied</div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="actions">
            <a href="admin/contacts.php" class="btn">🔧 Full Admin Panel</a>
            <a href="contact.php" class="btn btn-secondary">📝 Submit New Message</a>
            <a href="admin/dashboard.php" class="btn btn-secondary">📊 Admin Dashboard</a>
        </div>

        <!-- Messages -->
        <div class="messages">
            <?php if (empty($messages)): ?>
                <div class="no-messages">
                    <i>📭</i>
                    <h2>No messages yet</h2>
                    <p>Contact form messages will appear here when submitted.</p>
                    <a href="contact.php" class="btn" style="margin-top: 20px;">Submit First Message</a>
                </div>
            <?php else: ?>
                <?php foreach ($messages as $message): ?>
                    <div class="message-card">
                        <div class="message-header">
                            <div class="message-info">
                                <h3><?php echo htmlspecialchars($message['name']); ?></h3>
                                <div class="message-meta">
                                    <strong>Email:</strong> <?php echo htmlspecialchars($message['email']); ?> | 
                                    <strong>Date:</strong> <?php echo date('M j, Y g:i A', strtotime($message['created_at'])); ?>
                                </div>
                            </div>
                            <span class="status-badge status-<?php echo $message['status']; ?>">
                                <?php echo ucfirst($message['status']); ?>
                            </span>
                        </div>
                        
                        <div class="message-content">
                            <?php if (!empty($message['subject'])): ?>
                                <div class="message-subject">
                                    Subject: <?php echo htmlspecialchars($message['subject']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="message-text">
                                <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                            </div>
                            
                            <?php if (!empty($message['admin_notes'])): ?>
                                <div style="background: #fff3cd; padding: 10px; border-radius: 5px; border-left: 4px solid #ffc107;">
                                    <strong>Admin Notes:</strong><br>
                                    <?php echo nl2br(htmlspecialchars($message['admin_notes'])); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="message-actions">
                            <a href="admin/contacts.php" class="btn" style="padding: 8px 16px; font-size: 0.9rem;">
                                Manage in Admin Panel
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
