-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 29 سبتمبر 2025 الساعة 00:36
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- بنية الجدول `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `price`, `image`, `category`, `description`, `stock_quantity`, `created_at`) VALUES
(44, 'مئة عام من العزلة', 'غابرييل غارسيا ماركيز', 45.00, 'images/books/book1.jpg', 'روايات مترجمة', 'رواية كلاسيكية من أدب أمريكا اللاتينية، تحكي قصة عائلة بوينديا عبر مئة عام', 3, '2025-09-28 22:03:32'),
(45, 'الأسود يليق بك', 'أحلام مستغانمي', 35.00, 'images/books/book2.jpg', 'روايات', 'رواية عربية معاصرة تتناول قضايا المرأة والمجتمع', 2, '2025-09-28 22:03:32'),
(46, 'ثلاثية غرناطة', 'رضوى عاشور', 55.00, 'images/books/book3.jpg', 'روايات تاريخية', 'ثلاثية روائية تحكي قصة سقوط الأندلس من منظور عائلة مسلمة', 1, '2025-09-28 22:03:32'),
(47, 'كيف تكسب الأصدقاء وتؤثر في الناس', 'ديل كارنيجي', 30.00, 'images/books/book4.jpg', 'تنمية بشرية', 'كتاب كلاسيكي في التنمية البشرية وفن التعامل مع الآخرين', 4, '2025-09-28 22:03:32'),
(48, 'العادات السبع للناس الأكثر فعالية', 'ستيفن كوفي', 40.00, 'images/books/book5.jpg', 'تنمية بشرية', 'دليل شامل لتطوير الذات وتحقيق النجاح الشخصي والمهني', 2, '2025-09-28 22:03:32'),
(49, 'الخيميائي', 'باولو كويلو', 25.00, 'images/books/book6.jpg', 'روايات مترجمة', 'رواية فلسفية ملهمة عن رحلة البحث عن الحلم والهدف في الحياة', 5, '2025-09-28 22:03:32'),
(50, 'أسود الأطلس', 'محمد مفلح', 32.00, 'images/books/book7.webp', 'روايات', 'رواية تاريخية تحكي قصة المقاومة المغربية ضد الاستعمار', 2, '2025-09-28 22:03:32'),
(51, 'فن اللامبالاة', 'مارك مانسون', 28.00, 'images/books/book8.jpg', 'تنمية بشرية', 'نهج مختلف في التنمية الذاتية يركز على اختيار ما يستحق الاهتمام', 3, '2025-09-28 22:03:32'),
(52, 'مذكرات طالب', 'جيف كيني', 20.00, 'images/books/book9.jpg', 'كتب أطفال', 'سلسلة كوميدية مصورة تحكي مغامرات طالب في المدرسة الإعدادية', 6, '2025-09-28 22:03:32'),
(53, 'تاريخ العالم', 'هربرت جورج ويلز', 60.00, 'images/books/book10.jpg', 'كتب تاريخ', 'موسوعة شاملة لتاريخ البشرية من البداية حتى العصر الحديث', 1, '2025-09-28 22:03:32'),
(54, 'ذاكرة الجسد', 'أحلام مستغانمي', 38.00, 'images/books/book11.jpg', 'روايات', 'رواية رومانسية تتناول قصة حب في زمن الحرب', 2, '2025-09-28 22:03:32'),
(55, 'كتاب الأدغال', 'روديارد كيبلينغ', 22.00, 'images/books/book12.jpg', 'كتب أطفال', 'مجموعة قصص كلاسيكية للأطفال عن موكلي والغابة', 4, '2025-09-28 22:03:32'),
(56, 'الحرب والسلام', 'ليو تولستوي', 70.00, 'images/books/book13.jpg', 'كلاسيكيات', 'رواية روسية عظيمة تصور المجتمع الروسي أثناء الحروب النابليونية', 1, '2025-09-28 22:03:32'),
(57, 'دون كيخوته', 'ميغيل دي ثيربانتس', 50.00, 'images/books/book14.png', 'كلاسيكيات', 'رواية إسبانية كلاسيكية تحكي قصة الفارس الحالم دون كيخوته', 2, '2025-09-28 22:03:32'),
(58, 'عابر سرير', 'أحلام مستغانمي', 42.00, 'images/books/book15.jpg', 'روايات', 'رواية عربية معاصرة تجمع بين الحب والسياسة', 1, '2025-09-28 22:03:32'),
(59, 'كتاب الفيزياء للصف الثاني عشر', 'وزارة التربية والتعليم', 35.00, 'images/books/book16.jpg', 'كتب تعليمية', 'كتاب مدرسي يغطي مناهج الفيزياء للمرحلة الثانوية', 3, '2025-09-28 22:03:32'),
(60, 'القرآن الكريم', 'مصحف المدينة المنورة', 25.00, 'images/books/book17.jpg', 'كتب دينية', 'المصحف الشريف بخط واضح ومراجعة دقيقة', 8, '2025-09-28 22:03:32'),
(61, 'صحيح البخاري', 'الإمام البخاري', 80.00, 'images/books/book18.jpg', 'كتب دينية', 'أصح كتب الحديث النبوي الشريف', 2, '2025-09-28 22:03:32'),
(62, 'مقدمة ابن خلدون', 'ابن خلدون', 45.00, 'images/books/book19.jpg', 'كتب تاريخ', 'كتاب كلاسيكي في علم الاجتماع والتاريخ', 1, '2025-09-28 22:03:32'),
(64, 'أطلس العالم', 'دار المعارف', 65.00, 'images/books/book21.jpg', 'كتب تعليمية', 'أطلس جغرافي شامل بخرائط ملونة ومعلومات مفصلة', 1, '2025-09-28 22:03:32'),
(65, 'موسوعة التاريخ الإسلامي', 'د. علي الصلابي', 120.00, 'images/books/book22.jpg', 'كتب تاريخ', 'موسوعة شاملة تغطي تاريخ الحضارة الإسلامية', 1, '2025-09-28 22:03:32');

-- --------------------------------------------------------

--
-- بنية الجدول `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','confirmed','shipped','delivered') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `full_name`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@bookstore.com', 'مدير الموقع', '2025-09-28 13:42:15'),
(2, 'user1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user1@example.com', 'مستخدم تجريبي', '2025-09-28 13:42:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_books_category` (`category`),
  ADD KEY `idx_books_title` (`title`),
  ADD KEY `idx_books_author` (`author`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cart_user_id` (`user_id`),
  ADD KEY `idx_cart_book_id` (`book_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
