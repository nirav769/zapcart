-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 24, 2025 at 08:13 AM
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
-- Database: `zapcart`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobile_number` varchar(15) DEFAULT NULL,
  `state` text NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `role` varchar(10) DEFAULT 'Admin',
  `status` tinyint(1) NOT NULL,
  `added_on` varchar(50) NOT NULL,
  `updated_on` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `first_name`, `last_name`, `image`, `email`, `password`, `mobile_number`, `state`, `city`, `role`, `status`, `added_on`, `updated_on`) VALUES
(1, 'Nirav', 'Chauhan', '1754980988_men_2.jpg', 'nirav22@gmail.com', '$2y$10$oQNKZoe.58O2XfGhfq3I2.QKF1OUqtHoI3tcF3Qb6.GQWHxJJ1Qvq', '9724036392', 'Gujarat', 'Ahemdavad', 'Admin', 1, '08-08-2025', '08-09-2025');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `cart_id` int(10) DEFAULT NULL,
  `user_id` int(10) DEFAULT NULL,
  `pro_id` int(10) DEFAULT NULL,
  `pro_name` text DEFAULT NULL,
  `pro_qty` int(10) DEFAULT NULL,
  `pro_price` int(11) DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `pro_image` varchar(255) DEFAULT NULL,
  `added_on` varchar(30) DEFAULT NULL,
  `updated_on` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `cart_id`, `user_id`, `pro_id`, `pro_name`, `pro_qty`, `pro_price`, `slug`, `pro_image`, `added_on`, `updated_on`) VALUES
(44, 46453, 82313, 97999, 'DJI Osmo Action 4', 1, 52999, 'dji-osmo-action-4', 'DJI_Osmo_Action_4.jpeg', '26-08-2025', NULL),
(48, 79059, 76453, 43800, 'Realme GT 7 Pro', 1, 45999, 'realme-gt-7-pro', 'Realme_GT_7_Pro.jpeg', '26-08-2025', NULL),
(59, 17166, 33851, 20532, 'LG 1.5 Ton 4‑Star Wi‑Fi Inverter Split AC', 1, 39999, 'lg-1-5-ton-4-star-wi-fi-inverter-split-ac', 'LG_1_5_Ton_4-Star_Wi‑Fi_Inverter_AC.jpg', '26-08-2025', NULL),
(61, 23706, 81656, 50068, 'Lenovo ThinkBook 15 G2 Intel i5 11th Gen', 1, 56999, 'lenovo-thinkbook-15-g2-intel-i5-11th-gen', 'Lenovo_ThinkBook_15_G2.jpg', '26-08-2025', NULL),
(74, 73125, 64902, 97224, 'Panasonic TH-43MX660DX 43″ 4K Smart TV', 1, 32499, 'panasonic-th-43mx660dx-43-4k-smart-tv', 'Panasonic_4K_Smart_TV.png', '31-08-2025', NULL),
(85, 92359, 99443, 83886, 'HP 15s Intel i3 12th Gen', 1, 42999, 'hp-15s-intel-i3-12th-gen', 'HP_15s_Intel_i3_12th_Gen.jpg', '08-09-2025', NULL),
(86, 59499, 99443, 97224, 'Panasonic TH-43MX660DX 43″ 4K Smart TV', 1, 32499, 'panasonic-th-43mx660dx-43-4k-smart-tv', 'Panasonic_4K_Smart_TV.png', '08-09-2025', NULL),
(87, 34972, 19720, 92966, 'HP Chromebook Premium', 1, 29999, 'hp-chromebook-premium', 'HP_Chromebook_Premium.jpg', '08-09-2025', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) NOT NULL,
  `cat_id` int(10) DEFAULT NULL,
  `cat_name` varchar(255) DEFAULT NULL,
  `cat_image` varchar(255) DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  `added_on` varchar(50) DEFAULT NULL,
  `updated_on` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `cat_id`, `cat_name`, `cat_image`, `slug`, `status`, `added_on`, `updated_on`) VALUES
(1, 66090, 'Mobile Phones', '1755071329_phone.png', 'mobile-phones', 1, '31-07-2025', '13-08-2025'),
(2, 13046, 'Televisions', '1755068431_Television.png', 'televisions', 1, '31-07-2025', '13-08-2025'),
(3, 41575, 'Laptops & Computers', '1755068496_laptop.png', 'laptops-computers', 1, '31-07-2025', '13-08-2025'),
(4, 20768, 'Home Appliances', '1755069341_Home_Appliance.png', 'home-appliances', 1, '31-07-2025', '13-08-2025'),
(5, 75164, 'Cameras', '1755069144_Camera.png', 'cameras', 1, '31-07-2025', '13-08-2025');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `subject` text DEFAULT NULL,
  `message` text DEFAULT NULL,
  `added_on` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `email`, `subject`, `message`, `added_on`) VALUES
(1, 'Ramesh Patel', 'ramesh42@gmail.com', 'Product Inquiry', 'Hello, I want to know more about the latest offers on smartphones in ZapCart. Please share the details. ', '25-08-2025'),
(2, 'Paresh Parmar', 'paresh76@gmail.com', 'Feedback on Website', 'Hi Team, your website looks amazing and user-friendly. Great work! Just a suggestion to add more filter options.', '27-08-2025'),
(3, 'Krunal Desai', 'kunal64@gmail.com', 'Bulk Order Inquiry', 'Hi, I want to purchase 50 units of laptops for my company. Please provide quotation and delivery details.', '30-08-2025'),
(4, 'Jignesh Joshi', 'jignesh48@gmail.com', 'Gift Vouchers', 'Hello, does ZapCart provide gift vouchers or coupons? I would like to buy them as a gift for my friends.', '31-08-2025');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_id` varchar(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `delivery_charge` varchar(100) DEFAULT NULL,
  `total` varchar(15) DEFAULT NULL,
  `pay_mode` text DEFAULT NULL,
  `cust_name` text DEFAULT NULL,
  `cust_mobile` varchar(15) DEFAULT NULL,
  `cust_email` varchar(60) DEFAULT NULL,
  `pincode` int(11) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `state` text DEFAULT NULL,
  `city` text DEFAULT NULL,
  `order_date` varchar(30) DEFAULT NULL,
  `delivery_date` varchar(30) DEFAULT NULL,
  `order_status` varchar(5) DEFAULT NULL,
  `status` varchar(5) DEFAULT NULL,
  `added_on` varchar(20) DEFAULT NULL,
  `updated_on` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_id`, `user_id`, `delivery_charge`, `total`, `pay_mode`, `cust_name`, `cust_mobile`, `cust_email`, `pincode`, `address`, `state`, `city`, `order_date`, `delivery_date`, `order_status`, `status`, `added_on`, `updated_on`) VALUES
(1, '59649', 82612, '0', '47973.1', 'Cash on Delivery', 'Nirav Chauhan', '9865321470', 'nirav22@gmail.com', 382028, '13, Swastik Society, Sector 28', 'Gujarat ', 'Gandhinagar', '15 Aug 2025 12:57 PM', '22 Aug 2025', '3', '1', '15 Aug 2025 12:57 PM', NULL),
(2, '36039', 82313, '0', '29999', 'Cash on Delivery', 'Kevin Chauhan', '9520148530', 'kevin19@gmail.com', 380054, '6, Ground Floor, Devashish Business Park, opposite Krishna Complex, Bodakdev', 'Gujarat', 'Ahmedabad', '16 Aug 2025 01:29 PM', '24 Aug 2025', '3', '1', '16 Aug 2025 01:29 PM', NULL),
(3, '99216', 82313, '100', '16090', 'Cash on Delivery', 'Kevin Chauhan', '9520148530', 'kevin19@gmail.com', 380054, '6, Ground Floor, Devashish Business Park, opposite Krishna Complex, Bodakdev', 'Gujarat', 'Ahmedabad', '16 Aug 2025 03:56 PM', '24 Aug 2025', '3', '1', '16 Aug 2025 03:56 PM', NULL),
(4, '31447', 76453, '0', '101998.3', 'Cash on Delivery', 'Param Sheth', '9012369854', 'param25@gmail.com', 395007, 'Ambika Niketan, Athwalines', 'Gujarat', 'Surat', '17 Aug 2025 01:06 PM', '26 Aug 2025', '3', '1', '17 Aug 2025 01:06 PM', NULL),
(5, '57449', 82313, '0', '98588.95', 'Cash on Delivery', 'Kevin Chauhan', '9520148530', 'kevin19@gmail.com', 380054, '6, Ground Floor, Devashish Business Park, opposite Krishna Complex, Bodakdev', 'Gujarat', 'Ahmedabad', '17 Aug 2025 03:46 PM', '25 Aug 2025', '4', '1', '17 Aug 2025 03:46 PM', NULL),
(6, '45669', 73001, '0', '26665.3', 'Cash on Delivery', 'Tushar Parmar', '9426303584', 'tushar16@gmail.com', 361008, 'G1, oceanic solitaire, opp to bhoot bunglows, opp to sarda house, Pandit Nehru Marg', 'Gujarat', 'Jamnagar', '18 Aug 2025 01:20 PM', '27 Aug 2025', '3', '1', '18 Aug 2025 01:20 PM', NULL),
(7, '84468', 20033, '0', '21330.3', 'Cash on Delivery', 'Gaurav Mandali', '9103675802', 'gaurav18@gmail.com', 390005, '501, Patel Aswamegh Building, Sayajigunj, Near Sardar Patel Status, Sayajigunj', 'Gujarat', 'Vadodara', '19 Aug 2025 01:24 PM', '27 Aug 2025', '3', '1', '19 Aug 2025 01:24 PM', NULL),
(8, '62929', 33851, '0', '98598.3', 'Cash on Delivery', 'Jaydeep Chavda', '9032158425', 'jaydeep45@gmail.com', 364001, 'MG Road, Soni Bazar, Darbargadh', 'Gujarat', 'Bhavnagar', '20 Aug 2025 01:28 PM', '27 Aug 2025', '3', '1', '20 Aug 2025 01:28 PM', NULL),
(9, '41888', 82612, '100', '16090', 'Cash on Delivery', 'Nirav Chauhan', '9865321470', 'nirav22@gmail.com', 382028, '13, Swastik Society, Sector 28', 'Gujarat', 'Gandhinagar', '25 Aug 2025 01:23 PM', '04 Sep 2025', '2', '1', '25 Aug 2025 01:23 PM', NULL),
(10, '74123', 76453, '0', '75598.2', 'Cash on Delivery', 'Param Sheth', '9012369854', 'param25@gmail.com', 395007, 'Ambika Niketan, Athwalines', 'Gujarat', 'Surat', '26 Aug 2025 01:07 PM', '05 Sep 2025', '2', '1', '26 Aug 2025 01:07 PM', NULL),
(11, '86328', 73001, '0', '90082.15', 'Cash on Delivery', 'Tushar Parmar', '9426303584', 'tushar16@gmail.com', 361008, 'G1, oceanic solitaire, opp to bhoot bunglows, opp to sarda house, Pandit Nehru Marg', 'Gujarat', 'Jamnagar', '26 Aug 2025 01:20 PM', '04 Sep 2025', '2', '1', '26 Aug 2025 01:20 PM', NULL),
(12, '97227', 20033, '0', '33949.03', 'Cash on Delivery', 'Gaurav Mandali', '9103675802', 'gaurav18@gmail.com', 390005, '501, Patel Aswamegh Building, Sayajigunj, Near Sardar Patel Status, Sayajigunj', 'Gujarat', 'Vadodara', '26 Aug 2025 01:24 PM', '05 Sep 2025', '2', '1', '26 Aug 2025 01:24 PM', NULL),
(13, '56248', 33851, '100', '15090', 'Cash on Delivery', 'Jaydeep Chavda', '9032158425', 'jaydeep45@gmail.com', 364001, 'MG Road, Soni Bazar, Darbargadh', 'Gujarat', 'Bhavnagar', '26 Aug 2025 01:27 PM', '05 Sep 2025', '2', '1', '26 Aug 2025 01:27 PM', NULL),
(14, '92022', 81656, '0', '229499.15', 'Cash on Delivery', 'Sanjay Shah', '9603158472', 'sanjay02@gmail.com', 388305, '17, Sunshine Residency, Boriavi Road', 'Gujarat', 'Anand', '26 Aug 2025 01:34 PM', '04 Sep 2025', '2', '1', '26 Aug 2025 01:34 PM', NULL),
(15, '18938', 82612, '0', '50349.05', 'Cash on Delivery', 'Nirav Chauhan', '9865321470', 'nirav22@gmail.com', 382028, '13, Swastik Society, Sector 28', 'Gujarat', 'Gandhinagar', '26 Aug 2025 12:10 PM', '04 Sep 2025', '2', '1', '26 Aug 2025 12:10 PM', NULL),
(16, '23327', 82313, '0', '204422.45', 'Cash on Delivery', 'Nirav Chauhan', '9865321470', 'nirav22@gmail.com', 382028, '13, Swastik Society, Sector 28', 'Gujarat', 'Gandhinagar', '26 Aug 2025 12:21 PM', '05 Sep 2025', '2', '1', '26 Aug 2025 12:21 PM', NULL),
(17, '69335', 81656, '0', '50349.05', 'Cash on Delivery', 'Sanjay Shah', '9603158472', 'sanjay02@gmail.com', 388305, '17, Sunshine Residency, Boriavi Road', 'Gujarat', 'Anand', '27 Aug 2025 02:58 PM', '05 Sep 2025', '2', '1', '27 Aug 2025 02:58 PM', NULL),
(18, '78219', 82612, '0', '90098.3', 'Cash on Delivery', 'Nirav Chauhan', '9865321470', 'nirav22@gmail.com', 382028, '13, Swastik Society, Sector 28', 'Gujarat', 'Gandhinagar', '27 Aug 2025 03:15 PM', '04 Sep 2025', '2', '1', '27 Aug 2025 03:15 PM', NULL),
(79, '36816', 73001, '0', '46559.03', 'Cash on Delivery', 'Tushar Parmar', '9426303584', 'tushar16@gmail.com', 361008, 'G1, oceanic solitaire, opp to bhoot bunglows, opp to sarda house, Pandit Nehru Marg', 'Gujarat', 'Jamnagar', '27 Aug 2025 04:55 PM', '06 Sep 2025', '1', '1', '27 Aug 2025 04:55 PM', NULL),
(80, '85444', 93864, '0', '97749.15', 'Cash on Delivery', 'Tejas Shah', '9712365812', 'tejas28@gmail.com', 363641, '123, Shree Krishna Nagar, Near Morbi Railway Station', 'Gujarat', 'Morbi', '27 Aug 2025 05:41 PM', '04 Sep 2025', '2', '1', '27 Aug 2025 05:41 PM', NULL),
(82, '54638', 96202, '100', '16590', 'Cash on Delivery', 'Sahil Sheth', '9910523685', 'sahil48@gmail.com', 384001, '6, Shanti Nagar   Near Mehsana Bus Stand', 'Gujarat', 'Mehsana', '27 Aug 2025 06:02 PM', '06 Sep 2025', '1', '1', '27 Aug 2025 06:02 PM', NULL),
(83, '20667', 16904, '0', '50349.05', 'Cash on Delivery', 'Manav Jadav', '9158036950', 'manav40@gmail.com', 361008, '24, Patel Colony, Street No. 3', 'Gujarat', 'Jamnagar', '28 Aug 2025 04:06 PM', '06 Sep 2025', '1', '1', '28 Aug 2025 04:06 PM', NULL),
(87, '83115', 98733, '0', '38799.03', 'Cash on Delivery', 'Paresh Parmar', '9703581125', 'paresh76@gmail.com', 380059, '5th Floor AAA, Near 31 Ivy Appartmnets, Off, Sindhu Bhavan Marg, Bodakdev', 'Gujarat', 'Ahmedabad', '02 Sep 2025 04:54 PM', '12 Sep 2025', '1', '1', '02 Sep 2025 04:54 PM', NULL),
(88, '51974', 62024, '0', '65530.05', 'Cash on Delivery', 'Manoj Shukla', '9485220368', 'manoj25@gmail.com', 380051, 'Kataria Arcade, Sidhivinayak Tower', 'Gujarat', 'Ahmedabad', '02 Sep 2025 06:14 PM', '11 Sep 2025', '1', '1', '02 Sep 2025 06:14 PM', NULL),
(89, '68002', 18334, '0', '109647.45', 'Cash on Delivery', 'meet kanani', '8154883677', 'kananimeet@gmail.com', 363421, 'Kharakuva Road', 'Gujarat', 'Surendranagar', '06 Sep 2025 06:12 PM', '14 Sep 2025', '0', '1', '06 Sep 2025 06:12 PM', NULL),
(90, '35431', 99443, '0', '50349.05', 'Cash on Delivery', 'bhavesh lashkari', '9865324195', 'bhavesh@gmail.com', 380054, '402, aashary pletina', 'Gujarat', 'Ahemdavad', '08 Sep 2025 04:21 PM', '16 Sep 2025', '3', '1', '08 Sep 2025 04:21 PM', NULL),
(91, '72389', 62228, '0', '31039.03', 'Cash on Delivery', 'jainam lakum', '9023287687', 'jainam@gmail.com', 363001, 'pakwan char rasta', 'gujrat', 'surendranager', '10 Sep 2025 01:03 PM', '19 Sep 2025', '1', '1', '10 Sep 2025 01:03 PM', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `pro_id` int(11) DEFAULT NULL,
  `pro_name` text DEFAULT NULL,
  `pro_image` varchar(255) DEFAULT NULL,
  `pro_qty` int(11) DEFAULT NULL,
  `pro_price` varchar(15) DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `added_on` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `pro_id`, `pro_name`, `pro_image`, `pro_qty`, `pro_price`, `slug`, `added_on`) VALUES
(1, 59649, 97224, 'Panasonic TH-43MX660DX 43″ 4K Smart TV', 'Panasonic_4K_Smart_TV.png', 1, '32499', 'panasonic-th-43mx660dx-43-4k-smart-tv', '25 Aug 2025 12:57 PM'),
(2, 59649, 77144, 'ASUS Chromebook CX14', 'ASUS_Chromebook_CX14.jpg', 1, '17999', 'asus-chromebook-cx14', '25 Aug 2025 12:57 PM'),
(3, 41888, 41592, 'Whirlpool5 Star Inverter Direct Cool Single Door Refrigerator', 'Whirlpool_5_Star_Inverter_Direct_Cool_Single_Door_Refrigerator.jpg', 1, '15990', 'whirlpool5-star-inverter-direct-cool-single-door-refrigerator', '25 Aug 2025 01:23 PM'),
(4, 36039, 92966, 'HP Chromebook Premium', 'HP_Chromebook_Premium.jpg', 1, '29999', 'hp-chromebook-premium', '25 Aug 2025 01:29 PM'),
(5, 57449, 80318, 'LG 6.5 kg 6-Motion Direct Drive Front Load Washing Machine', 'LG_6-Motion_Direct_Drive_Front_Load1.jpg', 1, '21990', 'lg-6-5-kg-6-motion-direct-drive-front-load-washing-machine', '25 Aug 2025 03:46 PM'),
(6, 57449, 53699, 'OnePlus Full HD Android TV', 'OnePlus_Full_HD_Android_TV.jpeg', 2, '24999', 'oneplus-full-hd-android-tv', '25 Aug 2025 03:46 PM'),
(7, 57449, 53127, 'LG 1.5 Ton 5-Star AI Dual Inverter Split AC', 'LG_AI_Dual_Inverter_Split_AC.jpg', 1, '43999', 'lg-1-5-ton-5-star-ai-dual-inverter-split-ac', '25 Aug 2025 03:46 PM'),
(8, 99216, 41592, 'Whirlpool5 Star Inverter Direct Cool Single Door Refrigerator', 'Whirlpool_5_Star_Inverter_Direct_Cool_Single_Door_Refrigerator.jpg', 1, '15990', 'whirlpool5-star-inverter-direct-cool-single-door-refrigerator', '25 Aug 2025 03:56 PM'),
(9, 18938, 97999, 'DJI Osmo Action 4', 'DJI_Osmo_Action_4.jpeg', 1, '52999', 'dji-osmo-action-4', '26 Aug 2025 12:10 PM'),
(10, 23327, 63949, 'Canon EOS 90D', 'Canon_EOS_90D.jpeg', 1, '115000', 'canon-eos-90d', '26 Aug 2025 12:21 PM'),
(11, 23327, 97224, 'Panasonic TH-43MX660DX 43″ 4K Smart TV', 'Panasonic_4K_Smart_TV.png', 1, '32499', 'panasonic-th-43mx660dx-43-4k-smart-tv', '26 Aug 2025 12:21 PM'),
(12, 23327, 91043, 'Lenovo IdeaPad Slim 3', 'IdeaPad_Slim_3.jpg', 1, '39999', 'lenovo-ideapad-slim-3', '26 Aug 2025 12:21 PM'),
(13, 23327, 99166, 'iQOO 12 5G', 'iQOO_12_5G.jpeg', 1, '52999', 'iqoo-12-5g', '26 Aug 2025 12:21 PM'),
(14, 31447, 72230, 'Google Pixel 8 Pro', 'Google_Pixel_8_Pro.jpeg', 1, '89999', 'google-pixel-8-pro', '26 Aug 2025 01:06 PM'),
(15, 31447, 92966, 'HP Chromebook Premium', 'HP_Chromebook_Premium.jpg', 1, '29999', 'hp-chromebook-premium', '26 Aug 2025 01:06 PM'),
(16, 74123, 29099, 'DJI Action 2 Dual-Screen Combo', 'DJI_Action_2_Dual-Screen_Combo.jpeg', 2, '41999', 'dji-action-2-dual-screen-combo', '26 Aug 2025 01:07 PM'),
(17, 86328, 81300, 'Poco F6 Pro', 'Poco_F6_Pro.jpeg', 1, '38999', 'poco-f6-pro', '26 Aug 2025 01:20 PM'),
(18, 86328, 87909, 'GoPro HERO12', 'GoPro_HERO12.jpeg', 1, '49990', 'gopro-hero12', '26 Aug 2025 01:20 PM'),
(19, 86328, 16813, 'Samsung 8 kg 5-Star EcoBubble Fully-Automatic Top Load Washing Machine	', 'Samsung_5-Star_EcoBubble_Top_Load2.jpg', 1, '16990', 'samsung-8-kg-5-star-ecobubble-fully-automatic-top-load-washing-machine-', '26 Aug 2025 01:20 PM'),
(20, 45669, 50488, 'LG 260 L 3 Star Frost Free Double Door Refrigerator', 'LG_3_Star_Frost_Free_Double_Door_Refrigerator.jpg', 1, '27490', 'lg-260-l-3-star-frost-free-double-door-refrigerator', '26 Aug 2025 01:20 PM'),
(21, 84468, 80318, 'LG 6.5 kg 6-Motion Direct Drive Front Load Washing Machine', 'LG_6-Motion_Direct_Drive_Front_Load1.jpg', 1, '21990', 'lg-6-5-kg-6-motion-direct-drive-front-load-washing-machine', '26 Aug 2025 01:24 PM'),
(22, 97227, 51313, 'Xiaomi Android TV', 'Xiaomi_Android_TV.jpeg', 1, '34999', 'xiaomi-android-tv', '26 Aug 2025 01:24 PM'),
(23, 56248, 42621, 'LG 7 kg 5-Star Smart Inverter Top Load Washing Machine', 'LG_5-Star_Smart_Inverter_Top_Load.jpg', 1, '14990', 'lg-7-kg-5-star-smart-inverter-top-load-washing-machine', '26 Aug 2025 01:27 PM'),
(24, 62929, 63651, 'Lenovo Chromebook Plus 14', 'Lenovo_Chromebook_Plus_14.jpg', 2, '57999', 'lenovo-chromebook-plus-14', '26 Aug 2025 01:28 PM'),
(25, 92022, 75230, 'LG G5 OLED 4K Smart TV', 'LG_G5_OLED_4K_Smart_TV.jpeg', 1, '269999', 'lg-g5-oled-4k-smart-tv', '26 Aug 2025 01:34 PM'),
(26, 69335, 97999, 'DJI Osmo Action 4', 'DJI_Osmo_Action_4.jpeg', 1, '52999', 'dji-osmo-action-4', '27 Aug 2025 02:58 PM'),
(27, 78219, 97999, 'DJI Osmo Action 4', 'DJI_Osmo_Action_4.jpeg', 2, '52999', 'dji-osmo-action-4', '27 Aug 2025 03:15 PM'),
(28, 36816, 53800, 'Sony Bravia Android TV', 'Sony_Bravia_Android_TV.jpeg', 1, '47999', 'sony-bravia-android-tv', '27 Aug 2025 04:55 PM'),
(29, 85444, 65886, 'Samsung Galaxy S23 Ultra 5G', 'Samsung_Galaxy_S23_Ultra.jpeg', 1, '114999', 'samsung-galaxy-s23-ultra-5g', '27 Aug 2025 05:41 PM'),
(30, 98672, 74329, 'LG 190 L 4 Star Direct Cool Single Door Refrigerator', 'LG_4_Star_Direct_Cool_Single_Door_Refrigerator.jpg', 1, '16490', 'lg-190-l-4-star-direct-cool-single-door-refrigerator', '27 Aug 2025 05:53 PM'),
(31, 54638, 74329, 'LG 190 L 4 Star Direct Cool Single Door Refrigerator', 'LG_4_Star_Direct_Cool_Single_Door_Refrigerator.jpg', 1, '16490', 'lg-190-l-4-star-direct-cool-single-door-refrigerator', '27 Aug 2025 06:02 PM'),
(32, 20667, 97999, 'DJI Osmo Action 4', 'DJI_Osmo_Action_4.jpeg', 1, '52999', 'dji-osmo-action-4', '28 Aug 2025 04:06 PM'),
(33, 62438, 83886, 'HP 15s Intel i3 12th Gen', 'HP_15s_Intel_i3_12th_Gen.jpg', 1, '42999', 'hp-15s-intel-i3-12th-gen', '29 Aug 2025 01:59 PM'),
(34, 98436, 90022, 'Canon EOS Rebel T8i 850D', 'Canon_EOS_Rebel_T8i_850D.jpeg', 4, '80000', 'canon-eos-rebel-t8i-850d', '29 Aug 2025 02:32 PM'),
(35, 40280, 97224, 'Panasonic TH-43MX660DX 43″ 4K Smart TV', 'Panasonic_4K_Smart_TV.png', 1, '32499', 'panasonic-th-43mx660dx-43-4k-smart-tv', '29 Aug 2025 02:42 PM'),
(36, 83115, 91043, 'Lenovo IdeaPad Slim 3', 'IdeaPad_Slim_3.jpg', 1, '39999', 'lenovo-ideapad-slim-3', '02 Sep 2025 04:54 PM'),
(37, 51974, 92966, 'HP Chromebook Premium', 'HP_Chromebook_Premium.jpg', 1, '29999', 'hp-chromebook-premium', '02 Sep 2025 06:14 PM'),
(38, 51974, 20435, 'Panasonic 5-Star Drynamic Spin Automatic Top Load Washing Machine', 'Panasonic_5-Star_Drynamic_Spin_Top_Load1.jpg', 1, '15990', 'panasonic-5-star-drynamic-spin-automatic-top-load-washing-machine', '02 Sep 2025 06:14 PM'),
(39, 51974, 12182, 'Sony Handycam HDR-CX405', 'Sony_Handycam_HDR-CX405.jpeg', 1, '22990', 'sony-handycam-hdr-cx405', '02 Sep 2025 06:14 PM'),
(40, 68002, 83886, 'HP 15s Intel i3 12th Gen', 'HP_15s_Intel_i3_12th_Gen.jpg', 3, '42999', 'hp-15s-intel-i3-12th-gen', '06 Sep 2025 06:12 PM'),
(41, 35431, 97999, 'DJI Osmo Action 4', 'DJI_Osmo_Action_4.jpeg', 1, '52999', 'dji-osmo-action-4', '08 Sep 2025 04:21 PM'),
(42, 72389, 14970, 'Samsung Android TV', 'Samsung_Android_TV.jpeg', 1, '31999', 'samsung-android-tv', '10 Sep 2025 01:03 PM');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) NOT NULL,
  `pro_id` int(10) NOT NULL,
  `category_id` int(10) NOT NULL,
  `sub_category_id` int(10) NOT NULL,
  `pro_name` varchar(255) DEFAULT NULL,
  `brand` text DEFAULT NULL,
  `type` text DEFAULT NULL,
  `highlights` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `meta_title` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `meta_desc` text DEFAULT NULL,
  `pro_image` varchar(255) DEFAULT NULL,
  `gallery_image` text DEFAULT NULL,
  `stock` int(10) NOT NULL DEFAULT 0,
  `mrp` varchar(10) DEFAULT NULL,
  `selling_price` varchar(10) DEFAULT NULL,
  `sold` int(10) NOT NULL DEFAULT 0,
  `status` int(1) DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `added_on` varchar(50) DEFAULT NULL,
  `updated_on` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `pro_id`, `category_id`, `sub_category_id`, `pro_name`, `brand`, `type`, `highlights`, `description`, `meta_title`, `meta_keywords`, `meta_desc`, `pro_image`, `gallery_image`, `stock`, `mrp`, `selling_price`, `sold`, `status`, `slug`, `added_on`, `updated_on`) VALUES
(1, 65886, 1, 87034, 'Samsung Galaxy S23 Ultra 5G', 'Samsung', 'New', '200MP Camera, 12GB RAM, Snapdragon 8 Gen 2', 'Samsung Galaxy S23 Ultra with 6.8-inch AMOLED display, 5000mAh battery, 120Hz refresh rate, and S-Pen support. Premium design with IP68 rating.', 'Buy Samsung Galaxy S23 Ultra 5G Online at Best Price', 'Samsung Galaxy S23, S23 Ultra, 5G Phone, Samsung Android, flagship phone', 'Shop Samsung Galaxy S23 Ultra with 200MP camera, Snapdragon processor & long battery life at best price.', 'Samsung_Galaxy_S23_Ultra.jpeg', '[\"S23_Ultra_1.jpeg\",\"S23_Ultra_2.jpeg\",\"S23_Ultra_3.jpeg\"]', 24, '129999', '114999', 0, 1, 'samsung-galaxy-s23-ultra-5g', '01-08-2025', '14-08-2025'),
(4, 17742, 1, 87034, 'OnePlus 12 5G', 'OnePlus', '', '16GB RAM, 5400mAh Battery, Hasselblad Camera', 'Experience performance with OnePlus 12 featuring AMOLED display, Snapdragon 8 Gen 3 chipset, and 100W SuperVOOC charging.', 'OnePlus 12 5G - Performance Meets Elegance', 'OnePlus 12, Android Flagship, OnePlus 5G Phone', 'Buy OnePlus 12 5G with top-notch performance and Hasselblad-powered camera setup.', 'OnePlus_12_5G.jpeg', '[\"OP_12_1.jpeg\",\"OP_12_2.jpeg\",\"OP_12_3.jpeg\"]', 35, '69999', '64999', 0, 1, 'oneplus-12-5g', '01-08-2025', '14-08-2025'),
(5, 64594, 1, 87034, 'Xiaomi 13 Pro 5G', 'Xiaomi', '', 'Leica Camera, 12GB RAM, Curved Display', 'Xiaomi 13 Pro with Snapdragon 8 Gen 2, 120W fast charging, WQHD+ AMOLED display and flagship-grade camera system.', 'Xiaomi 13 Pro 5G with Leica Camera', 'Xiaomi 13 Pro, Android Mobile, Leica Camera', 'Shop Xiaomi 13 Pro for high-end performance and photography with Leica-powered camera.', 'Xiaomi_13_Pro_5G.jpeg', '[\"Xiaomi_13_1.jpeg\",\"Xiaomi_13_2.jpeg\",\"Xiaomi_13_3.jpeg\"]', 15, '79999', '72999', 0, 1, 'xiaomi-13-pro-5g', '01-08-2025', '14-08-2025'),
(6, 71337, 1, 87034, 'Realme GT 6 5G', 'Realme', 'Top seller', 'Snapdragon 8s Gen 3, 5500mAh Battery, 120Hz AMOLED', 'Realme GT 6 is packed with flagship-level specs at a mid-range price. Great for gaming and multimedia.', 'Realme GT 6 5G - Flagship Killer Phone', 'Realme GT 6, Android Phone, Gaming Mobile', 'Buy Realme GT 6 online with Snapdragon 8s Gen 3 and massive battery at an affordable price.', 'Realme_GT_6_5G.jpeg', '[\"R_GT_6_1.jpeg\",\"R_GT_6_2.jpeg\",\"R_GT_6_3.jpeg\"]', 25, '39999', '35999', 0, 1, 'realme-gt-6-5g', '01-08-2025', '14-08-2025'),
(7, 72230, 1, 87034, 'Google Pixel 8 Pro', 'Google', '', 'Google Tensor G3, AI Camera, Clean Android', 'Pixel 8 Pro offers top-class AI features, unmatched camera, and fastest Android updates with excellent design.', 'Google Pixel 8 Pro - Best AI Android Experience', 'Pixel 8 Pro, Google Pixel, Android AI Mobile', 'Buy Google Pixel 8 Pro with AI camera, stunning design and clean Android experience.', 'Google_Pixel_8_Pro.jpeg', '[\"Pix_8_Pro_1.jpeg\",\"Pix_8_Pro_2.jpeg\",\"Pix_8_Pro_3.jpeg\"]', 18, '99999', '89999', 0, 1, 'google-pixel-8-pro', '01-08-2025', '13-08-2025'),
(8, 79467, 1, 38851, 'iPhone 15 Pro Max', 'Apple', '', 'A17 Pro Chip, Titanium Body, 48MP Camera', 'Apple iPhone 15 Pro Max with 6.7-inch Super Retina XDR Display, 5x Telephoto Zoom, USB-C, and advanced performance with A17 Pro chip.', 'Buy Apple iPhone 15 Pro Max Online - Latest iPhone', 'iPhone 15 Pro Max, Apple iPhone, A17 Chip, iPhone USB-C', 'Purchase the new iPhone 15 Pro Max featuring A17 Pro chip, Titanium body and USB-C. Now available online at the best price.', 'iPhone_15_Pro_Max.jpeg', '[\"iPhone_15_Pro_1.jpeg\",\"iPhone_15_Pro_2.jpeg\",\"iPhone_15_Pro_3.jpeg\"]', 20, '159900', '149999', 0, 1, 'iphone-15-pro-max', '01-08-2025', '13-08-2025'),
(9, 80894, 1, 38851, 'iPhone 15', 'Apple', '', 'Dynamic Island, A16 Bionic Chip, 48MP Camera', 'iPhone 15 features Dynamic Island, advanced dual-camera setup, USB-C, and A16 chip. Sleek design and great performance.', 'Apple iPhone 15 - Dynamic Island & USB-C', 'iPhone 15, Apple USB-C iPhone, Dynamic Island', 'Buy iPhone 15 with stunning camera and A16 chip. Available in exciting new colors and design.', 'iPhone_15.jpeg', '[\"iPhone_15_1.jpeg\",\"iPhone_15_2.jpeg\",\"iPhone_15_3.jpeg\"]', 30, '79900', '74999', 0, 1, 'iphone-15', '01-08-2025', NULL),
(10, 67824, 1, 38851, 'iPhone 14', 'Apple', '', 'A15 Bionic Chip, 6.1” Display, Ceramic Shield', 'Apple iPhone 14 with 12MP dual camera, crash detection, improved battery life, and superfast 5G performance.', 'iPhone 14 - Fast, Safe and Beautiful', 'iPhone 14, Apple iPhone 14 Specs, Buy iPhone Online', 'Explore iPhone 14 with A15 chip and best-in-class safety features. Fast delivery and secure shopping.', 'iPhone_14.jpeg', '[\"iPhone_14_1.jpeg\",\"iPhone_14_2.jpeg\",\"iPhone_14_3.jpeg\"]', 25, '69900', '64999', 0, 1, 'iphone-14', '01-08-2025', NULL),
(11, 35790, 1, 38851, 'iPhone 13', 'Apple', 'Top seller', 'A15 Chip, 6.1” Super Retina XDR, Dual Camera', 'iPhone 13 offers superb performance and battery life. Packed with features and classic iPhone design.', 'Apple iPhone 13 - Value iPhone with Great Performance', 'iPhone 13, Apple iPhone Offers, Buy iPhone 13', 'Buy iPhone 13 at an affordable price. Long battery life and fast performance with A15 Bionic chip.', 'iPhone_13.jpeg', '[\"iPhone_13_1.jpeg\",\"iPhone_13_2.jpeg\",\"iPhone_13_3.jpeg\"]', 40, '59900', '54999', 0, 1, 'iphone-13', '01-08-2025', '13-08-2025'),
(12, 49639, 1, 38851, 'iPhone 16', 'Apple', 'Featured', 'A18 Bionic (3 nm), 48 MP Fusion camera, Action Button, Apple Intelligence, USB-C', '6.1 inch Super Retina XDR OLED display (up to 2,000 nits), aluminium frame, IP68 water resistance. Dual camera: 48 MP main + 12 MP ultrawide with macro. Includes Action Button for camera or flashlight control. ', 'Apple iPhone 16 – 6.1″ OLED, A18 Bionic, Action Button', 'iPhone 16, Apple iPhone 2024, A18 chip, 48 MP camera, Action Button', 'Buy iPhone 16 online—features 48 MP Fusion camera, A18 processor, Action Button & Apple Intelligence on iOS 18.', 'iPhone_16.jpeg', '[\"iPhone_16_1.jpeg\",\"iPhone_16_2.jpeg\",\"iPhone_16_3.jpeg\"]', 30, '79990', '74999', 0, 1, 'iphone-16', '01-08-2025', '13-08-2025'),
(13, 41199, 1, 64592, 'ASUS ROG Phone 8 Pro', 'ASUS', '', 'Snapdragon 8 Gen 3, 165Hz AMOLED, AirTriggers, 5500mAh battery', 'Specially designed for hardcore gaming with advanced cooling system, gaming triggers, AMOLED 165Hz display, and customizable RGB lighting. Perfect for competitive mobile gaming.', 'ASUS ROG Phone 8 Pro – Ultimate Gaming Beast', 'ROG Phone, ASUS Gaming Phone, Mobile Gaming, Snapdragon 8 Gen 3', 'Get the best gaming experience with ASUS ROG Phone 8 Pro – extreme performance, 165Hz display & pro-level controls.', 'ASUS_ROG_8_Pro.jpeg', '[\"ASUS_ROG_8_1.jpeg\",\"ASUS_ROG_8_2.jpeg\",\"ASUS_ROG_8_3.jpeg\"]', 18, '109999', '99999', 0, 1, 'asus-rog-phone-8-pro', '01-08-2025', NULL),
(14, 33805, 1, 64592, 'Nubia RedMagic 9 Pro', 'Nubia', '', '6.8\" AMOLED 120Hz, Snapdragon 8 Gen 3, Built-in Cooling Fan', 'A true gaming phone with RGB fan, touch shoulder triggers, Game Space UI, and long-lasting 6500mAh battery with fast charging.', ' Nubia RedMagic 9 Pro – Cooling Fan & Performance', 'RedMagic 9 Pro, Gaming Phone, Mobile Gamer, Shoulder Trigger', 'Buy RedMagic 9 Pro for best cooling, 120Hz display and performance. Built for battle royale lovers.', 'Nubia_RedMagic_9_Pro.jpeg', '[\"Nubia_9_1.jpeg\",\"Nubia_9_2.jpeg\",\"Nubia_9_3.jpeg\"]', 20, '74999', '69999', 0, 1, 'nubia-redmagic-9-pro', '01-08-2025', NULL),
(15, 99166, 1, 64592, 'iQOO 12 5G', 'iQOO', '', 'Snapdragon 8 Gen 3, 144Hz AMOLED, Vibration Triggers', 'Flagship-level phone with strong gaming performance, gaming-centric design, 120W fast charging and advanced touch response rate.', 'iQOO 12 – Gaming & Performance in One', 'iQOO 12, Gaming Phone, Snapdragon 8 Gen 3, 144Hz', 'Buy iQOO 12 with top-tier performance and gaming enhancements. A true flagship killer.', 'iQOO_12_5G.jpeg', '[\"iQOO_12_5G_1.jpeg\",\"iQOO_12_5G_2.jpeg\",\"iQOO_12_5G_3.jpeg\"]', 22, '57999', '52999', 0, 1, 'iqoo-12-5g', '01-08-2025', NULL),
(16, 81300, 1, 64592, 'Poco F6 Pro', 'Poco', '', 'Snapdragon 8 Gen 2, 120Hz AMOLED, LiquidCool 2.0', 'Affordable gaming smartphone with flagship-level chipset, AMOLED panel, and gaming-focused cooling system.', 'Poco F6 Pro – Budget Gaming Beast', 'Poco Gaming Phone, Poco F6, Snapdragon 8 Gen 2, LiquidCool', 'Play non-stop with Poco F6 Pro. Experience flagship gaming at half the price with Snapdragon 8 Gen 2.', 'Poco_F6_Pro.jpeg', '[\"Poco_F6_Pro_1.jpeg\",\"Poco_F6_Pro_2.jpeg\",\"Poco_F6_Pro_3.jpeg\"]', 30, '42999', '38999', 0, 1, 'poco-f6-pro', '01-08-2025', NULL),
(17, 43800, 1, 64592, 'Realme GT 7 Pro', 'Realme', '', 'Snapdragon 8 Elite, 6.78″ AMOLED 120 Hz, 7000 mAh battery, 150W fast charge, IP68', 'It features a very powerful Snapdragon8Elite SoC along with a 6.78″ AMOLED 120Hz screen and advanced features like Wi-Fi7, stereo speakers. The 7000mAh battery and 150W fast charging features are known for their excellent thermal performance.', 'Realme GT 7 Pro India – 150W & 7000 mAh Gaming Phone', 'Realme GT 7 Pro, Snapdragon 8 Elite, 7000 mAh, 120 Hz, Gaming Phone India', 'Buy Realme GT 7 Pro with Snapdragon 8 Elite, huge battery, 120 Hz AMOLED & fast charging in India.', 'Realme_GT_7_Pro.jpeg', '[\"Realme_GT_7_Pro_1.jpeg\",\"Realme_GT_7_Pro_2.jpeg\",\"Realme_GT_7_Pro_3.jpeg\"]', 20, '48999', '45999', 0, 1, 'realme-gt-7-pro', '01-08-2025', NULL),
(18, 55426, 2, 57543, 'Samsung Neo QLED 4K Smart TV', 'Samsung', 'New', 'Neo QLED Quantum Dot, Vision AI, 4K, 120 Hz', 'Samsung’s Vision AI-powered Neo QLED 4K television with glare-free screen, wide color gamut and premium brightness. Smart Tizen OS with AI upscaling.', 'Samsung Neo QLED 4K Smart TV with Vision AI', 'Samsung Neo QLED 4K, Vision AI TV, Smart TV India', 'Experience Samsung Neo QLED 4K Smart TV with Vision AI and 120 Hz refresh rate—smart visuals in India.', 'Samsung_Neo_QLED_Smart_TV.jpeg', '[\"Samsung_Neo_Smart_TV_3.jpeg\",\"Samsung_Neo_Smart_TV_1.jpeg\",\"Samsung_Neo_Smart_TV_2.jpeg\"]', 20, '89990', '84999', 0, 1, 'samsung-neo-qled-4k-smart-tv', '01-08-2025', '13-08-2025'),
(19, 23059, 2, 57543, 'Hisense U8QG 55\" QLED Android 4K Smart TV', 'Hisense', '', 'QLED, Full Array Dimming, 120 Hz, Dolby Vision & Atmos', 'Hisense’s award-winning U8QG delivers ultra-bright HDR performance, accurate colors, low input lag, and fluid performance ideal for 4K gaming and streaming.', 'Hisense U8QG 55″ QLED 4K Smart Google TV', 'Hisense U8QG, QLED 4K, gaming TV India, Google TV', 'Shop Hisense U8QG 55″ 4K QLED Smart TV with HDR, 120 Hz & low lag for immersive viewing.', 'Hisense_QLED_Android_4K_Smart_TV.jpg', '[\"Hisense_QLED_Smart_TV_1.jpg\",\"Hisense_QLED_Smart_TV_2.jpeg\",\"Hisense_QLED_Smart_TV_3.jpeg\"]', 20, '110000', '105000', 0, 1, 'hisense-u8qg-55-qled-android-4k-smart-tv', '01-08-2025', NULL),
(20, 75230, 2, 57543, 'LG G5 OLED 4K Smart TV', 'LG', '', 'OLED, Alpha11 Gen2, 165 Hz, Dolby Vision IQ, webOS', 'Premium OLED TV with ultra-deep blacks, faster refresh, real-time image optimization via Alpha11 Gen2 and immersive Dolby Vision IQ visuals.', 'LG G5 OLED 4K OLED Smart TV, 165 Hz & webOS', 'LG G5 OLED, OLED gaming TV, Dolby Vision IQ TV', 'LG G5 OLED 4K Smart TV with Alpha11 Gen2 processor, 165 Hz and premium picture quality.', 'LG_G5_OLED_4K_Smart_TV.jpeg', '[\"LG_Smart_TV_3.jpg\",\"LG_Smart_TV_2.jpg\",\"LG_Smart_TV_1.jpg\"]', 15, '280000', '269999', 0, 1, 'lg-g5-oled-4k-smart-tv', '01-08-2025', NULL),
(21, 97224, 2, 57543, 'Panasonic TH-43MX660DX 43″ 4K Smart TV', 'Panasonic ', 'Top seller', '4K UHD, Google TV, Dolby Audio', 'Panasonic’s compact 43″ Google TV offering great visuals with Dolby Audio support and slim bezel design. Excellent value in sub‑₹40k range.', 'Panasonic 43″ 4K Google TV – Dolby Audio & Android', 'Panasonic 43MX660DX, 4K Google TV, Smart TV India', 'Shop Panasonic 43MTV 4K Google TV with Dolby Audio—best compact Android TV under ₹40k.', 'Panasonic_4K_Smart_TV.png', '[\"Panasonic_Smart_TV_1.png\",\"Panasonic_Smart_TV_2.png\",\"Panasonic_Smart_TV_3.png\"]', 24, '35999', '32499', 1, 1, 'panasonic-th-43mx660dx-43-4k-smart-tv', '01-08-2025', '19-08-2025'),
(22, 58264, 2, 57543, 'TCL 4K Ultra HD Smart LED TV', 'TCL', 'Featured', '4K Ultra HD, Android TV, Google Assistant, HDR 10, 24W Speakers', 'TCL 43P615 delivers immersive 4K Ultra HD visuals with Android TV features including Google Play Store, built-in Chromecast, voice control with Google Assistant, HDR 10 support, and powerful 24W stereo speakers.', 'Buy TCL 43P615 4K Ultra HD Smart TV Online', 'TCL 43-inch TV, 4K Smart Android TV, TCL LED TV, HDR 10, TCL 43P615', 'Explore TCL 43P615 4K Ultra HD Smart Android TV with voice control, HDR 10, and immersive picture quality. Order online now.', 'TCL_4K_Ultra_HD_Smart_TV.jpeg', '[\"TCL_Smart_TV_1.jpeg\",\"TCL_Smart_TV_2.jpeg\",\"TCL_Smart_TV_3.jpeg\"]', 25, '36999', '29999', 0, 1, 'tcl-4k-ultra-hd-smart-led-tv', '01-08-2025', '13-08-2025'),
(23, 53699, 2, 84696, 'OnePlus Full HD Android TV', 'OnePlus', '', 'Full HD, Android TV, Dolby Audio, Bezel-less', '43\" Full HD display, Android TV 9.0, 20W Dolby Audio speakers, Google Assistant, Chromecast built-in.', 'Buy OnePlus 43Y1 Android TV Online', 'OnePlus TV, Android TV, Full HD TV, Smart TV', 'Shop OnePlus 43Y1 Android Smart TV with Full HD display and Dolby Audio.', 'OnePlus_Full_HD_Android_TV.jpeg', '[\"OnePlus_Full_HD_Android_TV_3.jpeg\",\"OnePlus_Full_HD_Android_TV_2.jpeg\",\"OnePlus_Full_HD_Android_TV_1.jpeg\"]', 30, '29999', '24999', 0, 1, 'oneplus-full-hd-android-tv', '01-08-2025', NULL),
(24, 53800, 2, 84696, 'Sony Bravia Android TV', 'Sony', '', '4K UHD, Google TV, X1 Processor, Alexa Support', '43\" 4K Ultra HD with Android TV, Sony X1 Processor, HDR, Google Assistant & Alexa compatible.', 'Sony Bravia 4K Android TV KD-43X74K', 'Sony Bravia TV, Android Smart TV, 4K Sony TV', 'Buy Sony Bravia 43-inch 4K Android TV with Alexa and Google TV.', 'Sony_Bravia_Android_TV.jpeg', '[\"Sony_Bravia_Android_TV_1.jpeg\",\"Sony_Bravia_Android_TV_2.jpeg\",\"Sony_Bravia_Android_TV_3.jpeg\"]', 20, '59999', '47999', 0, 1, 'sony-bravia-android-tv', '01-08-2025', NULL),
(25, 51313, 2, 84696, 'Xiaomi Android TV', 'Xiaomi', '', '4K HDR, Android 10, Dolby Vision, PatchWall', '4K Android Smart TV with Dolby Vision, HDR10+, PatchWall UI, and Google Assistant.', 'Buy Mi TV 5X 43-inch 4K Android TV', 'Mi Android TV, Xiaomi Smart TV, 4K TV', 'Mi TV 5X with Dolby Vision and Android 10 OS.', 'Xiaomi_Android_TV.jpeg', '[\"Xiaomi_Android_TV_1.jpeg\",\"Xiaomi_Android_TV_2.jpeg\",\"Xiaomi_Android_TV_3.jpeg\"]', 35, '44999', '34999', 0, 1, 'xiaomi-android-tv', '01-08-2025', NULL),
(26, 14970, 2, 84696, 'Samsung Android TV', 'Samsung ', '', '4K, Dolby Vision, Dolby Atmos, Android 10', '43\" 4K Smart Android TV with Dolby Vision, Dolby Atmos, Google Assistant and Voice Control.', 'Samsung 43-inch 4K Android TV', 'Samsung TV, Android TV, Dolby Vision TV', 'Samsung Smart TV with 4K resolution and Android OS.', 'Samsung_Android_TV.jpeg', '[\"Samsung_Android_TV_1.jpeg\",\"Samsung_Android_TV_2.jpeg\",\"Samsung_Android_TV_3.jpeg\"]', 27, '37999', '31999', 1, 1, 'samsung-android-tv', '01-08-2025', NULL),
(27, 27535, 2, 84696, 'Lg Android TV', 'LG', '', 'Android TV, Dolby Vision, HDR10, 30W Soundbar', 'Android TV with HDR10, Dolby Vision, DTS Studio Sound, and built-in 30W Soundbar.', 'Lg ZX Pro Android TV 43-inch ', 'Lg Android TV,  TV, Smart TV India', 'Lg ZX Pro with Android OS, Dolby Vision, and 30W Soundbar.', 'Lg_Android_TV.jpeg', '[\"Lg_Android_TV_1.jpeg\",\"Lg_Android_TV_2.jpeg\",\"Lg_Android_TV_3.jpeg\"]', 18, '39999', '33999', 0, 1, 'lg-android-tv', '01-08-2025', NULL),
(28, 70129, 2, 34762, 'Samsung Crystal 4K UHD TV', 'Samsung', '', 'Crystal Processor 4K, HDR, Voice Assistants', '43\" 4K UHD Smart TV with Crystal Processor 4K, HDR10+, and Bixby/Alexa/Google Assistant support.', 'Samsung 43-inch Crystal 4K UHD Smart TV', 'Samsung TV, 4K UHD TV, Smart TV 43-inch', 'Buy Samsung Crystal 4K UHD Smart TV with HDR10+ support and voice assistant integration.', 'Samsung_Crystal_4K_UHD.jpeg', '[\"Samsung_4K_UHD_1.jpeg\",\"Samsung_4K_UHD_2.jpeg\",\"Samsung_4K_UHD_3.jpeg\"]', 35, '42999', '35999', 0, 1, 'samsung-crystal-4k-uhd-tv', '01-08-2025', NULL),
(29, 19912, 2, 34762, 'Samsung The Frame 4K TV', 'Samsung', '', 'Art Mode, 4K QLED, Alexa Built-in', '4K UHD QLED display with Art Mode, customizable bezels, Quantum Processor 4K, and Alexa built-in.', 'Samsung The Frame 43\" 4K UHD QLED TV', 'Samsung The Frame, QLED TV, Smart TV, Art Mode', 'Samsung The Frame 4K UHD QLED Smart TV with art mode and Alexa.', 'Samsung_Frame_4K_TV.jpeg', '[\"Samsung_Frame_4K_TV_1.jpeg\",\"Samsung_Frame_4K_TV_2.jpeg\",\"Samsung_Frame_4K_TV_3.jpeg\"]', 18, '74999', '62999', 0, 1, 'samsung-the-frame-4k-tv', '01-08-2025', NULL),
(30, 15801, 2, 34762, 'LG UQ 4K UHD  TV', 'LG', 'New', 'AI Sound, WebOS, 4K Upscaling', '43-inch 4K UHD TV with α5 Gen5 AI Processor, ThinQ AI, and HDR10 Pro for immersive experience.', 'LG UQ7500 4K UHD Smart LED TV', 'LG Smart TV, 4K LG TV, WebOS TV', 'LG 4K UHD TV with AI Sound and Gen5 AI Processor.', 'LG_UQ_4K_UHD_TV.jpeg', '[\"LG_UQ_4K_UHD_T_2.jpeg\",\"LG_UQ_4K_UHD_TV_1.jpeg\",\"LG_UQ_4K_UHD_TV_3.jpeg\"]', 30, '44999', '37999', 0, 1, 'lg-uq-4k-uhd-tv', '01-08-2025', '13-08-2025'),
(31, 18949, 2, 34762, 'LG NanoCell 4K TV', 'LG', '', 'NanoCell Display, 4K HDR, AI Brightness', '43-inch NanoCell 4K TV with α5 Gen5 AI Processor, AI Brightness Control, and WebOS.', 'LG NanoCell 43-inch 4K UHD Smart TV', 'LG NanoCell, Smart TV, 4K LG TV', 'LG 4K UHD Smart NanoCell TV with HDR and AI-powered brightness.', 'LG_NanoCell_4K_TV.jpeg', '[\"LG_NanoCell_4K_TV_1.jpeg\",\"LG_NanoCell_4K_TV_2.jpeg\",\"LG_NanoCell_4K_TV_3.jpeg\"]', 22, '56999', '49999', 0, 1, 'lg-nanocell-4k-tv', '01-08-2025', NULL),
(32, 82064, 2, 34762, 'Xiaomi Mi 4K UHD TV', 'Xiaomi', '', 'Dolby Vision, HDR10+, 30W Speakers', '55\" 4K Smart TV with Android 10, Dolby Vision, HDR10+, PatchWall, and powerful 30W audio.', 'Xiaomi Mi TV 5X 55-inch 4K TV', 'Xiaomi 4K TV, Mi TV 55 inch, Android TV', 'Mi TV 5X with Dolby Vision, Android TV and PatchWall.', 'Xiaomi_Mi_4K_UHD_TV.jpeg', '[\"Xiaomi_Mi_4K_UHD_TV_1.jpeg\",\"Xiaomi_Mi_4K_UHD_TV_2.jpeg\",\"Xiaomi_Mi_4K_UHD_TV_3.jpeg\"]', 20, '54999', '44999', 0, 1, 'xiaomi-mi-4k-uhd-tv', '01-08-2025', '13-08-2025'),
(33, 51335, 3, 92936, 'ASUS ROG Zephyrus M16', 'ASUS', '', 'Intel i9 13th Gen, RTX 4080, Nebula Display', '16\" QHD display with 240Hz refresh rate, mini-LED, RTX 4080, for high-end creators and gamers.', 'Zephyrus M16 RTX 4080', 'Zephyrus M16, RTX 4080, i9 gaming laptop`', 'Premium gaming with top-end GPU, display, and cooling from ASUS.', 'ASUS_ROG_Zephyrus_M16.jpg', '[\"ASUS_ROG_M16_1.jpg\",\"ASUS_ROG_M16_2.jpg\",\"ASUS_ROG_M16_3.jpg\"]', 15, '279999', '254999', 0, 1, 'asus-rog-zephyrus-m16', '02-08-2025', '13-08-2025'),
(34, 36377, 3, 92936, 'Dell Alienware x14 R1', 'Dell', '', 'Intel i7 12th Gen, RTX 3050, 144Hz', 'Ultra-slim 14-inch gaming laptop with high-performance i7 processor, RTX 3050, and Alienware Command Center.', 'Alienware x14 Slim Gaming Laptop', 'Alienware, ultra-slim gaming, RTX laptop', 'Alienware x14 offers sleek performance with RTX graphics in a compact size.\r\n', 'Dell_Alienware_x14_R1.jpg', '[\"Dell_Alienware_x14_R1_2.jpg\",\"Dell_Alienware_x14_R1_1.jpg\",\"Dell_Alienware_x14_R1_3.jpg\"]', 10, '159999', '139999', 0, 1, 'dell-alienware-x14-r1', '02-08-2025', NULL),
(35, 54032, 3, 92936, 'Lenovo LOQ Gaming Laptop', 'Lenovo', '', 'AMD Ryzen 7 7840HS, RTX 4060, 144Hz', 'Latest gaming machine from Lenovo LOQ series featuring Ryzen 7, NVIDIA RTX 4060 and advanced cooling.', 'Lenovo LOQ Gaming Laptop with RTX 4060', 'Lenovo LOQ, Ryzen 7, RTX 4060', 'Lenovo LOQ 15APH8 delivers next-gen gaming with AMD Ryzen and RTX graphics.', 'Lenovo_LOQ_Gaming_Laptop.jpg', '[\"Lenovo_LOQ_Gaming_Laptop_1.jpg\",\"Lenovo_LOQ_Gaming_Laptop_2.jpg\",\"Lenovo_LOQ_Gaming_Laptop_3.jpg\"]', 13, '119999', '105999', 0, 1, 'lenovo-loq-gaming-laptop', '02-08-2025', NULL),
(36, 20114, 3, 92936, 'HP Pavilion Gaming 15', 'HP', '', 'AMD Ryzen 5, GTX 1650, Micro-edge Display', '15.6-inch Gaming Laptop with Ryzen 5 5600H, GTX 1650 graphics, and long battery life.', 'HP Pavilion GTX Gaming Laptop', 'HP Gaming Laptop, Ryzen Gaming', 'Pavilion Gaming laptop by HP with solid entry-level performance.', 'HP_Pavilion_Gaming_15.jpg', '[\"HP_Pavilion_Gaming_15_3.jpg\",\"HP_Pavilion_Gaming_15_2.jpg\",\"HP_Pavilion_Gaming_15_1.jpg\"]', 24, '71999', '63999', 0, 1, 'hp-pavilion-gaming-15', '02-08-2025', NULL),
(37, 90234, 3, 92936, 'ASUS TUF Dash F15', 'ASUS', '', 'Intel Core i5 12th Gen, RTX 3050', 'Slim and lightweight 15.6\" gaming laptop with 12th Gen i5, RTX 3050, and Thunderbolt 4.', 'ASUS Dash F15 Gaming', 'ASUS slim gaming laptop, RTX 3050, Dash series', 'High-performance in a slim body with the ASUS Dash F15.', 'ASUS_TUF_Dash_F15.jpg', '[\"ASUS_TUF_Dash_F15_1.jpg\",\"ASUS_TUF_Dash_F15_2.jpg\",\"ASUS_TUF_Dash_F15_3.jpg\"]', 22, '99999', '87999', 0, 1, 'asus-tuf-dash-f15', '02-08-2025', NULL),
(38, 91043, 3, 29858, 'Lenovo IdeaPad Slim 3', 'Lenovo', 'Top seller', '15.6\" FHD, i3-1115G4, 8GB RAM, 512GB SSD', 'Lightweight laptop ideal for students with fast SSD and smooth multitasking.', 'Lenovo Slim 3 i3 Laptop', 'Lenovo, Student laptop, Slim 3, i3 SSD', 'Budget-friendly Lenovo laptop for everyday study and use.', 'IdeaPad_Slim_3.jpg', '[\"Lenovo_IdeaPad_Slim_3_3.jpg\",\"Lenovo_IdeaPad_Slim_3_1.jpg\",\"IdeaPad_Slim_3_2.jpg\"]', 19, '45999', '39999', 1, 1, 'lenovo-ideapad-slim-3', '02-08-2025', '13-08-2025'),
(39, 50068, 3, 29858, 'Lenovo ThinkBook 15 G2 Intel i5 11th Gen', 'Lenovo', '', '15.6\" FHD, 8GB RAM, 512GB SSD, Fingerprint Sensor', 'Stylish and secure business-class laptop suitable for students.', 'Lenovo ThinkBook i5 Laptop', 'Lenovo i5 laptop, Student ThinkBook', 'Slim business-ready laptop great for education and home use.', 'Lenovo_ThinkBook_15_G2.jpg', '[\"Lenovo_ThinkBook_15_G2_1.jpg\",\"Lenovo_ThinkBook_15_G2_2.jpg\",\"Lenovo_ThinkBook_15_G2_3.jpg\"]', 10, '62999', '56999', 0, 1, 'lenovo-thinkbook-15-g2-intel-i5-11th-gen', '02-08-2025', NULL),
(40, 83886, 3, 29858, 'HP 15s Intel i3 12th Gen', 'HP', 'New', '15.6\" FHD, 8GB RAM, 512GB SSD, Windows 11', 'Fast and responsive laptop for online classes and projects.', 'HP 15s i3 12th Gen Student Laptop', 'HP 15s, i3 laptop, Student use', 'Simple, elegant and powerful for daily student needs.', 'HP_15s_Intel_i3_12th_Gen.jpg', '[\"HP_15s_Intel_i3_12th_Gen_1.jpg\",\"HP_15s_Intel_i3_12th_Gen_2.jpg\",\"HP_15s_Intel_i3_12th_Gen_3.jpg\"]', 21, '47999', '42999', 4, 1, 'hp-15s-intel-i3-12th-gen', '02-08-2025', '13-08-2025'),
(41, 39554, 3, 29858, 'Dell Inspiron 15 i3 12th Gen', 'Dell', '', '15.6\" FHD, 8GB RAM, 512GB SSD, Windows 11', 'Reliable Dell student laptop with great battery life.', 'Dell Inspiron i3 12th Gen Laptop', 'Dell student laptop, Inspiron i3', 'Daily computing tasks made smooth and simple.', 'Dell_Inspiron_15_i3_12th_Gen.jpg', '[\"Dell_Inspiron_15_i3_12th_Gen_1.jpg\",\"Dell_Inspiron_15_i3_12th_Gen_2.jpg\",\"Dell_Inspiron_15_i3_12th_Gen_3.jpg\"]', 15, '48999', '43999', 0, 1, 'dell-inspiron-15-i3-12th-gen', '02-08-2025', NULL),
(42, 61951, 3, 29858, 'ASUS VivoBook 15 Intel Core i3 12th Gen', 'ASUS', 'Featured', '15.6\" FHD, 8GB RAM, 512GB SSD', 'Perfect everyday student laptop with modern design and fast boot.', 'ASUS VivoBook i3 Student Laptop', 'ASUS VivoBook, i3, student laptop', 'Affordable ASUS laptop with all-round student performance.', 'ASUS_VivoBook_15_Intel_Core_i3_12th_Gen.jpg', '[\"ASUS_VivoBook_15_Intel_Core_i3_12th_Gen_1.jpg\",\"ASUS_VivoBook_15_Intel_Core_i3_12th_Gen_2.jpg\",\"ASUS_VivoBook_15_Intel_Core_i3_12th_Gen_3.jpg\"]', 17, '44999', '40999', 0, 1, 'asus-vivobook-15-intel-core-i3-12th-gen', '02-08-2025', '13-08-2025'),
(43, 63651, 3, 11511, 'Lenovo Chromebook Plus 14', 'Lenovo', '', 'MediaTek Kompanio Ultra 910, 14″ 1920×1200 OLED, 16 GB RAM, Dolby Atmos, Wi‑Fi 7', 'This Chromebook features Google AI capabilities, superb battery life (~17 hrs), quad Dolby Atmos speakers, lightweight form, and USB‑C charging.', 'Lenovo Chromebook Plus 14 – OLED, AI, Long Battery', 'Lenovo Chromebook Plus, MediaTek Kompanio Ultra 910, OLED Chromebook, Chrome OS', 'Lenovo Chromebook Plus 14 with AI features, OLED display and long battery life – perfect for students and productivity.', 'Lenovo_Chromebook_Plus_14.jpg', '[\"Lenovo_Chromebook_Plus_14_1.jpg\",\"Lenovo_Chromebook_Plus_14_2.jpg\",\"Lenovo_Chromebook_Plus_14_3.jpg\"]', 15, '61990', '57999', 0, 1, 'lenovo-chromebook-plus-14', '02-08-2025', NULL),
(44, 50828, 3, 11511, 'HP Chromebook 15', 'HP', '', 'Intel Celeron N4500, 15.6″ HD (1366×768), 4 GB RAM, 128 GB eMMC', 'Entry-level student Chromebook popular in India, around ₹20,990 for basic tasks and schooling.', 'HP Chromebook 15a 15.6″ – Budget Student Chromebook', 'HP Chromebook 15a, budget Chromebook, student use', 'Affordable HP Chromebook 15a with essential specs perfect for online classes and browsing.', 'HP_Chromebook_15.jpg', '[\"HP_Chromebook_15_1.jpg\",\"HP_Chromebook_15_2.jpg\",\"HP_Chromebook_15_3.jpg\"]', 30, '20990', '19499', 0, 1, 'hp-chromebook-15', '02-08-2025', NULL),
(45, 92966, 3, 11511, 'HP Chromebook Premium', 'HP', '', '15.6″ HD IPS, Intel Quad-Core N200, 4 GB RAM, 128 GB SSD, sleek design', 'Newer HP Chromebook “Premium” series with faster N200 chip, modern build, suited for productivity and education.', 'HP Chromebook Premium 15.6″ – Performance Student Chromebook', 'HP Chromebook Premium, Intel N200 Chromebook, 15.6″ ChromeOS', 'HP Chromebook Premium with quad-core N200 processor and elegant design for daily productivity.', 'HP_Chromebook_Premium.jpg', '[\"HP_Chromebook_Premium_1.jpg\",\"HP_Chromebook_Premium_2.jpg\",\"HP_Chromebook_Premium_3.jpg\"]', 13, '33499', '29999', 1, 1, 'hp-chromebook-premium', '02-08-2025', NULL),
(46, 49659, 3, 11511, 'Dell Chromebook 11', 'Dell', '', 'Intel Celeron N3060, 11.6″ HD (1366×768), 4 GB RAM, 16 GB eMMC, 2‑in‑1 optional', 'Lightweight and education‑oriented Dell Chromebook used in school settings', 'Dell Chromebook 11 (11.6″) – Compact Student Chromebook', 'Dell Chromebook 11, school Chromebook, ChromeOS 11-inch', 'Dell Chromebook 11 with compact form, designed for basic student use and cloud work.', 'Dell_Chromebook_11.jpg', '[\"Dell_Chromebook_11_1.jpg\",\"Dell_Chromebook_11_2.jpg\",\"Dell_Chromebook_11_3.jpg\"]', 22, '36506', '34999', 0, 1, 'dell-chromebook-11', '02-08-2025', NULL),
(47, 77144, 3, 11511, 'ASUS Chromebook CX14', 'ASUS', '', '14″ FHD IPS touchscreen, MIL‑STD‑810H durability, Intel Celeron N4500, 8 GB RAM, 64/128 GB eMMC', 'This aimed at students with rugged build, lay-flat hinge, Titan C security chip and 45W rapid charge.', 'ASUS Chromebook CX14 Touchscreen – Student Durability', 'ASUS Chromebook CX14, IPS touchscreen Chromebook, rugged Chromebook India', 'ASUS CX14 Chromebook with MIL‑STD durability, 14″ FHD display and ChromeOS – ideal for students.', 'ASUS_Chromebook_CX14.jpg', '[\"ASUS_Chromebook_CX14_1.jpg\",\"ASUS_Chromebook_CX14_2.jpg\",\"ASUS_Chromebook_CX14_3.jpg\"]', 30, '18990', '17999', 0, 1, 'asus-chromebook-cx14', '02-08-2025', NULL),
(48, 53127, 4, 22228, 'LG 1.5 Ton 5-Star AI Dual Inverter Split AC', 'LG', 'New', 'AI Convertible 6-in-1 Mode, HD Anti-Virus Filter, Ocean Black Protection, Low Noise', 'LG’s flagship inverter split AC with AI-powered cooling, Plasmaster Ionizer, and premium durability with Copper condenser and coastal protection.', 'LG 1.5 Ton 5-Star AI Dual Inverter Split AC', 'LG Dual Inverter AC, AI Cooling, 5-Star AC India', 'Shop LG 1.5 Ton AI Dual Inverter Split AC for fastest cooling, energy savings & air purification.', 'LG_AI_Dual_Inverter_Split_AC.jpg', '[\"LG_AI_Dual_Inverter_Split_AC_1.jpg\",\"LG_AI_Dual_Inverter_Split_AC_2.jpg\",\"LG_AI_Dual_Inverter_Split_AC_3.jpg\"]', 30, '46990', '43999', 0, 1, 'lg-1-5-ton-5-star-ai-dual-inverter-split-ac', '05-08-2025', '13-08-2025'),
(49, 89005, 4, 22228, 'Samsung AI Wind‑Free™ 1.5 Ton 3-Star AC', 'Samsung', '', 'Wind‑Free cooling, AI Auto & Welcome Cooling, SmartThings Wi‑Fi Control, Tri‑Care Filter', 'Samsung’s latest 2025 lineup using Wind‑Free micro-hole diffusion for soft cooling, AI‑based climate control, voice assistant compatibility, and remote SmartThings support.', 'Samsung 1.5 Ton AI Wind‑Free™ Split AC', 'Samsung Wind‑Free AC, AI Cooling AC, SmartThings AC', 'Explore Samsung AI Wind‑Free™ AC with smart cooling, antimicrobial filter & smart app control.', 'Samsung_AI_Wind‑Free™_1_5_Ton_3-Star_AC.jpg', '[\"Samsung_AI_Wind\\u2011Free\\u2122_1_5_Ton_3-Star_AC_1.jpg\",\"Samsung_AI_Wind\\u2011Free\\u2122_1_5_Ton_3-Star_AC_2.jpg\",\"Samsung_AI_Wind\\u2011Free\\u2122_1_5_Ton_3-Star_AC_3.jpg\"]', 22, '36490', '33999', 0, 1, 'samsung-ai-wind-free-1-5-ton-3-star-ac', '05-08-2025', NULL),
(50, 33087, 4, 22228, 'Blue Star IC518YNU 1.5 Ton 5 Star Inverter Split AC', 'Blue Star', 'Top seller', '5 Star Rating, Inverter, Turbo Cool, Anti-corrosive', 'Energy-efficient inverter AC with dust filter, turbo cooling, and durable copper condenser.', 'Blue Star 1.5 Ton 5 Star AC at Best Price', 'Blue Star AC, 1.5 Ton AC, 5 Star Inverter AC', 'Blue Star Inverter AC with low power usage and efficient performance.', 'Blue_Star1_5_Ton_5_Star_Inverter_Split_AC.jpg', '[\"Blue_Star_1_5_Ton_5_Star_Inverter_Split_AC_3.jpg\",\"Blue_Star1_5_Ton_5_Star_Inverter_Split_AC_1.jpg\",\"Blue_Star1_5_Ton_5_Star_Inverter_Split_AC_2.jpg\"]', 12, '45990', '39490', 0, 1, 'blue-star-ic518ynu-1-5-ton-5-star-inverter-split-ac', '05-08-2025', '13-08-2025'),
(51, 20532, 4, 22228, 'LG 1.5 Ton 4‑Star Wi‑Fi Inverter Split AC', 'LG', '', 'Wi‑Fi Smart Control, PM2.5 Filter, AI Inverter Tech, 7-in‑1 Convertible Modes', 'LG’s Wi‑Fi-enabled model with Mirage app support, eco-friendly and efficient cooling for mid‑range users.', 'LG 1.5 Ton 4‑Star Wi‑Fi Inverter AC', 'LG Wi‑Fi AC, PM2.5 Filter AC, Smart Inverter AC', 'LG 1.5 Ton Wi‑Fi AC with 4‑Star inverter, smart app control & air purification filter.', 'LG_1_5_Ton_4-Star_Wi‑Fi_Inverter_AC.jpg', '[\"LG_1_5_Ton_4-Star_Wi\\u2011Fi_Inverter_AC_1.jpg\",\"LG_1_5_Ton_4-Star_Wi\\u2011Fi_Inverter_AC_2.jpg\",\"LG_1_5_Ton_4-Star_Wi\\u2011Fi_Inverter_AC_3.jpg\"]', 28, '42999', '39999', 0, 1, 'lg-1-5-ton-4-star-wi-fi-inverter-split-ac', '05-08-2025', NULL),
(52, 43702, 4, 22228, 'Samsung 1 Ton 3-Star Digital Inverter Split AC', 'Samsung', 'Featured', 'Digital Inverter compressor, Convertible 5‑step modes, Copper condenser, 5-year warranty', 'Efficient cooling even at high temperatures (up to 58 °C), 100% copper, stabilizer-free operation, smart inverter & robust reliability.', 'Samsung 1 Ton Digital Inverter Split AC', 'Samsung 1 Ton AC, Inverter AC 3 Star, high ambient AC', 'Samsung 1 Ton inverter AC with convertible modes and high ambient performance.', 'Samsung_1_Ton_3-Star_Digital_Inverter_Split_AC.jpg', '[\"Samsung_1_Ton_3-Star_Digital_Inverter_Split_AC_1.jpg\",\"Samsung_1_Ton_3-Star_Digital_Inverter_Split_AC_2.jpg\",\"Samsung_1_Ton_3-Star_Digital_Inverter_Split_AC_3.jpg\"]', 30, '30490', '27999', 0, 1, 'samsung-1-ton-3-star-digital-inverter-split-ac', '05-08-2025', '13-08-2025'),
(53, 50488, 4, 42707, 'LG 260 L 3 Star Frost Free Double Door Refrigerator', 'LG', '', ' 260 L, Inverter Compressor, 3 Star, Auto Defrost', 'LG\'s 260L double door refrigerator with smart inverter compressor offers uniform cooling, energy savings, and smart diagnosis. Suitable for medium families.', 'Buy LG 260L 3 Star Double Door Refrigerator Online', 'LG Refrigerator, 260L Fridge, Inverter Fridge, LG Double Door', 'Get LG 260L 3 Star double door refrigerator with smart inverter compressor at best price online.', 'LG_3_Star_Frost_Free_Double_Door_Refrigerator.jpg', '[\"LG_3_Star_Frost_Free_Double_Door_Refrigerator_1.jpg\",\"LG_3_Star_Frost_Free_Double_Door_Refrigerator_2.jpg\",\"LG_3_Star_Frost_Free_Double_Door_Refrigerator_3.jpg\"]', 35, '30990', '27490', 0, 1, 'lg-260-l-3-star-frost-free-double-door-refrigerator', '05-08-2025', NULL),
(54, 74329, 4, 42707, 'LG 190 L 4 Star Direct Cool Single Door Refrigerator', 'LG', 'Top seller', '190 L, 4 Star, Direct Cool, Base Stand Drawer', 'Compact and energy-efficient refrigerator with powerful cooling and stylish design. Ideal for small families or bachelors.', 'LG 190L Single Door 4 Star Refrigerator with Base Drawer', 'LG 190L fridge, single door refrigerator, LG 4 star refrigerator', 'Buy LG 190L Direct Cool single door refrigerator with stylish base drawer and 4 Star rating.', 'LG_4_Star_Direct_Cool_Single_Door_Refrigerator.jpg', '[\"LG_4_Star_Direct_Cool_Single_Door_Refrigerator_1.jpeg\",\"LG_4_Star_Direct_Cool_Single_Door_Refrigerator_2.jpeg\",\"LG_4_Star_Direct_Cool_Single_Door_Refrigerator_3.jpeg\"]', 48, '18990', '16490', 1, 1, 'lg-190-l-4-star-direct-cool-single-door-refrigerator', '05-08-2025', '13-08-2025'),
(55, 36376, 4, 42707, 'Samsung 253 L 3 Star Inverter Frost-Free Double Door Refrigerator', 'Samsung', 'Featured', '253 L, Digital Inverter, 3 Star, Convertible Freezer', 'Efficient refrigerator with digital inverter compressor and convertible freezer for flexible storage.', 'Buy Samsung 253L 3 Star Convertible Double Door Refrigerator', 'Samsung 253L, double door fridge, convertible refrigerator', 'Samsung 253L refrigerator with convertible freezer and inverter compressor.', 'Samsung_3_Star_Inverter_Frost-Free_Double_Door_Refrigerator.jpg', '[\"Samsung_3_Star_Inverter_Frost-Free_Double_Door_Refrigerator_1.jpg\",\"Samsung_3_Star_Inverter_Frost-Free_Double_Door_Refrigerator_2.jpeg\",\"Samsung_3_Star_Inverter_Frost-Free_Double_Door_Refrigerator_3.jpeg\"]', 40, '31990', '27990', 0, 1, 'samsung-253-l-3-star-inverter-frost-free-double-door-refrigerator', '05-08-2025', '13-08-2025'),
(56, 79242, 4, 42707, 'Samsung 700 L Inverter Frost-Free Side-by-Side Refrigerator', 'Samsung', '', '700 L, Side-by-Side, Twin Cooling Plus, LED Display', 'High-capacity side-by-side refrigerator with twin cooling technology and sleek design.', 'Samsung 700L Side-by-Side Inverter Refrigerator', 'Samsung 700L fridge, side-by-side refrigerator, smart cooling', 'Buy Samsung 700L side-by-side inverter refrigerator with twin cooling and elegant LED panel.', 'Samsung_Inverter_Frost-Free_Side-by-Side_Refrigerator.jpg', '[\"Samsung_Inverter_Frost-Free_Side-by-Side_Refrigerator_1.jpg\",\"Samsung_Inverter_Frost-Free_Side-by-Side_Refrigerator_2.jpg\",\"Samsung_Inverter_Frost-Free_Side-by-Side_Refrigerator_3.jpg\"]', 15, '99990', '89990', 0, 1, 'samsung-700-l-inverter-frost-free-side-by-side-refrigerator', '05-08-2025', NULL),
(57, 41592, 4, 42707, 'Whirlpool5 Star Inverter Direct Cool Single Door Refrigerator', 'Whirlpool', 'New', '190 L, 5 Star, Insulated Capillary Tech, Honeycomb Lock', 'Energy efficient single door refrigerator with fast ice-making and long-lasting cooling.', 'Whirlpool 190L 5 Star Single Door Refrigerator', 'Whirlpool 190L, direct cool fridge, 5 Star', 'Whirlpool 190L single door fridge with 5 Star rating and insulated cooling technology.', 'Whirlpool_5_Star_Inverter_Direct_Cool_Single_Door_Refrigerator.jpg', '[\"Whirlpool_5_Star_Inverter_Direct_Cool_Single_Door_Refrigerator_3.jpg\",\"Whirlpool_5_Star_Inverter_Direct_Cool_Single_Door_Refrigerator_2.jpg\",\"Whirlpool_5_Star_Inverter_Direct_Cool_Single_Door_Refrigerator_1.jpg\"]', 42, '17990', '15990', 0, 1, 'whirlpool5-star-inverter-direct-cool-single-door-refrigerator', '05-08-2025', '17-08-2025'),
(64, 42621, 4, 35961, 'LG 7 kg 5-Star Smart Inverter Top Load Washing Machine', 'LG', 'Top seller', 'Smart Inverter Motor, TurboDrum, Auto Pre-wash, Smart Diagnosis', '7 kg capacity top loader with energy-saving inverter, stainless steel drum, LED display, and Auto Pre-wash feature.', 'LG 7 kg 5 Star Smart Inverter Top Load Washer', 'LG top load washer, smart inverter washing machine India', 'Shop LG 7 kg Smart Inverter top load washing machine with TurboDrum and LED display at best price.', 'LG_5-Star_Smart_Inverter_Top_Load.jpg', '[\"LG_5-Star_Smart_Inverter_Top_Load_1.jpg\",\"LG_5-Star_Smart_Inverter_Top_Load_2.jpg\",\"LG_5-Star_Smart_Inverter_Top_Load_3.jpg\"]', 30, '17990', '14990', 0, 1, 'lg-7-kg-5-star-smart-inverter-top-load-washing-machine', '11-08-2025', '13-08-2025'),
(65, 80318, 4, 35961, 'LG 6.5 kg 6-Motion Direct Drive Front Load Washing Machine', 'LG', '', '6-Motion DD, Spa Steam, Smart Diagnosis, Leather Touch Panel', ' Front-load model with steam wash, multiple wash motions for gentle yet effective cleaning, smart smart diagnosis, and low vibration.', 'LG 6.5 kg Front Load Washing Machine - 6 Motion DD', 'LG front load, direct drive washing machine India', 'Shop LG 6.5 kg front load washer with Spa Steam and 6 motion direct drive technology.', 'LG_6-Motion_Direct_Drive_Front_Load1.jpg', '[\"LG_6-Motion_Direct_Drive_Front_Load_1.jpg\",\"LG_6-Motion_Direct_Drive_Front_Load_2.jpg\",\"LG_6-Motion_Direct_Drive_Front_Load_3.jpg\"]', 18, '24990', '21990', 0, 1, 'lg-6-5-kg-6-motion-direct-drive-front-load-washing-machine', '11-08-2025', NULL),
(66, 16813, 4, 35961, 'Samsung 8 kg 5-Star EcoBubble Fully-Automatic Top Load Washing Machine	', 'Samsung', '', 'EcoBubble Technology, Digital Inverter Motor, Soft Close Lid', ' Efficient performance and fabric care with powerful bubbles that dissolve detergent quickly even in cold water.', 'Samsung 8 kg 5-Star EcoBubble Top Load Washer', 'Samsung EcoBubble washer, inverter top load washing machine India', 'Samsung 8 kg EcoBubble top load washer with inverter motor and soft closing lid.', 'Samsung_5-Star_EcoBubble_Top_Load2.jpg', '[\"Samsung_5-Star_EcoBubble_Top_Load_1.jpg\",\"Samsung_5-Star_EcoBubble_Top_Load_2.jpg\",\"Samsung_5-Star_EcoBubble_Top_Load_3.jpg\"]', 30, '19990', '16990', 0, 1, 'samsung-8-kg-5-star-ecobubble-fully-automatic-top-load-washing-machine-', '11-08-2025', NULL),
(67, 20435, 4, 35961, 'Panasonic 5-Star Drynamic Spin Automatic Top Load Washing Machine', 'Panasonic', 'New', 'Drynamic Spin, StainMaster, Built-in Heater, MirAIe App', 'Equipped with Japanese stain removal tech, water-saving features, built-in heater, and app-based smart control.', 'Panasonic 7 kg Drynamic Spin Top Load Washer', 'Panasonic top load washer, StainMaster washing machine India', 'Panasonic 7 kg Drynamic Spin washing machine with built-in heater and smart features.', 'Panasonic_5-Star_Drynamic_Spin_Top_Load1.jpg', '[\"Panasonic_5-Star_Drynamic_Spin_Top_Load_1.jpg\",\"Panasonic_5-Star_Drynamic_Spin_Top_Load_2.jpg\",\"Panasonic_5-Star_Drynamic_Spin_Top_Load_3.jpg\"]', 21, '18490', '15990', 1, 1, 'panasonic-5-star-drynamic-spin-automatic-top-load-washing-machine', '11-08-2025', '13-08-2025'),
(68, 20268, 4, 35961, 'Panasonic 5.5 kg Fully Automatic Front Load Washing Machine', 'Panasonic', 'Featured', 'Tumble Wash, Steam Care, Drynamic Spin', 'Front-load unit offering gentle tumble wash, steam sanitizing, and efficient spin drying.', 'Panasonic 5.5 kg Front Load Washing Machine', 'Panasonic front load washer, 5.5 kg washing machine', 'Buy Panasonic 5.5 kg front load washer with steam care and efficient tumble wash.', 'Panasonic_Fully_Automatic_Front_Load_Washing_Machine.jpeg', '[\"Panasonic_Fully_Automatic_Front_Load_Washing_Machine_1.jpeg\",\"Panasonic_Fully_Automatic_Front_Load_Washing_Machine_2.jpeg\",\"Panasonic_Fully_Automatic_Front_Load_Washing_Machine_3.jpeg\"]', 12, '25500', '21990', 0, 1, 'panasonic-5-5-kg-fully-automatic-front-load-washing-machine', '11-08-2025', '13-08-2025'),
(69, 63949, 5, 81410, 'Canon EOS 90D', 'Canon', 'New', '32.5 MP APS-C CMOS, DIGIC 8, 4K30p & Full HD 120p, 10 fps AF-C burst, Vari-angle touchscreen', 'Versatile enthusiast DSLR delivering high-res stills, uncropped 4K video, fast burst speed, Dual-Pixel AF, Wi-Fi & Bluetooth.', 'Canon EOS 90D – High-Res APS-C DSLR with 4K Video', 'Canon EOS 90D, APS-C DSLR, 4K DSLR, Canon 90D camera', 'Shop Canon EOS 90D DSLR with 32.5 MP sensor, uncropped 4K video, fast burst, touchscreen—ideal for enthusiasts.', 'Canon_EOS_90D.jpeg', '[\"Canon_EOS_90D_1.jpeg\",\"Canon_EOS_90D_2.jpeg\",\"Canon_EOS_90D_3.jpeg\"]', 10, '130000', '115000', 0, 1, 'canon-eos-90d', '11-08-2025', '13-08-2025'),
(70, 90022, 5, 81410, 'Canon EOS Rebel T8i 850D', 'Canon', '', '24.1 MP APS-C CMOS, 4K video, Eye-AF, Vari-angle touchscreen', 'Entry-level DSLR offering 4K video, intuitive touchscreen, and strong AF—perfect for beginner creators.', 'Canon EOS Rebel T8i – Intro DSLR with 4K Video', 'Canon Rebel T8i, 850D, APS-C DSLR, beginner camera', 'Buy Canon EOS Rebel T8i with 24 MP sensor, eye-detect AF, and 4K video—ideal beginner DSLR.', 'Canon_EOS_Rebel_T8i_850D.jpeg', '[\"Canon_EOS_Rebel_T8i_850D_1.jpeg\",\"Canon_EOS_Rebel_T8i_850D_2.jpeg\",\"Canon_EOS_Rebel_T8i_850D_3.jpeg\"]', 8, '95000', '80000', 4, 1, 'canon-eos-rebel-t8i-850d', '11-08-2025', NULL),
(71, 28212, 5, 81410, 'Nikon D7500', 'Nikon', '', '20.9 MP APS-C CMOS, EXPEED 5, 4K UHD, 8 fps, 51-point AF, Tilting Touchscreen', 'Balanced DSLR combining pro-level speed, 4K video, robust body, and long battery.', 'Nikon D7500 – Enthusiast DSLR with 4K and 8 fps Burst', 'Nikon D7500, APS-C DSLR, 4K Nikon, fast burst camera', 'Nikon D7500 with 20.9 MP sensor, 8 fps continuous shooting, 4K video, and advanced AF.', 'Nikon_D7500.jpeg', '[\"Nikon_D7500_1.jpeg\",\"Nikon_D7500_2.jpeg\",\"Nikon_D7500_3.jpeg\"]', 11, '95000', '85000', 0, 1, 'nikon-d7500', '11-08-2025', '28-08-2025'),
(72, 86701, 5, 81410, 'Nikon D780', 'Nikon', '', '24.5 MP Full-Frame CMOS, 7 fps, 4K video, Hybrid AF, Dual SD slots', 'Hybrid full-frame DSLR offering mirrorless-style live view performance, great for both photos and video creators.', 'Nikon D780 – Hybrid Full-Frame DSLR for Still & Video', 'Nikon D780, full-frame DSLR, mirrorless live view', 'Buy Nikon D780 featuring 24 MP sensor, 4K video, live-view hybrid autofocus, and dual card slots.', 'Nikon_D780.jpeg', '[\"Nikon_D780_1.jpeg\",\"Nikon_D780_2.jpeg\",\"Nikon_D780_3.jpeg\"]', 14, '220000', '190000', 0, 1, 'nikon-d780', '11-08-2025', NULL),
(73, 57612, 5, 81410, 'Pentax K-1 Mark II', 'Pentax', '', '36.4 MP Full-Frame CMOS, Pixel Shift, Weather-sealed, Astrotracer', 'Full-frame powerhouse with ultra-high resolution and astro capabilities in a robust body—great for landscape and night photography.', 'Pentax K-1 Mark II – Full-Frame DSLR with Astrotracer', 'Pentax K-1 II, full-frame Pentax, Pixel Shift DSLR', 'Buy Pentax K-1 Mark II with 36 MP sensor, Astrotracer, and durable weather-sealed body.', 'Pentax_K-1_Mark_II.jpeg', '[\"Pentax_K-1_Mark_II_1.jpeg\",\"Pentax_K-1_Mark_II_2.jpeg\",\"Pentax_K-1_Mark_II_3.jpeg\"]', 12, '230000', '195000', 0, 1, 'pentax-k-1-mark-ii', '11-08-2025', NULL),
(74, 87909, 5, 99689, 'GoPro HERO12', 'GoPro', 'New', '5.3K60 Ultra HD video, HyperSmooth 6.0 stabilization, Waterproof up to 33ft, Front and rear LCD screens', 'GoPro HERO12 Black offers cinematic 5.3K video with the latest HyperSmooth 6.0 stabilization for professional action shots, even in extreme conditions.', 'GoPro HERO12 Black – 5.3K Waterproof Action Camera', 'GoPro, HERO12, action camera, waterproof, 5.3K, stabilization', 'GoPro HERO12 Black – premium action camera with 5.3K video, HyperSmooth 6.0 stabilization, and waterproof design.', 'GoPro_HERO12.jpeg', '[\"GoPro_HERO12_1.jpeg\",\"GoPro_HERO12_2.jpeg\",\"GoPro_HERO12_3.jpeg\"]', 10, '54990', '49990', 0, 1, 'gopro-hero12', '12-08-2025', '17-08-2025'),
(75, 87029, 5, 99689, 'GoPro MAX 360', 'GoPro', '', '360° video capture, Max HyperSmooth, Waterproof 16ft, PowerPano', 'Shoot immersive 360° videos and stunning panoramic shots with unmatched stabilization.', 'GoPro MAX – 360° Action Camera', 'GoPro, MAX, 360 camera, panoramic, action', 'GoPro MAX captures immersive 360° video with Max HyperSmooth stabilization.', 'GoPro_MAX_360.jpeg', '[\"GoPro_MAX_360_1.jpeg\",\"GoPro_MAX_360_2.jpeg\",\"GoPro_MAX_360_3.jpeg\"]', 12, '55990', '50490', 0, 1, 'gopro-max-360', '12-08-2025', '13-08-2025'),
(76, 97999, 5, 99689, 'DJI Osmo Action 4', 'DJI', '', '1/1.3-inch sensor, 4K/120fps recording, 155° ultra-wide FOV, 10-bit color depth, waterproof up to 18m.', 'Designed for extreme sports and underwater shooting, offering crisp, detailed videos and advanced stabilization.', 'DJI Osmo Action 4 – 4K 120fps Action Camera', 'DJI Osmo Action 4, 4K Action Camera, Waterproof Camera, Adventure Camera', 'Capture adventures in stunning 4K/120fps with DJI Osmo Action 4. Waterproof, ultra-wide view, and robust stabilization.', 'DJI_Osmo_Action_4.jpeg', '[\"DJI_Osmo_Action_4_1.jpeg\",\"DJI_Osmo_Action_4_2.jpeg\",\"DJI_Osmo_Action_4_3.jpeg\"]', 13, '54999', '52999', 2, 1, 'dji-osmo-action-4', '12-08-2025', NULL),
(77, 22879, 5, 99689, 'DJI Osmo Pocket 3', 'DJI', 'Top seller', '1-inch CMOS sensor, 4K/120fps, 3-axis mechanical gimbal stabilization, Compact design.', 'A pocket-sized camera with cinematic video quality and gimbal stabilization, ideal for vloggers and travelers.', 'DJI Osmo Pocket 3 – 4K Gimbal Camera', 'DJI Osmo Pocket 3, Gimbal Camera, Pocket Camera, 4K Stabilized Camera', 'Create cinematic videos with DJI Osmo Pocket 3, featuring a 1-inch sensor, gimbal stabilization, and 4K/120fps.', 'DJI_Osmo_Pocket_3.jpeg', '[\"DJI_Osmo_Pocket_3_1.jpeg\",\"DJI_Osmo_Pocket_3_2.jpeg\",\"DJI_Osmo_Pocket_3_3.jpeg\"]', 10, '58999', '56999', 0, 1, 'dji-osmo-pocket-3', '12-08-2025', '13-08-2025'),
(78, 29099, 5, 99689, 'DJI Action 2 Dual-Screen Combo', 'DJI', 'Featured', '4K/120fps, Magnetic modular design, Dual OLED touchscreens, HorizonSteady.', 'Versatile and compact with swappable modules for vlogging and action shooting.', 'DJI Action 2 Dual-Screen Combo – Modular 4K Action Camera', 'DJI Action 2, Dual-Screen Action Camera, Modular Camera, Vlogging Camera', 'Experience a modular 4K action camera with dual touchscreens and magnetic design – DJI Action 2 Dual-Screen Combo.', 'DJI_Action_2_Dual-Screen_Combo.jpeg', '[\"DJI_Action_2_Dual-Screen_Combo_1.jpeg\",\"DJI_Action_2_Dual-Screen_Combo_2.jpeg\",\"DJI_Action_2_Dual-Screen_Combo_3.jpeg\"]', 16, '44999', '41999', 0, 1, 'dji-action-2-dual-screen-combo', '12-08-2025', '13-08-2025'),
(79, 74297, 5, 76847, 'Canon VIXIA HF R800', 'Canon', 'New', 'Full HD 1080p recording, 57x advanced zoom, lightweight', 'A compact and lightweight camcorder with 57x advanced zoom, ideal for family videos and travel vlogging', 'Canon VIXIA HF R800 Full HD Handycam', 'Canon, Handycam, VIXIA HF R800, Full HD camcorder, 57x zoom', 'Canon VIXIA HF R800 offers Full HD video recording with 57x zoom, perfect for travel and everyday use.', 'Canon_VIXIA_HF_R800.jpeg', '[\"Canon_VIXIA_HF_R800_1.jpeg\",\"Canon_VIXIA_HF_R800_2.jpeg\",\"Canon_VIXIA_HF_R800_3.jpeg\"]', 18, '29999', '27499', 0, 1, 'canon-vixia-hf-r800', '12-08-2025', '13-08-2025'),
(80, 45018, 5, 76847, 'Canon VIXIA HF G50', 'Canon', '', '4K UHD recording, 20x optical zoom, image stabilization', 'Capture professional-quality 4K video with powerful zoom and advanced stabilization.', 'Canon VIXIA HF G50 4K Handycam', 'Canon VIXIA HF G50, 4K camcorder, image stabilization', 'Canon VIXIA HF G50 delivers stunning 4K UHD video with excellent zoom and stability.', 'Canon_VIXIA_HF_G50.jpeg', '[\"Canon_VIXIA_HF_G50_1.jpeg\",\"Canon_VIXIA_HF_G50_2.jpeg\",\"Canon_VIXIA_HF_G50_3.jpeg\"]', 19, '80000', '75000', 0, 1, 'canon-vixia-hf-g50', '12-08-2025', NULL),
(81, 12182, 5, 76847, 'Sony Handycam HDR-CX405', 'Sony', '', 'Full HD recording, 30x optical zoom, SteadyShot image stabilization.', 'Affordable Handycam for everyday shooting with powerful zoom and clear images.', 'Sony HDR-CX405 - Full HD Handycam', 'Sony Handycam, CX405, Full HD camcorder', 'Buy Sony HDR-CX405 Handycam with Full HD recording and 30x zoom.', 'Sony_Handycam_HDR-CX405.jpeg', '[\"Sony_Handycam_HDR-CX405_1.jpeg\",\"Sony_Handycam_HDR-CX405_2.jpeg\",\"Sony_Handycam_HDR-CX405_3.jpeg\"]', 13, '24990', '22990', 1, 1, 'sony-handycam-hdr-cx405', '12-08-2025', NULL),
(82, 19638, 5, 76847, 'Sony Handycam 4K', 'Sony', '', '4K Ultra HD recording, 1.0” Exmor R CMOS Sensor, manual controls.', 'Semi-pro camcorder with 4K quality and manual customization for creators.', 'Sony 4K Handycam', 'Sony Handycam, 4K camcorder', 'Capture stunning 4K video with Sony 4K Handycam for professional results.', 'Sony_Handycam_4K.jpeg', '[\"Sony_Handycam_4K_1.jpeg\",\"Sony_Handycam_4K_2.jpeg\",\"Sony_Handycam_4K_3.jpeg\"]', 15, '119990', '109990', 0, 1, 'sony-handycam-4k', '12-08-2025', NULL),
(83, 76753, 5, 76847, 'Sony Handycam FDR-AX43', 'Sony', 'Featured', '4K Ultra HD Recording, Balanced Optical SteadyShot, 20x Optical Zoom, ZEISS Lens.', 'The FDR-AX43 delivers professional-grade 4K video in a compact, portable form with outstanding stability and ZEISS optics.', 'Sony FDR-AX43 4K Handycam with ZEISS Lens', 'Sony FDR-AX43, 4K Handycam, ZEISS Lens, Optical Zoom, SteadyShot', 'Record crystal-clear 4K videos with Sony FDR-AX43 Handycam, featuring ZEISS optics and advanced stabilization.', 'Sony_Handycam_FDR-AX43.jpeg', '[\"Sony_Handycam_FDR-AX43_1.jpeg\",\"Sony_Handycam_FDR-AX43_2.jpeg\",\"Sony_Handycam_FDR-AX43_3.jpeg\"]', 12, '78990', '72999', 0, 1, 'sony-handycam-fdr-ax43', '12-08-2025', '13-08-2025');

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(10) DEFAULT NULL,
  `user_id` int(10) DEFAULT NULL,
  `rating` int(1) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  `added_on` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `product_id`, `user_id`, `rating`, `message`, `status`, `added_on`) VALUES
(1, 76, 20033, 4, 'Excellent product! Works perfectly and battery lasts long.', 1, '02-09-2025'),
(2, 1, 33851, 4, 'Very good quality but a bit expensive.', 1, '02-09-2025'),
(3, 64, 98733, 2, 'Average performance, expected better for the price.', 1, '02-09-2025'),
(4, 15, 96202, 5, 'Absolutely love it! Highly recommend to everyone.', 1, '02-09-2025'),
(5, 38, 98733, 5, 'Good value for money. Delivery was fast.', 1, '02-09-2025'),
(6, 6, 79281, 2, 'Not satisfied. Device heats up quickly.', 1, '02-09-2025'),
(7, 18, 96202, 5, 'Fantastic sound quality and easy to use.', 1, '02-09-2025'),
(8, 57, 81656, 3, 'It’s okay. Some features are missing.', 1, '02-09-2025'),
(9, 49, 73001, 4, 'Good product overall. Packaging was neat.', 1, '02-09-2025'),
(10, 7, 76453, 5, 'Exceeded my expectations! Will buy again.', 1, '02-09-2025'),
(11, 21, 18334, 2, 'awesome product', 1, '06-09-2025');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int(10) NOT NULL,
  `cat_id` int(10) DEFAULT NULL,
  `sub_cat_id` int(10) DEFAULT NULL,
  `sub_cat_name` varchar(255) DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  `added_on` varchar(50) DEFAULT NULL,
  `updated_on` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `cat_id`, `sub_cat_id`, `sub_cat_name`, `slug`, `status`, `added_on`, `updated_on`) VALUES
(1, 1, 87034, 'Android Phones', 'android-phones', 1, '31-07-2025', NULL),
(2, 1, 38851, 'iPhones', 'iphones', 1, '31-07-2025', NULL),
(3, 1, 64592, 'Gaming Phones', 'gaming-phones', 1, '31-07-2025', NULL),
(4, 2, 57543, 'Smart TVs', 'smart-tvs', 1, '31-07-2025', NULL),
(5, 2, 84696, 'Android TVs', 'android-tvs', 1, '31-07-2025', '11-08-2025'),
(6, 2, 34762, '4K Ultra HD TVs', '4k-ultra-hd-tvs', 1, '31-07-2025', NULL),
(7, 3, 92936, 'Gaming Laptops', 'gaming-laptops', 1, '31-07-2025', NULL),
(8, 3, 29858, 'Student Laptops', 'student-laptops', 1, '31-07-2025', '11-08-2025'),
(9, 3, 11511, 'Chromebooks', 'chromebooks', 1, '31-07-2025', NULL),
(10, 4, 22228, 'Air Conditioners', 'air-conditioners', 1, '31-07-2025', NULL),
(11, 4, 42707, 'Refrigerators', 'refrigerators', 1, '31-07-2025', NULL),
(12, 4, 35961, 'Washing Machines', 'washing-machines', 1, '31-07-2025', NULL),
(13, 5, 81410, 'DSLR Cameras', 'dslr-cameras', 1, '31-07-2025', NULL),
(14, 5, 99689, 'Action Cameras', 'action-cameras', 1, '31-07-2025', NULL),
(15, 5, 76847, 'Handycam', 'handycam', 1, '31-07-2025', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `user_image` varchar(255) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `pincode` int(10) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `ip` varchar(100) DEFAULT NULL,
  `added_on` varchar(20) DEFAULT NULL,
  `updated_on` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `user_id`, `first_name`, `last_name`, `email`, `password`, `user_image`, `phone`, `state`, `city`, `address`, `pincode`, `status`, `ip`, `added_on`, `updated_on`) VALUES
(1, 82612, 'Nirav', 'Chauhan', 'nirav22@gmail.com', '$2y$10$pJYfFOdmgYm688elY7ITcu3cOx78S7AShnFthN/ebddIbtg4LPuXq', 'user_1_1756106492.jpg', '9865321470', 'Gujarat', 'Gandhinagar', '13, Swastik Society, Sector 28', 382028, '1', '::1', '15-08-2025', '29-08-2025'),
(2, 82313, 'Kevin', 'Chauhan', 'kevin19@gmail.com', '$2y$10$5D0y16tXSOkhj.JBHu2Jje21zGvZ7ObQavqUT8fGs/W8xWun3FkWi', 'user_2_1756108693.jpg', '9520148530', 'Gujarat', 'Ahmedabad', '6, Ground Floor, Devashish Business Park, opposite Krishna Complex, Bodakdev', 380054, '1', '::1', '16-08-2025', '25-08-2025'),
(3, 76453, 'Param', 'Sheth', 'param25@gmail.com', '$2y$10$Wx/so5/o2YJWVqdS7NIR1O1N5/ko4e5lB39Bpbvw3gavMWusso9jm', 'user_3_1756193675.jpeg', '9012369854', 'Gujarat', 'Surat', 'Ambika Niketan, Athwalines', 395007, '1', '::1', '17-08-2025', '26-08-2025'),
(4, 73001, 'Tushar', 'Parmar', 'tushar16@gmail.com', '$2y$10$BmeiLzZbhkYXGRgpu.JJbu9/FO1LMIHEei3Qqd.1Z3BAcy8ia3ZbG', 'user_4_1756194448.jpeg', '9426303584', 'Gujarat', 'Jamnagar', 'G1, oceanic solitaire, opp to bhoot bunglows, opp to sarda house, Pandit Nehru Marg', 361008, '1', '::1', '15-08-2025', '26-08-2025'),
(5, 20033, 'Gaurav', 'Mandali', 'gaurav18@gmail.com', '$2y$10$wkUNmwqr2jrUDfC4zBXdl.Perqjnh4yGRQwJv51yPBXb4dZK3aEBy', 'user_5_1756194851.jpeg', '9103675802', 'Gujarat', 'Vadodara', '501, Patel Aswamegh Building, Sayajigunj, Near Sardar Patel Status, Sayajigunj', 390005, '1', '::1', '19-08-2025', '26-08-2025'),
(6, 33851, 'Jaydeep', 'Chavda', 'jaydeep45@gmail.com', '$2y$10$Q7fIuzdLZE/5S9QCTfrM7eDcOzZG1EdyUDrrs4IkaV80sEw3UC7Lq', 'user_6_1756195074.jpeg', '9032158425', 'Gujarat', 'Bhavnagar', 'MG Road, Soni Bazar, Darbargadh', 364001, '1', '::1', '20-08-2025', '26-08-2025'),
(7, 81656, 'Sanjay', 'Shah', 'sanjay02@gmail.com', '$2y$10$6NvBQMX.XdyelklcJd.0deGn9jp6miPbmJ7PrByCFNxnQmgv7Nrv2', 'user_7_1756195521.jpeg', '9603158472', 'Gujarat', 'Anand', '17, Sunshine Residency, Boriavi Road', 388305, '1', '::1', '24-08-2025', '26-08-2025'),
(8, 93864, 'Tejas', 'Shah', 'tejas28@gmail.com', '$2y$10$WArrWP7ebA2ZQMCHPoT8reZPiiw81oyJmBaPzvM4JoVk3IzyB3wXC', 'user_8_1756296698.jpg', '9712365812', 'Gujarat', 'Morbi', '123, Shree Krishna Nagar, Near Morbi Railway Station', 363641, '1', '::1', '27-08-2025', '27-08-2025'),
(9, 96202, 'Sahil', 'Sheth', 'sahil48@gmail.com', '$2y$10$x/fMLHZZjJcJU2sR7YhaKOkqoJvQAEKe95.N5o24B3vbG8o7Q90Ou', 'user_9_1756297235.jpg', '9910523685', 'Gujarat', 'Mehsana', '6, Shanti Nagar   Near Mehsana Bus Stand', 384001, '1', '::1', '27-08-2025', '27-08-2025'),
(10, 16904, 'Manav', 'Jadav', 'manav40@gmail.com', '$2y$10$aXeV87WC6HgFDlDva.cGM.8zr/cQZbdxN18ki4W/OLNT8z7GZvZeu', 'user_10_1756377449.jpg', '9158036951', 'Gujarat', 'Jamnagar', '24, Patel Colony, Street No. 3', 361008, '1', '::1', '28-08-2025', '28-08-2025'),
(22, 79281, 'Ramesh', 'Patel', 'ramesh42@gmail.com', '$2y$10$20EkC5L1IeZTPpzJ.e6MnuNzaPtd9aktDOOw1kRdGSoUf4dCGj0pu', NULL, NULL, NULL, NULL, NULL, NULL, '1', '::1', '18-08-2025', NULL),
(23, 83341, 'Jignesh', 'Joshi', 'jignesh48@gmail.com', '$2y$10$EFX.gsE4ArMrnEqIOXA/cOm3ctw.uSs3gtkyFvaMblU0yUckELnx.', NULL, NULL, NULL, NULL, NULL, NULL, '1', '::1', '22-08-2025', NULL),
(24, 98623, 'Ankit', 'Shah', 'ankit37@gmail.com', '$2y$10$mUjY3H8VKmWFuPX/M9bhNetbLR5rl3NrEyARxS/5qFxEPd96a58ka', NULL, NULL, NULL, NULL, NULL, NULL, '1', '::1', '24-08-2025', NULL),
(25, 21391, 'Dhaval', 'Mehta', 'dhaval29@gmail.com', '$2y$10$0Tu8t3Vang9k4YA5BNRjMeRsWRneLhNQbiAJE9zjLN7ZXNJBBhAEW', 'user_25_1756809627.jpeg', '9103684269', 'Gujarat ', 'Jamnagar', 'C-19 Ranjeet towers, Near, Lal bunglow, Gaurav Path Rd', 361001, '1', '::1', '26-08-2025', '02-09-2025'),
(26, 59136, 'Kunal', 'Desai', 'kunal64@gmail.com', '$2y$10$FqlW/fIz0lL.k8KjMUijeeBnt7GCHHlsxOapL.a4XjKtJk.GKeqnO', NULL, NULL, NULL, NULL, NULL, NULL, '1', '::1', '21-08-2025', NULL),
(27, 63145, 'Hitesh', 'Trivedi', 'hitesh53@gmail.com', '$2y$10$Gn/Mtt4eOeg4EHEVO.ic1OV1zUjWvbIFgzDd42dMFx/Srca7.2tO2', NULL, NULL, NULL, NULL, NULL, NULL, '1', '::1', '25-08-2025', NULL),
(28, 98733, 'Paresh', 'Parmar', 'paresh76@gmail.com', '$2y$10$ZgwfIOO0Gi4ICdBmqv4nU.4fpXyR6.P0gnzNXv0tTrw50joClYwqC', 'user_28_1756810785.jpeg', '9703581125', 'Gujarat', 'Ahmedabad', '5th Floor AAA, Near 31 Ivy Appartmnets, Off, Sindhu Bhavan Marg, Bodakdev', 380059, '1', '::1', '29-08-2025', '02-09-2025'),
(29, 37603, 'Narendra', 'Rana', 'narendra84@gmail.com', '$2y$10$SMMvqaA.Vv5xyw.tW/oWhOtm7ydWC1LubYMtZTEt5KdE0rz9aeGYe', 'user_29_1756810447.jpeg', NULL, NULL, NULL, NULL, NULL, '1', '::1', '30-08-2025', NULL),
(30, 62024, 'Manoj', 'Shukla', 'manoj25@gmail.com', '$2y$10$Vm6mL/kWdLjKZQcPaSfvu..CTm29RmPQUnRVsnuFJckbsMQKkC7pS', 'user_30_1756810276.jpeg', '9485220368', 'Gujarat', 'Ahmedabad', 'Kataria Arcade, Sidhivinayak Tower', 380051, '1', '::1', '28-08-2025', '02-09-2025'),
(32, 18334, 'meet', 'kanani', 'kananimeet@gmail.com', '$2y$10$QYYF2DsCsHMwjVbUvzuRvOrPo055xGvIce9OW4lKDMW9I3JeG/xUC', NULL, '8154883677', 'Gujarat', 'Surendranagar', 'Kharakuva Road', 363421, '1', '::1', '06-09-2025', '06-09-2025'),
(33, 99443, 'bhavesh', 'lashkari', 'bhavesh@gmail.com', '$2y$10$EUrrPE0UYd.EKLi..S5Cher8FWF4qDwH.dMu7YW62J3GKsR1/2iAi', 'user_33_1757329701.jpeg', '9865324195', 'Gujarat', 'Ahemdavad', '44, aashary pletina', 380054, '1', '::1', '08-09-2025', '08-09-2025'),
(34, 62228, 'jainam', 'lakum', 'jainam@gmail.com', '$2y$10$kC8zF3qWzqWT9d/8mfR3FeIm7ZY8EMezaXDcwPHtnxEC6jNYB55eC', NULL, '9023287687', 'gujrat', 'surendranager', 'pakwan char rasta', 363001, '1', '::1', '10-09-2025', '10-09-2025');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `wishlist_id` int(10) DEFAULT NULL,
  `user_id` int(10) DEFAULT NULL,
  `pro_id` int(10) DEFAULT NULL,
  `pro_name` text DEFAULT NULL,
  `pro_price` varchar(30) DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `pro_image` varchar(255) DEFAULT NULL,
  `added_on` varchar(30) DEFAULT NULL,
  `updated_on` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `wishlist_id`, `user_id`, `pro_id`, `pro_name`, `pro_price`, `slug`, `pro_image`, `added_on`, `updated_on`) VALUES
(6, 47445, 82313, 97999, 'DJI Osmo Action 4', '52999', 'dji-osmo-action-4', 'DJI_Osmo_Action_4.jpeg', '26-08-2025', NULL),
(8, 51668, 76453, 97999, 'DJI Osmo Action 4', '52999', 'dji-osmo-action-4', 'DJI_Osmo_Action_4.jpeg', '26-08-2025', NULL),
(9, 64756, 76453, 83886, 'HP 15s Intel i3 12th Gen', '42999', 'hp-15s-intel-i3-12th-gen', 'HP_15s_Intel_i3_12th_Gen.jpg', '26-08-2025', NULL),
(10, 27745, 76453, 16813, 'Samsung 8 kg 5-Star EcoBubble Fully-Automatic Top Load Washing Machine	', '16990', 'samsung-8-kg-5-star-ecobubble-fully-automatic-top-load-washing-machine-', 'Samsung_5-Star_EcoBubble_Top_Load2.jpg', '26-08-2025', NULL),
(11, 14273, 76453, 33087, 'Blue Star IC518YNU 1.5 Ton 5 Star Inverter Split AC', '39490', 'blue-star-ic518ynu-1-5-ton-5-star-inverter-split-ac', 'Blue_Star1_5_Ton_5_Star_Inverter_Split_AC.jpg', '26-08-2025', NULL),
(12, 39636, 73001, 76753, 'Sony Handycam FDR-AX43', '72999', 'sony-handycam-fdr-ax43', 'Sony_Handycam_FDR-AX43.jpeg', '26-08-2025', NULL),
(13, 92460, 73001, 74329, 'LG 190 L 4 Star Direct Cool Single Door Refrigerator', '16490', 'lg-190-l-4-star-direct-cool-single-door-refrigerator', 'LG_4_Star_Direct_Cool_Single_Door_Refrigerator.jpg', '26-08-2025', NULL),
(14, 55753, 20033, 81300, 'Poco F6 Pro', '38999', 'poco-f6-pro', 'Poco_F6_Pro.jpeg', '26-08-2025', NULL),
(15, 72629, 20033, 51335, 'ASUS ROG Zephyrus M16', '254999', 'asus-rog-zephyrus-m16', 'ASUS_ROG_Zephyrus_M16.jpg', '26-08-2025', NULL),
(16, 51773, 20033, 20114, 'HP Pavilion Gaming 15', '63999', 'hp-pavilion-gaming-15', 'HP_Pavilion_Gaming_15.jpg', '26-08-2025', NULL),
(17, 25278, 33851, 67824, 'iPhone 14', '64999', 'iphone-14', 'iPhone_14.jpeg', '26-08-2025', NULL),
(18, 79966, 33851, 20435, 'Panasonic 5-Star Drynamic Spin Automatic Top Load Washing Machine', '15990', 'panasonic-5-star-drynamic-spin-automatic-top-load-washing-machine', 'Panasonic_5-Star_Drynamic_Spin_Top_Load1.jpg', '26-08-2025', NULL),
(20, 78573, 33851, 49639, 'iPhone 16', '74999', 'iphone-16', 'iPhone_16.jpeg', '26-08-2025', NULL),
(21, 66190, 81656, 63949, 'Canon EOS 90D', '115000', 'canon-eos-90d', 'Canon_EOS_90D.jpeg', '26-08-2025', NULL),
(22, 98803, 69644, 90234, 'ASUS TUF Dash F15', '87999', 'asus-tuf-dash-f15', 'ASUS_TUF_Dash_F15.jpg', '28-08-2025', NULL),
(23, 66693, 16904, 64594, 'Xiaomi 13 Pro 5G', '72999', 'xiaomi-13-pro-5g', 'Xiaomi_13_Pro_5G.jpeg', '28-08-2025', NULL),
(24, 35380, 57112, 90234, 'ASUS TUF Dash F15', '87999', 'asus-tuf-dash-f15', 'ASUS_TUF_Dash_F15.jpg', '28-08-2025', NULL),
(25, 44705, 15936, 99166, 'iQOO 12 5G', '52999', 'iqoo-12-5g', 'iQOO_12_5G.jpeg', '29-08-2025', NULL),
(26, 56036, 15936, 90234, 'ASUS TUF Dash F15', '87999', 'asus-tuf-dash-f15', 'ASUS_TUF_Dash_F15.jpg', '29-08-2025', NULL),
(27, 46235, 64902, 99166, 'iQOO 12 5G', '52999', 'iqoo-12-5g', 'iQOO_12_5G.jpeg', '31-08-2025', NULL),
(28, 53289, 81656, 92966, 'HP Chromebook Premium', '29999', 'hp-chromebook-premium', 'HP_Chromebook_Premium.jpg', '01-09-2025', NULL),
(30, 82594, 99443, 91043, 'Lenovo IdeaPad Slim 3', '39999', 'lenovo-ideapad-slim-3', 'IdeaPad_Slim_3.jpg', '08-09-2025', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cat_id` (`cat_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`cat_id`) REFERENCES `categories` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
