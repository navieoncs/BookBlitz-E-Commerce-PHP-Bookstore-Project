<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/functions.php';
require_once '../config/database.php';

requireAdmin();

$contactId = (int)($_GET['id'] ?? 0);

if (!$contactId) {
    echo "<p>Invalid contact ID.</p>";
    exit;
}

$db = new Database();
$conn = $db->getConnection();

$stmt = $conn->prepare("SELECT * FROM contacts WHERE id = ?");
$stmt->execute([$contactId]);
$contact = $stmt->fetch();

if (!$contact) {
    echo "<p>Contact message not found.</p>";
    exit;
}

// Mark as read if it's unread
if ($contact['status'] === 'unread') {
    $stmt = $conn->prepare("UPDATE contacts SET status = 'read' WHERE id = ?");
    $stmt->execute([$contactId]);
}

// Get all messages from the same email
$stmt = $conn->prepare("SELECT * FROM contacts WHERE email = ? ORDER BY created_at DESC");
$stmt->execute([$contact['email']]);
$allMessages = $stmt->fetchAll();
?>

<div class="contact-details">
    <h2>Contact Message Details</h2>
    
    <div class="message-header">
        <h3><?php echo htmlspecialchars($contact['name']); ?></h3>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($contact['email']); ?></p>
        <p><strong>Subject:</strong> <?php echo htmlspecialchars($contact['subject'] ?: 'No subject'); ?></p>
        <p><strong>Date:</strong> <?php echo date('F j, Y g:i A', strtotime($contact['created_at'])); ?></p>
        <p><strong>Status:</strong> 
            <span class="status-badge status-<?php echo $contact['status']; ?>">
                <?php echo ucfirst($contact['status']); ?>
            </span>
        </p>
    </div>

    <div class="message-content">
        <h4>Message:</h4>
        <div class="message-text">
            <?php echo nl2br(htmlspecialchars($contact['message'])); ?>
        </div>
    </div>

    <?php if (!empty($contact['admin_notes'])): ?>
        <div class="admin-notes">
            <h4>Admin Notes:</h4>
            <div class="notes-text">
                <?php echo nl2br(htmlspecialchars($contact['admin_notes'])); ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="message-actions">
        <button onclick="markAsRead(<?php echo $contact['id']; ?>)" class="btn btn-small">Mark as Read</button>
        <button onclick="markAsReplied(<?php echo $contact['id']; ?>)" class="btn btn-small">Mark as Replied</button>
        <button onclick="addNote(<?php echo $contact['id']; ?>)" class="btn btn-small">Add Note</button>
        <button onclick="deleteMessage(<?php echo $contact['id']; ?>)" class="btn btn-small btn-danger">Delete</button>
    </div>

    <?php if (count($allMessages) > 1): ?>
        <div class="message-history">
            <h4>Message History from <?php echo htmlspecialchars($contact['email']); ?> (<?php echo count($allMessages); ?> messages):</h4>
            <div class="history-list">
                <?php foreach ($allMessages as $msg): ?>
                    <div class="history-item <?php echo $msg['id'] == $contact['id'] ? 'current' : ''; ?>">
                        <div class="history-header">
                            <strong><?php echo date('M j, Y g:i A', strtotime($msg['created_at'])); ?></strong>
                            <span class="status-badge status-<?php echo $msg['status']; ?>">
                                <?php echo ucfirst($msg['status']); ?>
                            </span>
                        </div>
                        <div class="history-subject">
                            <strong>Subject:</strong> <?php echo htmlspecialchars($msg['subject'] ?: 'No subject'); ?>
                        </div>
                        <div class="history-content">
                            <?php echo nl2br(htmlspecialchars(substr($msg['message'], 0, 200))); ?>
                            <?php if (strlen($msg['message']) > 200): ?>...<?php endif; ?>
                        </div>
                        <?php if ($msg['id'] != $contact['id']): ?>
                            <button onclick="viewMessage(<?php echo $msg['id']; ?>)" class="btn btn-small">View Full</button>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.contact-details {
    padding: 20px;
}

.contact-details h2 {
    color: var(--primary-color);
    margin-bottom: 20px;
    border-bottom: 2px solid var(--light-bg);
    padding-bottom: 10px;
}

.message-header {
    background: var(--light-bg);
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.message-header h3 {
    margin: 0 0 10px 0;
    color: var(--primary-color);
}

.message-header p {
    margin: 5px 0;
}

.message-content {
    margin-bottom: 20px;
}

.message-content h4 {
    color: var(--primary-color);
    margin-bottom: 10px;
}

.message-text {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 4px solid var(--secondary-color);
    line-height: 1.6;
}

.admin-notes {
    margin-bottom: 20px;
}

.admin-notes h4 {
    color: var(--primary-color);
    margin-bottom: 10px;
}

.notes-text {
    background: #fff3cd;
    padding: 15px;
    border-radius: 8px;
    border-left: 4px solid #ffc107;
    line-height: 1.6;
}

.message-actions {
    margin-bottom: 30px;
    padding: 15px 0;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
}

.message-actions .btn {
    margin-right: 10px;
    margin-bottom: 5px;
}

.btn-danger {
    background-color: #dc3545;
    color: white;
}

.btn-danger:hover {
    background-color: #c82333;
}

.message-history h4 {
    color: var(--primary-color);
    margin-bottom: 15px;
}

.history-list {
    max-height: 300px;
    overflow-y: auto;
}

.history-item {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 10px;
    border-left: 3px solid #dee2e6;
}

.history-item.current {
    background: #e7f3ff;
    border-left-color: var(--primary-color);
}

.history-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.history-subject {
    margin-bottom: 8px;
    font-weight: 500;
}

.history-content {
    margin-bottom: 10px;
    line-height: 1.5;
    color: #666;
}

.status-badge {
    padding: 2px 6px;
    border-radius: 10px;
    font-size: 0.75rem;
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
</style>
