<?php
// Handle authentication BEFORE any output
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/functions.php';
require_once '../config/database.php';

requireAdmin();

$pageTitle = 'Contact Messages';
require_once '../includes/header.php';

$db = new Database();
$conn = $db->getConnection();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $contactId = (int)($_POST['contact_id'] ?? 0);
    
    if ($action === 'mark_read' && $contactId > 0) {
        $stmt = $conn->prepare("UPDATE contacts SET status = 'read' WHERE id = ?");
        $stmt->execute([$contactId]);
        $successMessage = "Message marked as read.";
    } elseif ($action === 'mark_replied' && $contactId > 0) {
        $stmt = $conn->prepare("UPDATE contacts SET status = 'replied' WHERE id = ?");
        $stmt->execute([$contactId]);
        $successMessage = "Message marked as replied.";
    } elseif ($action === 'add_note' && $contactId > 0) {
        $notes = sanitizeInput($_POST['admin_notes'] ?? '');
        $stmt = $conn->prepare("UPDATE contacts SET admin_notes = ? WHERE id = ?");
        $stmt->execute([$notes, $contactId]);
        $successMessage = "Admin notes updated.";
    } elseif ($action === 'delete' && $contactId > 0) {
        $stmt = $conn->prepare("DELETE FROM contacts WHERE id = ?");
        $stmt->execute([$contactId]);
        $successMessage = "Message deleted.";
    }
}

// Get filter parameters
$statusFilter = $_GET['status'] ?? 'all';
$emailFilter = $_GET['email'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Build query
$whereConditions = [];
$queryParams = [];

if ($statusFilter !== 'all') {
    $whereConditions[] = "status = ?";
    $queryParams[] = $statusFilter;
}

if (!empty($emailFilter)) {
    $whereConditions[] = "email LIKE ?";
    $queryParams[] = "%$emailFilter%";
}

$whereClause = !empty($whereConditions) ? "WHERE " . implode(" AND ", $whereConditions) : "";

// Get total count
$countQuery = "SELECT COUNT(*) FROM contacts $whereClause";
$stmt = $conn->prepare($countQuery);
$stmt->execute($queryParams);
$totalContacts = $stmt->fetchColumn();
$totalPages = ceil($totalContacts / $perPage);

// Get contacts
$query = "SELECT * FROM contacts $whereClause ORDER BY created_at DESC LIMIT $perPage OFFSET $offset";
$stmt = $conn->prepare($query);
$stmt->execute($queryParams);
$contacts = $stmt->fetchAll();

// Get statistics
$stats = $conn->query("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'unread' THEN 1 ELSE 0 END) as unread,
    SUM(CASE WHEN status = 'read' THEN 1 ELSE 0 END) as read,
    SUM(CASE WHEN status = 'replied' THEN 1 ELSE 0 END) as replied
    FROM contacts")->fetch();
?>

<section class="admin-content">
    <div class="container">
        <!-- Admin Navigation -->
        <div class="admin-nav">
            <a href="dashboard.php" class="admin-nav-link">📊 Dashboard</a>
            <a href="books.php" class="admin-nav-link">📚 Books</a>
            <a href="users.php" class="admin-nav-link">👥 Users</a>
            <a href="reviews.php" class="admin-nav-link">⭐ Reviews</a>
            <a href="contacts.php" class="admin-nav-link active">📧 Messages</a>
        </div>
        
        <div class="admin-header">
            <h1>Contact Messages</h1>
            <div class="header-actions">
                <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
            </div>
        </div>

        <?php if (isset($successMessage)): ?>
            <div class="success-message"><?php echo htmlspecialchars($successMessage); ?></div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📧</div>
                <div class="stat-info">
                    <h3><?php echo $stats['total']; ?></h3>
                    <p>Total Messages</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🆕</div>
                <div class="stat-info">
                    <h3><?php echo $stats['unread']; ?></h3>
                    <p>Unread</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👁️</div>
                <div class="stat-info">
                    <h3><?php echo $stats['read']; ?></h3>
                    <p>Read</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-info">
                    <h3><?php echo $stats['replied']; ?></h3>
                    <p>Replied</p>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters">
            <form method="GET" class="filter-form">
                <select name="status" onchange="this.form.submit()">
                    <option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All Status</option>
                    <option value="unread" <?php echo $statusFilter === 'unread' ? 'selected' : ''; ?>>Unread</option>
                    <option value="read" <?php echo $statusFilter === 'read' ? 'selected' : ''; ?>>Read</option>
                    <option value="replied" <?php echo $statusFilter === 'replied' ? 'selected' : ''; ?>>Replied</option>
                </select>
                <input type="text" name="email" placeholder="Search by email..." 
                       value="<?php echo htmlspecialchars($emailFilter); ?>">
                <button type="submit" class="btn">Filter</button>
                <a href="contacts.php" class="btn btn-secondary">Clear</a>
            </form>
        </div>

        <!-- Contacts Table -->
        <div class="table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($contacts)): ?>
                        <tr>
                            <td colspan="6" class="no-data">No contact messages found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($contacts as $contact): ?>
                            <tr class="<?php echo $contact['status'] === 'unread' ? 'unread-row' : ''; ?>">
                                <td><?php echo htmlspecialchars($contact['name']); ?></td>
                                <td><?php echo htmlspecialchars($contact['email']); ?></td>
                                <td><?php echo htmlspecialchars($contact['subject'] ?: 'No subject'); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $contact['status']; ?>">
                                        <?php echo ucfirst($contact['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y g:i A', strtotime($contact['created_at'])); ?></td>
                                <td class="actions">
                                    <button onclick="viewMessage(<?php echo $contact['id']; ?>)" class="btn btn-small">View</button>
                                    <button onclick="toggleActions(<?php echo $contact['id']; ?>)" class="btn btn-small">•••</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&status=<?php echo $statusFilter; ?>&email=<?php echo urlencode($emailFilter); ?>" 
                       class="<?php echo $i === $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Message Modal -->
<div id="messageModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <div id="messageContent"></div>
    </div>
</div>

<style>
.unread-row {
    background: #f8f9ff;
    font-weight: 500;
}

.status-badge {
    padding: 4px 8px;
    border-radius: 12px;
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

.action-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    z-index: 1000;
    min-width: 150px;
}

.action-menu button {
    display: block;
    width: 100%;
    padding: 8px 12px;
    border: none;
    background: none;
    text-align: left;
    cursor: pointer;
    border-bottom: 1px solid #eee;
}

.action-menu button:hover {
    background: #f8f9fa;
}

.action-menu button:last-child {
    border-bottom: none;
}

.btn-small {
    padding: 5px 10px;
    font-size: 0.85rem;
    margin-right: 5px;
}

.no-data {
    text-align: center;
    padding: 40px;
    color: #666;
    font-style: italic;
}

.pagination {
    display: flex;
    justify-content: center;
    gap: 5px;
    margin-top: 20px;
}

.pagination a {
    padding: 8px 12px;
    text-decoration: none;
    border: 1px solid #ddd;
    border-radius: 4px;
    color: var(--primary-color);
}

.pagination a:hover,
.pagination a.active {
    background: var(--primary-color);
    color: white;
}

.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-content {
    background-color: var(--white);
    margin: 5% auto;
    padding: 20px;
    border-radius: 8px;
    width: 80%;
    max-width: 600px;
    max-height: 80vh;
    overflow-y: auto;
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: black;
}

.success-message {
    background-color: #d4edda;
    color: #155724;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #c3e6cb;
}

@media (max-width: 768px) {
    .filter-form {
        flex-direction: column;
        align-items: stretch;
    }
    
    .admin-table {
        font-size: 0.9rem;
    }
    
    .admin-table th,
    .admin-table td {
        padding: 10px 8px;
    }
}
</style>

<script>
function viewMessage(contactId) {
    fetch(`contact-details.php?id=${contactId}`)
        .then(response => response.text())
        .then(data => {
            document.getElementById('messageContent').innerHTML = data;
            document.getElementById('messageModal').style.display = 'block';
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading message details');
        });
}

function closeModal() {
    document.getElementById('messageModal').style.display = 'none';
}

function toggleActions(contactId) {
    const existingMenu = document.querySelector('.action-menu');
    if (existingMenu) {
        existingMenu.remove();
        return;
    }
    
    const menu = document.createElement('div');
    menu.className = 'action-menu';
    menu.innerHTML = `
        <button onclick="markAsRead(${contactId})">Mark as Read</button>
        <button onclick="markAsReplied(${contactId})">Mark as Replied</button>
        <button onclick="addNote(${contactId})">Add Note</button>
        <button onclick="deleteMessage(${contactId})" style="color: red;">Delete</button>
    `;
    
    event.target.parentNode.appendChild(menu);
    
    // Close menu when clicking elsewhere
    setTimeout(() => {
        document.addEventListener('click', function closeMenu(e) {
            if (!menu.contains(e.target)) {
                menu.remove();
                document.removeEventListener('click', closeMenu);
            }
        });
    }, 10);
}

function markAsRead(contactId) {
    updateContactStatus(contactId, 'mark_read');
}

function markAsReplied(contactId) {
    updateContactStatus(contactId, 'mark_replied');
}

function deleteMessage(contactId) {
    if (confirm('Are you sure you want to delete this message?')) {
        updateContactStatus(contactId, 'delete');
    }
}

function addNote(contactId) {
    const note = prompt('Enter admin note:');
    if (note !== null) {
        const formData = new FormData();
        formData.append('action', 'add_note');
        formData.append('contact_id', contactId);
        formData.append('admin_notes', note);
        
        fetch('contacts.php', {
            method: 'POST',
            body: formData
        }).then(() => location.reload());
    }
}

function updateContactStatus(contactId, action) {
    const formData = new FormData();
    formData.append('action', action);
    formData.append('contact_id', contactId);
    
    fetch('contacts.php', {
        method: 'POST',
        body: formData
    }).then(() => location.reload());
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('messageModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
