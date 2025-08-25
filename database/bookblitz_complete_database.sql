-- =====================================================
-- BookBlitz Complete Database Export
-- Generated: June 18, 2025
-- 
-- This file contains the complete database structure and data
-- for the BookBlitz online bookstore application.
-- 
-- IMPORT INSTRUCTIONS:
-- 1. Open phpMyAdmin or your MySQL client
-- 2. Create a new database or select existing one
-- 3. Import this entire file
-- 
-- LOGIN CREDENTIALS:
-- Admin: username: admin, password: admin123
-- Users: username: (dinidu_udesh, hiviru_dilneth, saman_perera, nimal_silva), password: password123
-- =====================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- Create and use database
CREATE DATABASE IF NOT EXISTS bookblitz_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookblitz_db;

-- --------------------------------------------------------
-- Table structure for table `categories`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Fiction', 'Fictional novels and stories', '2025-06-15 21:22:52'),
(2, 'Non-Fiction', 'Educational and factual books', '2025-06-15 21:22:52'),
(3, 'Science Fiction', 'Science fiction and fantasy novels', '2025-06-15 21:22:52'),
(4, 'Mystery', 'Mystery and thriller books', '2025-06-15 21:22:52'),
(5, 'Self-Help', 'Self-improvement and motivational books', '2025-06-15 21:22:52'),
(6, 'Biography', 'Biographical and autobiographical books', '2025-06-15 21:22:52'),
(7, 'History', 'Historical books and documentaries', '2025-06-15 21:22:52'),
(8, 'Romance', 'Romance novels', '2025-06-15 21:22:52'),
(9, 'Horror', 'Horror and supernatural books', '2025-06-15 21:22:52'),
(10, 'Children', 'Books for children and young adults', '2025-06-15 21:22:52');

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@bookblitz.com', '$2y$10$2S1o7vItaAUd2uRqqHaJbuvK9VwVB9sKnFYaDEXmOHSaRVQLA47Ei', 'BookBlitz Administrator', 'admin', '2025-06-15 21:22:52', '2025-06-15 22:46:08'),
(2, 'dinidu_udesh', 'dinidu@example.com', '$2y$10$Sb.w21IkB7WxTBLcfjVHvOt1FiGHV/IzGViF3BEQ2LAmEKMsuTAeS', 'Dinidu Udesh', 'user', '2025-06-15 21:22:52', '2025-06-15 22:46:08'),
(3, 'hiviru_dilneth', 'hiviru@example.com', '$2y$10$Sb.w21IkB7WxTBLcfjVHvOt1FiGHV/IzGViF3BEQ2LAmEKMsuTAeS', 'Hiviru Dilneth', 'user', '2025-06-15 21:22:52', '2025-06-15 22:46:08'),
(4, 'saman_perera', 'saman@example.com', '$2y$10$Sb.w21IkB7WxTBLcfjVHvOt1FiGHV/IzGViF3BEQ2LAmEKMsuTAeS', 'Saman Perera', 'user', '2025-06-15 21:22:52', '2025-06-15 22:46:08'),
(5, 'nimal_silva', 'nimal@example.com', '$2y$10$Sb.w21IkB7WxTBLcfjVHvOt1FiGHV/IzGViF3BEQ2LAmEKMsuTAeS', 'Nimal Silva', 'user', '2025-06-15 21:22:52', '2025-06-15 22:46:08');

-- --------------------------------------------------------
-- Table structure for table `books`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `books`;
CREATE TABLE `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `isbn` varchar(20) DEFAULT NULL,
  `published_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `books` (`id`, `title`, `author`, `description`, `price`, `category_id`, `image`, `stock_quantity`, `isbn`, `published_date`, `created_at`, `updated_at`) VALUES
(1, 'THE LORD OF THE RINGS - THE FELLOWSHIP OF THE RING', 'J.R.R. Tolkien', 'The first volume of the epic fantasy trilogy following Frodo Baggins on his quest to destroy the One Ring.', 2835.00, 1, 'book1.jpg', 25, '9780547928210', NULL, '2025-06-15 21:22:52', '2025-06-15 21:22:52'),
(2, 'THE LORD OF THE RINGS - The Two Towers', 'J.R.R. Tolkien', 'The second volume of the Lord of the Rings trilogy, continuing the epic journey of the Fellowship.', 2835.00, 1, 'book2.jpg', 20, '9780547928203', NULL, '2025-06-15 21:22:52', '2025-06-15 21:22:52'),
(3, 'THE LORD OF THE RINGS - THE RETURN OF THE KING', 'J.R.R. Tolkien', 'The final volume of the Lord of the Rings trilogy, concluding the epic tale of Middle-earth.', 2835.00, 1, 'book3.jpg', 18, '9780547928197', NULL, '2025-06-15 21:22:52', '2025-06-15 21:22:52'),
(4, 'Meditations', 'Marcus Aurelius', 'Timeless wisdom from the Roman Emperor on philosophy and self-reflection.', 1850.00, 5, 'book4.jpg', 30, '9780486298238', NULL, '2025-06-15 21:22:52', '2025-06-15 21:22:52'),
(5, 'The Seven Moons of Maali Almeida', 'Shehan Karunatilaka', 'A darkly comic tale set in 1990s Sri Lanka, winner of the Booker Prize 2022.', 2225.00, 1, 'book5.jpg', 15, '9781911631415', NULL, '2025-06-15 21:22:52', '2025-06-15 21:22:52'),
(6, 'The Hobbit', 'J.R.R. Tolkien', 'The enchanting prelude to the Lord of the Rings, following Bilbo Baggins on his unexpected adventure.', 1235.00, 1, 'book6.jpg', 40, '9780547928227', NULL, '2025-06-15 21:22:52', '2025-06-15 21:22:52'),
(7, 'Kammali Mole', 'Author Name', 'A captivating story that explores themes of love, loss, and redemption.', 835.00, 1, 'book7.jpg', 22, '9781234567890', NULL, '2025-06-15 21:22:52', '2025-06-15 21:22:52'),
(8, 'SHAPALATH SEPIYAN', 'Mystery Author', 'A gripping mystery that will keep you guessing until the very end.', 1450.00, 4, 'book8.jpg', 12, '9780987654321', NULL, '2025-06-15 21:22:52', '2025-06-15 21:22:52'),
(9, 'Malaunge Awrudu Da', 'Ediriweera Sarachchandra', 'A science fiction masterpiece set on the desert planet Arrakis.', 2100.00, 3, 'book9.jpg', 28, '9780441172719', NULL, '2025-06-15 21:22:52', '2025-06-15 22:06:52'),
(10, 'Malagiya Aththo', 'Ediriweera Sarachchandra', 'A classic American novel dealing with serious issues of rape and racial inequality.', 1675.00, 1, 'book10.jpg', 35, '9780061120084', NULL, '2025-06-15 21:22:52', '2025-06-15 22:07:04');

-- --------------------------------------------------------
-- Table structure for table `reviews`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `reviews` (`id`, `user_id`, `book_id`, `title`, `content`, `rating`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Amazing Fantasy Adventure', 'I am truly impressed with the excellent collection of books available here. The website offers a wide range of genres, and I easily found what I was looking for. The delivery was incredibly fast, and the books arrived in perfect condition. I highly recommend this store to all book lovers!', 5, '2025-06-15 21:22:52', '2025-06-15 21:22:52'),
(2, 3, 4, 'Great Quality Books', 'This bookstore exceeded my expectations! The books are of great quality, and the prices are very reasonable. I love how well-packaged they were when delivered. The customer service team was also very friendly and helpful. I will definitely be making more purchases in the future!', 4, '2025-06-15 21:22:52', '2025-06-15 21:22:52'),
(3, 4, 6, 'Love The Hobbit', 'The Hobbit is such a wonderful book! Perfect for both children and adults. The story is engaging and the characters are memorable. Delivery was quick and the book condition was excellent.', 5, '2025-06-15 21:22:52', '2025-06-15 21:22:52'),
(4, 5, 5, 'Brilliant Sri Lankan Literature', 'What an incredible book! Shehan Karunatilaka has created something truly special. The dark humor mixed with serious themes makes this a compelling read. Highly recommended!', 5, '2025-06-15 21:22:52', '2025-06-15 21:22:52'),
(5, 2, 3, 'Epic Conclusion', 'The Return of the King provides a satisfying conclusion to the trilogy. The emotional depth and epic battles make this a must-read for fantasy lovers.', 5, '2025-06-15 21:22:52', '2025-06-15 21:22:52');

-- --------------------------------------------------------
-- Table structure for table `cart`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `cart`;
CREATE TABLE `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_book` (`user_id`,`book_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `orders`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','shipped','delivered','cancelled') DEFAULT 'pending',
  `shipping_address` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `order_items`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `contacts`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `contacts`;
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

-- --------------------------------------------------------
-- Set AUTO_INCREMENT values
-- --------------------------------------------------------

ALTER TABLE `categories` AUTO_INCREMENT = 11;
ALTER TABLE `users` AUTO_INCREMENT = 6;
ALTER TABLE `books` AUTO_INCREMENT = 11;
ALTER TABLE `reviews` AUTO_INCREMENT = 6;
ALTER TABLE `cart` AUTO_INCREMENT = 1;
ALTER TABLE `orders` AUTO_INCREMENT = 1;
ALTER TABLE `order_items` AUTO_INCREMENT = 1;
ALTER TABLE `contacts` AUTO_INCREMENT = 1;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- =====================================================
-- END OF DATABASE EXPORT
-- 
-- Database successfully created with the following:
-- - 8 tables (categories, users, books, reviews, cart, orders, order_items, contacts)
-- - Sample data included for categories, users, books, and reviews
-- - All foreign key relationships properly configured
-- - Admin review deletion functionality supported
-- 
-- Next steps after import:
-- 1. Verify all tables were created successfully
-- 2. Test admin login: admin / admin123
-- 3. Test user login: dinidu_udesh / password123
-- 4. Check admin panel at: /admin/reviews.php
-- =====================================================
