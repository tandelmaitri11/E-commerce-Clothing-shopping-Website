-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 21, 2024 at 10:27 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `website`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `a_id` int(11) NOT NULL,
  `a_img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`a_id`, `a_img`) VALUES
(1, 'a1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `admin_mast`
--

CREATE TABLE `admin_mast` (
  `admin_id` int(11) NOT NULL,
  `name` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_mast`
--

INSERT INTO `admin_mast` (`admin_id`, `name`, `email`, `password`) VALUES
(1, 'AdminS', 'admins@gmail.com', '0531'),
(2, 'AdminM', 'adminm@gmail.com', '1110');

-- --------------------------------------------------------

--
-- Table structure for table `advertisement`
--

CREATE TABLE `advertisement` (
  `ad_id` int(5) NOT NULL,
  `ad_img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `advertisement`
--

INSERT INTO `advertisement` (`ad_id`, `ad_img`) VALUES
(3, 'ad3.jpg'),
(4, 'ad2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `bill_mast`
--

CREATE TABLE `bill_mast` (
  `bill_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `country` varchar(50) DEFAULT 'India',
  `total_amount` int(11) NOT NULL,
  `gst` int(11) NOT NULL,
  `grand_total` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bill_mast`
--

INSERT INTO `bill_mast` (`bill_id`, `user_id`, `email`, `first_name`, `last_name`, `address`, `city`, `state`, `pincode`, `phone`, `payment_method`, `country`, `total_amount`, `gst`, `grand_total`, `created_at`) VALUES
(31, 9, 'users0531@gmail.com', 'sonali', 'tandel', 'abc', 'V', 'Gujarat', '369001', '05069548543', 'Cash on Delivery', 'India', 10490, 210, 10700, '2024-09-19 07:28:04'),
(32, 9, 'users0531@gmail.com', 'sonali', 'tandel', 'abc', 'V', 'Gujarat', '369001', '05069548543', 'Cash on Delivery', 'India', 1099, 22, 1121, '2024-10-19 08:01:17'),
(33, 9, 'users0531@gmail.com', 'sonali', 'tandel', 'abc', 'V', 'Gujarat', '369001', '05069548543', 'Google Pay', 'India', 1798, 36, 1834, '2024-11-19 08:12:16'),
(34, 9, 'users0531@gmail.com', 'sonali', 'tandel', 'abc', 'V', 'Gujarat', '369001', '05069548543', 'Credit/Debit Card', 'India', 749, 15, 764, '2024-11-19 08:18:32'),
(35, 6, 'mt1110@gmail.com', 'maitri', 'tandel', 'prabhat', 'V', 'Gujarat', '369001', '07202854200', 'Google Pay', 'India', 999, 20, 1019, '2024-11-19 17:05:19'),
(36, 9, 'users0531@gmail.com', 'sonali', 'tandel', 'abc', 'V', 'Gujarat', '369001', '05069548543', 'Cash on Delivery', 'India', 2598, 52, 2650, '2024-11-19 17:09:58');

-- --------------------------------------------------------

--
-- Table structure for table `cart_detail`
--

CREATE TABLE `cart_detail` (
  `cart_detail_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `p_id` int(11) NOT NULL,
  `qnt` int(11) NOT NULL DEFAULT 1,
  `size` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_detail`
--

INSERT INTO `cart_detail` (`cart_detail_id`, `cart_id`, `p_id`, `qnt`, `size`) VALUES
(65, 1, 3, 4, 'M'),
(67, 1, 40, 2, 'M'),
(68, 1, 2, 2, 'S'),
(69, 1, 41, 3, 'S'),
(70, 1, 1, 1, 'S'),
(71, 1, 42, 3, 'S'),
(72, 5, 12, 1, 'S'),
(87, 6, 40, 1, 'S'),
(91, 6, 6, 5, 'XL'),
(92, 6, 41, 2, 'L');

-- --------------------------------------------------------

--
-- Table structure for table `cart_mast`
--

CREATE TABLE `cart_mast` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_mast`
--

INSERT INTO `cart_mast` (`cart_id`, `user_id`, `created_at`) VALUES
(1, 4, '2024-09-15 13:59:34'),
(4, 5, '2024-09-23 10:13:25'),
(5, 6, '2024-09-27 15:02:21'),
(6, 9, '2024-11-17 11:44:50');

-- --------------------------------------------------------

--
-- Table structure for table `category_mast`
--

CREATE TABLE `category_mast` (
  `cate_id` int(11) NOT NULL,
  `cate_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category_mast`
--

INSERT INTO `category_mast` (`cate_id`, `cate_name`) VALUES
(1, 'couple'),
(2, 'men coord sets'),
(3, 'men kurtas'),
(4, 'men shirts'),
(5, 'women coord sets'),
(6, 'women dresses'),
(8, 'women tops');

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `detail_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `bill_id` int(11) NOT NULL,
  `p_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `size` varchar(5) DEFAULT 'M',
  `price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_detail`
--

INSERT INTO `order_detail` (`detail_id`, `order_id`, `user_id`, `bill_id`, `p_id`, `quantity`, `size`, `price`, `total`, `created_at`) VALUES
(25, 23, 9, 31, 42, 5, 'S', 2098.00, 10490.00, '2024-09-19 07:28:04'),
(26, 24, 9, 32, 3, 1, 'M', 1099.00, 1099.00, '2024-10-19 08:01:17'),
(27, 25, 9, 33, 8, 2, 'M', 899.00, 1798.00, '2024-11-19 08:12:16'),
(28, 26, 9, 34, 40, 1, 'S', 749.00, 749.00, '2024-11-19 08:18:32'),
(29, 27, 6, 35, 12, 1, 'S', 999.00, 999.00, '2024-11-19 17:05:19'),
(30, 28, 9, 36, 11, 2, 'M', 1299.00, 2598.00, '2024-11-19 17:09:58');

-- --------------------------------------------------------

--
-- Table structure for table `order_mast`
--

CREATE TABLE `order_mast` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `order_status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_mast`
--

INSERT INTO `order_mast` (`order_id`, `user_id`, `order_date`, `order_status`) VALUES
(23, 9, '2024-09-19 07:28:04', 'Returned'),
(24, 9, '2024-10-19 08:01:17', 'Processing'),
(25, 9, '2024-11-19 08:12:16', 'Completed'),
(26, 9, '2024-11-19 08:18:32', 'Cancelled'),
(27, 6, '2024-11-19 17:05:19', 'Paid'),
(28, 9, '2024-11-19 17:09:58', 'Paid');

-- --------------------------------------------------------

--
-- Table structure for table `product_mast`
--

CREATE TABLE `product_mast` (
  `cate_name` varchar(255) NOT NULL,
  `p_id` int(11) NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `details` text NOT NULL,
  `price` int(11) NOT NULL,
  `del_price` int(11) NOT NULL,
  `p_img1` varchar(255) NOT NULL,
  `p_img2` varchar(255) NOT NULL,
  `p_img3` varchar(255) NOT NULL,
  `stock` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_mast`
--

INSERT INTO `product_mast` (`cate_name`, `p_id`, `p_name`, `description`, `details`, `price`, `del_price`, `p_img1`, `p_img2`, `p_img3`, `stock`) VALUES
('women coord sets', 1, 'Blue Printed Co Ord Set', 'This Blue Printed Co Ord Set adds a touch of whimsy to your wardrobe with its charming elephant print on the trouser hem.<br>\r\nThe top\'s gathered front creates a flattering silhouette, making this set perfect for any occasion.<br>\r\nElevate your style with this playful and versatile set.', '- Lurex Fabric<br>\r\n- Organza Trim<br>\r\n- Embroidery<br>\r\n- Full Sleeves<br>\r\n- Collar Neck<br>\r\n- Button and Lace Accessories<br>', 1099, 1999, 'women/w1_cs1.jpg', 'women/w1_cs2.jpg', 'women/w1_cs3.jpg', 16),
('women coord sets', 2, 'White Embroidered Wrap around Co ord Set', 'Add some flair to your wardrobe with our White Embroidered Wrap around Co ord Set! Made for both style and comfort, this set will elevate your fashion game.<br>\r\nPerfect for a day out or a special occasion.<br>\r\nGet ready to make a statement (and be comfy)!', '- Lurex Fabric<br>\r\n- Organza Trim<br>\r\n- Embroidery<br>\r\n- Full Sleeves<br>\r\n- Collar Neck<br>\r\n- Button and Lace Accessories<br>', 1199, 1899, 'women/w2_cs1.jpg', 'women/w2_cs2.jpg', 'women/w2_cs3.jpg', 28),
('women coord sets', 3, 'White Embroidered Jump suit with Crop Jacket', 'Get ready to slay in this White Embroidered Jump suit with Crop Jacket! The perfect combo for a chic and stylish look.<br>\r\nThe intricate embroidery adds a touch of elegance while the crop jacket adds a hint of playfulness.<br>\r\nMake a statement and stand out in this unique jumpsuit. (Mic drop!)', '- Lurex Fabric<br>\r\n- Organza Trim<br>\r\n- Embroidery<br>\r\n- Full Sleeves<br>\r\n- Collar Neck<br>\r\n- Button and Lace Accessories<br>', 1099, 1699, 'women/w3_cs1.jpg', 'women/w3_cs2.jpg', 'women/w3_cs3.jpg', 19),
('men shirts', 4, 'Blue Mosaic Shirt', 'This regular fit Blue Mosaic Shirt is crafted from high-quality cotton for a comfortable and stylish wear.\r\n<br> Make a statement with its unique mosaic pattern and stand out in your everyday wardrobe.\r\n<br> Versatile and durable, this shirt is a must-have for any fashion-forward individual.', '- Cotton Fabric<br>\r\n- Full Sleeves<br>\r\n- Collar Neck<br>', 899, 1099, 'men/m1_s1.jpg', 'men/m1_s1.jpg', 'men/m1_s1.jpg', 50),
('men shirts', 5, 'Flower Embroidered Shirt', 'Transform any outfit into a stylish and feminine look with our Flower Embroidered Shirt. \r\n<br>Made with high-quality cotton, it features a flattering Resort Collar and a comfortable Regular fit.', '- Cotton Fabric<br>\r\n- Full Sleeves<br>\r\n- Collar Neck<br>', 999, 1199, 'men/m2_s1.jpg', 'men/m2_s2.jpg', 'men/m2_s3.jpg', 40),
('men shirts', 6, 'Azure Floral Shirt', 'Introducing our Azure Floral Shirt, perfect for any resort getaway. Made with soft cotton, this shirt features a resort collar and a regular fit for ultimate comfort. <br>\r\nStay stylish and comfortable on your next vacation with our Azure Floral Shirt.', '- Cotton Fabric<br>\r\n- Full Sleeves<br>\r\n- Collar Neck<br>', 999, 1299, 'men/m3_s1.jpg', 'men/m3_s2.jpg', 'men/m3_s3.jpg', 60),
('men kurtas', 7, 'Yellow Embroidered Long Festive Kurta', 'Introducing our Orange Embroidered Long Festive Kurta, perfect for your special occasions! This eye-catching kurta is made with soft and lightweight fabric that ensures total comfort. The exquisite embroidery adds to its gorgeous look. Look your best with this festive kurta!\r\n\r\n', 'Wash Care: Do not Iron at high temperatures For more details see the wash care label attached.<br>\r\nFabric: Cotton.<br>\r\nSize: Model is wearing a size M.<br>\r\nNote: The actual Color of the product may vary from the image.<br>', 899, 1595, 'men/m1_k1.jpg', 'men/m1_k2.jpg', 'men/m1_k3.jpg', 54),
('men kurtas', 8, 'Pink Embroidered Long Festive Kurta', 'Our lovely Pink Embroidered Long Festive Kurta will help you make a statement! The light pink hue and beautiful embroidery combine to create an eye-catching look perfect for just about any festive occasion. Experience comfort and style with this stunning kurta!\r\n\r\n', 'Wash Care: Do not Iron at high temperatures For more details see the wash care label attached.<br>\r\nFabric: Cotton.<br>\r\nSize: Model is wearing a size M.<br>\r\nNote: The actual Color of the product may vary from the image.<br>', 899, 1595, 'men/m2_k1.jpg', 'men/m2_k2.jpg', 'men/m2_k3.jpg', 24),
('men kurtas', 9, 'Pastel Green Embroidered Long Festive Kurta', 'Introducing this beautiful pastel green embroidered kurta for your festive days. It\'s perfect for special occasions with its intricate embroidery giving it a graceful look. Look your best and shine!\r\n\r\n', 'Wash Care: Do not Iron at high temperatures For more details see the wash care label attached.<br>\r\nFabric: Cotton.<br>\r\nSize: Model is wearing a size M.<br>\r\nNote: The actual Color of the product may vary from the image.<br>', 899, 1595, 'men/m3_k1.jpg', 'men/m3_k2.jpg', 'men/m3_k3.jpg', 39),
('women dresses', 10, 'Azure Embroidered Long Dress\r\n', 'Update your wardrobe with our stylish Azure Embroidered Long Dress. The intricate embroidery and flattering puff sleeves add a touch of elegance to this must-have piece. With a draw string at the waist, you\'ll have the perfect fit every time. Look and feel your best in this versatile and comfortable dress.<br>', '- Cotton Fabric<br>\r\n- Half Sleeves<br>\r\n- Smoking Collar<br>', 1199, 2499, 'women/w1_d1.jpg', 'women/w1_d2.jpg', 'women/w1_d3.jpg', 37),
('women dresses', 11, 'Azure Viscose Dress', 'This elegant Azure Viscose Dress is both stylish and comfortable. The long length is perfect for any occasion and the puff sleeves add a touch of sophistication. A must-have addition to any wardrobe, this dress will make you stand out and feel confident.<br>', '- Cotton Fabric<br>\r\n- Half Sleeves<br>\r\n- Smoking Collar<br>', 1299, 2499, 'women/w2_d1.jpg', 'women/w2_d2.jpg', 'women/w2_d3.jpg', 42),
('women dresses', 12, 'Cream Striped Tiered Long Dress', 'Get ready to turn heads in this Cream Striped Tiered Long Dress. Made of comfortable cotton, this dress is perfect for any occasion. Its tiered design adds a touch of fun and playfulness to your style. Upgrade your wardrobe with this unique and stylish dress!<br>', '- Cotton Fabric<br>\r\n- Half Sleeves<br>\r\n- Smoking Collar<br>', 999, 1699, 'women/w3_d1.jpg', 'women/w3_d2.jpg', 'women/w3_d3.jpg', 23),
('men coord sets', 32, 'Grey Tropical Print Mens Co Ord Set', 'Get ready to make a fashion statement with our Grey Tropical Print Mens Co Ord Set.<br>\r\nPerfect for summer, this stylish set features a trendy tropical print and is designed for comfort and versatility.<br>Take your wardrobe to the next level with this must-have piece.', '- Cotton Fabric<br>\r\n- Full Sleeves<br>\r\n- Collar Neck', 999, 1195, 'men/m1_cs1.jpg', 'men/m1_cs2.jpg', 'men/m1_cs3.jpg', 30),
('men coord sets', 33, 'Grey Tropical Print Mens Co Ord Set', 'Unleash your wild side with our Green Tropical Print Mens Co Ord Set.<br>\r\n Perfect for any occasion, this set features a vibrant green tropical print that will make you stand out from the crowd.<br>\r\nStyle it your way and rock this funky and playful look!', '- Cotton Fabric<br>\r\n- Full Sleeves<br>\r\n- Collar Neck<br>\r\n- Lace Accessory', 1099, 1295, 'men/m2_cs1.jpg', 'men/m2_cs2.jpg', 'men/m2_cs3.jpg', 39),
('women tops', 38, 'Pink Tropical Print Cotton Top', 'Get ready for some tropical vibes with our Pink Tropical Cotton Top! Designed for the summer season, this top features a fun and vibrant tropical print that will elevate any outfit.<br>', '- Cotton Fabric<br>\r\n- Moti and Sitara Hand Work<br>\r\n- Collar Neck', 799, 995, 'women/w1_t1.jpg', 'women/w1_t2.jpg', 'women/w1_t3.jpg', 66),
('women tops', 39, 'Grey Tropical Print Cotton Top', 'Introducing the Grey Tropical Print cotton Top, the perfect summer piece! With its tunic design and tropical print.', '- Cotton Fabric<br>\r\n- Sitara Hand Work<br>\r\n- 3/4th Sleeves<br>\r\n- Angrakha Collar<br>\r\n- Tassels', 749, 900, 'women/w2_t1.jpg', 'women/w2_t2.jpg', 'women/w2_t3.jpg', 78),
('women tops', 40, 'Grey Tropical Print Cotton Top', 'Introducing the Grey Tropical Print cotton Top, the perfect summer piece! With its tunic design and tropical print.', '- Cotton Fabric<br>\r\n- Embroidery<br>\r\n- Moti and Sitara Hand Work<br>\r\n- Full Sleeves<br>\r\n- Round Neck<br>\r\n- Tassels Accessory', 749, 900, 'women/w3_t1.jpg', 'women/w3_t2.jpg', 'women/w3_t3.jpg', 74),
('couple', 41, 'Couple Matching Kurta and Lehenga', 'Women: Lehenga-Choli: Hand-Crafted Printed Designer Top & Skirt with Mulmul Dupatta.<br><br>\r\nMen: Kurta – Trendy Men’s Printed Kurta', '-100% Premium Cotton Material<br>\r\n-Lightweight & soft fabric.', 1999, 2599, 'couple/c1_1.jpg', 'couple/c1_2.jpg', 'couple/c1_3.jpg', 11),
('couple', 42, 'Matching Shirt and Dress for Siblings / Couple', 'Bagru Hand Printed Long Dress/ One piece. Front Open with Wooden Button Both side pocket. Dress Length – 39 inch<br>\r\nWomen: sleeve length 3/4<br><br> Men: Half Sleeve', '-Block Hand Printed<br>\r\n-Fine Quality 100% Cotton<br>\r\n-Lightweight & soft fabric.', 2098, 3099, 'couple/c2_1.jpg', 'couple/c2_2.jpg', 'couple/c2_3.jpg', 12),
('couple', 43, 'Matching Clothes For Couples', 'Bagru Hand Printed Long Dress/ One piece. Front Open with Wooden Button Both side pocket. Dress Length – 39 inch<br>Women: sleeve length 3/4<br><br> Men: Sleeveless', '-Fine Quality Cotton<br>\r\n-Lightweight & soft fabric', 2211, 3399, 'couple/c3_1.jpg', 'couple/c3_2.jpg', 'couple/c3_3.jpg', 31);

-- --------------------------------------------------------

--
-- Table structure for table `user_mast`
--

CREATE TABLE `user_mast` (
  `user_id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `securityque1` varchar(255) NOT NULL,
  `securityque2` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_mast`
--

INSERT INTO `user_mast` (`user_id`, `fname`, `lname`, `email`, `password`, `securityque1`, `securityque2`) VALUES
(5, 'priyanshu', 'maisuriya', 'lttl@gmail.com', '$2y$10$JzjD8XXg9WoDvuNmE7E6t.C9hMpVzyuRYiNV5zZ73Y9acC0UXcJai', 'abc', 'abc'),
(6, 'maitri', 'tandel', 'mt1110@gmail.com', '$2y$10$l4HOrLrCIP7fiE2YBK6Q.Oz6Y9dojYon7y4fnXTOtc6MOyzMNa7h2', 'abc', 'abc'),
(8, 'pratham', 'patel', 'prathampatel@gmail.com', '$2y$10$5Loyntm2GfJ16S9ETi3AH.vWnn6EyBldOxq8y4L24ZE8I8gbFz1NS', 'abc', 'abc'),
(9, 'sonali', 'tandel', 'users0531@gmail.com', '$2y$10$to0y4kvWOjOYhNJUkaEV4OQS8ijVCLd8e3miC1Lp8XopOD5z3oWjq', 'abc', 'abc');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_mast`
--
ALTER TABLE `admin_mast`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `advertisement`
--
ALTER TABLE `advertisement`
  ADD PRIMARY KEY (`ad_id`);

--
-- Indexes for table `bill_mast`
--
ALTER TABLE `bill_mast`
  ADD PRIMARY KEY (`bill_id`);

--
-- Indexes for table `cart_detail`
--
ALTER TABLE `cart_detail`
  ADD PRIMARY KEY (`cart_detail_id`);

--
-- Indexes for table `cart_mast`
--
ALTER TABLE `cart_mast`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `category_mast`
--
ALTER TABLE `category_mast`
  ADD PRIMARY KEY (`cate_id`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`detail_id`);

--
-- Indexes for table `order_mast`
--
ALTER TABLE `order_mast`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `product_mast`
--
ALTER TABLE `product_mast`
  ADD PRIMARY KEY (`p_id`),
  ADD KEY `cate_name_fk` (`cate_name`);

--
-- Indexes for table `user_mast`
--
ALTER TABLE `user_mast`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_mast`
--
ALTER TABLE `admin_mast`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `advertisement`
--
ALTER TABLE `advertisement`
  MODIFY `ad_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `bill_mast`
--
ALTER TABLE `bill_mast`
  MODIFY `bill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `cart_detail`
--
ALTER TABLE `cart_detail`
  MODIFY `cart_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `cart_mast`
--
ALTER TABLE `cart_mast`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `category_mast`
--
ALTER TABLE `category_mast`
  MODIFY `cate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `order_detail`
--
ALTER TABLE `order_detail`
  MODIFY `detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `order_mast`
--
ALTER TABLE `order_mast`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `product_mast`
--
ALTER TABLE `product_mast`
  MODIFY `p_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `user_mast`
--
ALTER TABLE `user_mast`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
