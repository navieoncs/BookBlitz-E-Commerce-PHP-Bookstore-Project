    <footer>
        <div class="container">
            <div class="footer-container">
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="store.php">Books</a></li>
                        <li><a href="reviews.php">Reviews</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Categories</h3>
                    <ul>
                        <li><a href="store.php?category=Fiction">Fiction</a></li>
                        <li><a href="store.php?category=Non-Fiction">Non-Fiction</a></li>
                        <li><a href="store.php?category=Science Fiction">Science Fiction</a></li>
                        <li><a href="store.php?category=Mystery">Mystery</a></li>
                        <li><a href="store.php?category=Self-Help">Self-Help</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Customer Service</h3>
                    <ul>
                        <li><a href="contact.php">Help Center</a></li>
                        <li><a href="contact.php">Returns</a></li>
                        <li><a href="contact.php">Shipping Info</a></li>
                        <li><a href="contact.php">Track Order</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Follow Us</h3>
                    <div class="social-links">
                        <a href="#" class="social-link">📘</a>
                        <a href="#" class="social-link">🐦</a>
                        <a href="#" class="social-link">📷</a>
                        <a href="#" class="social-link">💼</a>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> BookBlitz. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <style>
        footer {
            background-color: #333;
            color: var(--white);
            padding: 60px 0 30px;
            margin-top: 60px;
        }
        
        .footer-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        
        .footer-column {
            flex: 1;
            padding: 0 15px;
        }
        
        .footer-column h3 {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: var(--secondary-color);
        }
        
        .footer-column ul li {
            margin-bottom: 10px;
        }
        
        .footer-column a:hover {
            color: var(--secondary-color);
        }
        
        .social-links {
            display: flex;
            gap: 15px;
        }
        
        .social-link {
            display: inline-block;
            width: 40px;
            height: 40px;
            background-color: #444;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }
        
        .social-link:hover {
            background-color: var(--secondary-color);
            transform: translateY(-5px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #444;
        }

        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column;
                gap: 30px;
            }
            
            .footer-column {
                padding: 0;
            }
        }
    </style>
</body>
</html>
