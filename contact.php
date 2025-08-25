<?php
$pageTitle = 'Contact Us';
require_once 'includes/header.php';
require_once 'config/database.php';

$success = '';
$error = '';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $subject = sanitizeInput($_POST['subject'] ?? '');
    $message = sanitizeInput($_POST['message']);
    
    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        try {
            $db = new Database();
            $conn = $db->getConnection();
            
            // Insert contact message into database
            $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            
            $success = 'Thank you for your message! We\'ll get back to you soon.';
            logActivity('Contact form submitted', "Name: $name, Email: $email, Subject: $subject");
            
            // Clear form data on success
            $_POST = [];
        } catch (Exception $e) {
            $error = 'Sorry, there was an error sending your message. Please try again later.';
            error_log("Contact form error: " . $e->getMessage());
        }
    }
}
?>

<section class="contact">
    <div class="container">
        <h1>Contact Us</h1>
        <div class="contact-content">
            <!-- Contact Form -->
            <div class="contact-form">
                <h2>Send Us a Message</h2>
                
                <?php if (!empty($error)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                  <form method="POST" action="contact.php">
                    <input type="text" name="name" placeholder="Your Name" required 
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                    <input type="email" name="email" placeholder="Your Email" required 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    <input type="text" name="subject" placeholder="Subject (Optional)" 
                           value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                    <textarea name="message" placeholder="Your Message" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    <button type="submit" class="btn">Send Message</button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="contact-info">
                <h2>Get in Touch</h2>
                <p>We'd love to hear from you! Whether you have a question, feedback, or just want to say hello, feel free to reach out.</p>
                <div class="contact-details">
                    <div class="contact-item">
                        <strong>📧 Email:</strong> 
                        <a href="mailto:info@bookblitz.com">info@bookblitz.com</a>
                    </div>
                    <div class="contact-item">
                        <strong>📞 Phone:</strong> 
                        <a href="tel:+94703893330">+94 70 389 3330</a>
                    </div>
                    <div class="contact-item">
                        <strong>📍 Address:</strong> 
                        123 Book Street, Reading City, Sri Lanka
                    </div>
                </div>
                
                <div class="business-hours">
                    <h3>Business Hours</h3>
                    <p><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM</p>
                    <p><strong>Saturday:</strong> 10:00 AM - 4:00 PM</p>
                    <p><strong>Sunday:</strong> Closed</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.contact {
    padding: 60px 0;
}

.contact h1 {
    text-align: center;
    font-size: 3rem;
    color: var(--primary-color);
    margin-bottom: 40px;
}

.contact-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: start;
}

.contact-form {
    background: var(--white);
    padding: 40px;
    border-radius: 8px;
    box-shadow: var(--shadow);
}

.contact-form h2 {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 30px;
}

.contact-form form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.contact-form input,
.contact-form textarea {
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.contact-form input:focus,
.contact-form textarea:focus {
    outline: none;
    border-color: var(--primary-color);
}

.contact-form textarea {
    min-height: 120px;
    resize: vertical;
}

.contact-info {
    background: var(--light-bg);
    padding: 40px;
    border-radius: 8px;
}

.contact-info h2 {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 20px;
}

.contact-info p {
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 30px;
}

.contact-details {
    margin-bottom: 30px;
}

.contact-item {
    margin-bottom: 15px;
    font-size: 1.1rem;
}

.contact-item a {
    color: var(--primary-color);
    text-decoration: none;
}

.contact-item a:hover {
    color: var(--secondary-color);
}

.business-hours {
    background: var(--white);
    padding: 20px;
    border-radius: 5px;
    border-left: 4px solid var(--secondary-color);
}

.business-hours h3 {
    color: var(--primary-color);
    margin-bottom: 15px;
}

.business-hours p {
    margin-bottom: 8px;
    font-size: 1rem;
}

.error-message {
    background-color: #f8d7da;
    color: #721c24;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #f5c6cb;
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
    .contact h1 {
        font-size: 2.5rem;
    }
    
    .contact-content {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .contact-form,
    .contact-info {
        padding: 30px 20px;
    }
    
    .contact-form h2,
    .contact-info h2 {
        font-size: 1.8rem;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
