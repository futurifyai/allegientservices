-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2024 at 06:21 AM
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
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `image` varchar(225) NOT NULL,
  `name` varchar(225) NOT NULL,
  `email` varchar(223) NOT NULL,
  `phone` int(15) NOT NULL,
  `type` varchar(225) NOT NULL,
  `status` varchar(225) NOT NULL,
  `password` varchar(223) NOT NULL,
  `created_at` varchar(223) NOT NULL,
  `updated_at` varchar(223) NOT NULL,
  `currentdate` date DEFAULT NULL,
  `delete_status` tinyint(223) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `image`, `name`, `email`, `phone`, `type`, `status`, `password`, `created_at`, `updated_at`, `currentdate`, `delete_status`) VALUES
(1, 'fd176613628e142fb459147384863670.png', 'mp', 'mp@allegientservices.com', 2147483647, 'admin', 'active', '$2y$10$p9pQIQTLbj6QABIS.124t.g89MFVYXO5xru0l2mMPe/.aqwKrjucC', '2024-10-21', '2024-10-21', NULL, 1),
(2, '8b2dab59b0286290a57ebeac16a9c908.jpg', 'Aarti', 'inside@allegientservices.com', 2147483647, 'admin', 'active', '$2y$10$Ouaog1iX5/myK3RTE33MAuM4dZX8tCFMPL2/CSoyYqL9bp/2OO5oq', '2024-10-21', '2024-10-21', NULL, 1),
(3, '6eea529e7a7563e828f744b6b2c17e27.jpeg', 'mohan', 'test@gmail.com', 2147483647, '', 'active', '$2y$10$CrFYhHlFimHMVRziTIUu1ewCS2jcee5faENGFiFrWYJSC1EHtQpui', '2024-10-21', '2024-10-21', NULL, 2);

-- --------------------------------------------------------

--
-- Table structure for table `banner`
--

CREATE TABLE `banner` (
  `id` int(11) NOT NULL,
  `name` varchar(223) NOT NULL,
  `logo` varchar(223) NOT NULL,
  `phone` int(12) NOT NULL,
  `email` varchar(225) NOT NULL,
  `description` varchar(225) NOT NULL,
  `message` varchar(500) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `delete_status` tinyint(223) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `banner`
--

INSERT INTO `banner` (`id`, `name`, `logo`, `phone`, `email`, `description`, `message`, `created_at`, `updated_at`, `delete_status`) VALUES
(1, 'rohan', '344f703d7f2b3342fe6a7d3db6e9da32.jpg', 1236549874, 'amit@gmail.com', '<p>The inline editor &nbsp;testing desffkgnj&nbsp;</p>', 'title ', '2024-09-17 04:25:59.262205', '2024-09-17 18:30:00.000000', 2),
(2, 'name ram', 'f545f370961a2bee4b1352cb58e6bb95.jpg', 2147483647, 'amitpal@gmail.com', '<p>The inline editor type lets you create your content directly in its target location with the help of a floating toolbar that appears when the editable.</p>', 'Send to message name title test', '2024-09-17 04:26:30.957792', '2024-09-17 18:30:00.000000', 1),
(3, 'Ram', '77c0561c7d2ea0b276837de417dc208d.jpg', 1234567654, 'amit@gmail.com', '<p>test description</p>', 'Send to messages Ram', '2024-09-17 04:27:23.804317', '2024-09-17 18:30:00.000000', 1),
(4, 'ramu', '41cf05ca5221fccf61a83e627191613e.jpg', 2147483647, '', '', 'Send to message ramu', '2024-09-17 04:27:51.205101', '2024-09-17 04:27:51.205101', 1),
(5, 'amit kumar ola', 'e64b7f3212297afa5a795abad7a13cce.jpg', 1236547878, 'amitpal@gmail.com', '<p>description testing&nbsp;</p>', 'title test', '2024-09-18 05:57:47.534247', '2024-09-18 05:57:47.534247', 1),
(6, 'ram lal ', 'ee1801262e2af20cb049604bd66e63b6.jpg', 2147483647, 'futurifyai@gmail.com', '<p>The inline editor type lets you create your content directly in its target location with the help of a floating toolbar that appears when the editable text is focused.</p>', 'title for testing ', '2024-09-18 06:12:21.966793', '2024-09-18 06:12:21.966793', 1),
(7, 'rohan', '9d83bfaddb87a3d67b8ec206fe4607eb.jpg', 1236549874, 'futurifyai@gmail.com', '<p>The inline editor type lets you create your content directly in its target location with the help of a floating toolbar that appears when the editable</p>', 'tttt', '2024-09-18 07:27:53.838049', '2024-09-18 07:27:53.838049', 1),
(8, 'name2', 'b29ad4f4bd1b99e56fd0497cd4423c01.jpg', 2147483647, 'name@gmail.com', '<p>description test</p>', 'tittle na,e', '2024-09-18 08:50:44.776215', '2024-09-18 08:50:44.776215', 1),
(9, 'sanu', '3b403573c1d7f1d779aa80b4ee414110.jpg', 1523647895, 'sanu@gmail.com', '<p>description&nbsp;</p>', 'tittle', '2024-09-18 09:15:56.438032', '2024-09-17 18:30:00.000000', 1),
(10, 'name test fjbnrhnbk rthjrioj ', '529cc9f6d914a16cbc8220ea8491e3bf.jpg', 2147483647, 'name@gmail.com', '<p>The inline editor type lets you create your content directly in its target location with the help of a floating toolbar that appears when the editable</p>', 'name tittle', '2024-09-18 09:21:45.312722', '2024-09-17 18:30:00.000000', 1),
(11, 'wuetqwut', 'b049fea84124bbe5b29c27b6b4ed0997.jpg', 2147483647, 'name@gmail.com', '<p>The inline editor type lets you create your content directly in its target location with the help of a floating toolbar that appears when the editable</p>', 'kbhugvu yfgyg ', '2024-09-18 09:23:24.196190', '2024-09-18 09:23:24.196190', 1),
(12, 'sanu kumar', 'e84c44d6cdb14bf8b5e4644487a8f90f.png', 2147483647, 'name@gmail.com', '<p>desc</p>', 'test', '2024-09-28 07:44:54.748706', '2024-09-28 07:44:54.748706', 1);

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `id` int(11) NOT NULL,
  `title` varchar(223) NOT NULL,
  `image` varchar(223) NOT NULL,
  `description` varchar(225) NOT NULL,
  `short_desc` varchar(500) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `currentdate` date DEFAULT NULL,
  `delete_status` tinyint(223) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`id`, `title`, `image`, `description`, `short_desc`, `created_at`, `updated_at`, `currentdate`, `delete_status`) VALUES
(1, 'testing  ', '9c94dc0a02e0f9e8853b4f703859d7d7.png', '<p>description eihghrgkj </p>', 'short desc rhgehrgh', '2024-10-15 05:32:43.173057', '2024-10-20 18:30:00.000000', '2024-10-15', 1),
(2, 'Which allows you to pay down insurance bills demo', 'd12d7f090c76b7ceb08b4592ae665603.png', '<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eius libero soluta impedit eligendi? Quibusdam, laudantium. Which allows you to pay down insurance bills Lorem, ipsum dolor sit amet consectetur adipisicing elit. E', 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eius libero soluta impedit eligendi? Quibusdam, laudantium.', '2024-10-15 05:36:08.835714', '2024-10-15 18:30:00.000000', '2024-10-15', 1),
(3, 'Leverage agile frameworks to provide.', '17ffd143895c9e57ea1d53bb55651de0.png', '<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eius libero soluta impedit eligendi? Quibusdam, laudantium. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eius libero soluta impedit eligendi? Quibusdam', 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eius libero soluta impedit eligendi? Quibusdam, laudantium.', '2024-10-15 05:39:09.744739', '2024-10-15 18:30:00.000000', '2024-10-15', 1),
(4, 'Leverage agile frameworks to provide', '6a2e57444efa0909ef12f7ba848dfc2e.png', '<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eius libero soluta impedit eligendi? Quibusdam, laudantium. Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eius libero soluta impedit eligendi? Quibusdam', 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eius libero soluta impedit eligendi? Quibusdam, laudantium.', '2024-10-16 05:03:25.058354', '2024-10-16 05:03:25.058354', '2024-10-16', 1),
(5, 'Lorem Ipsum ', '9aee2134deb3f922338f7de2ff9c5856.jpeg', '<p>Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetti', 'Lorem Ipsum is simply electronic typesetting.', '2024-10-16 07:51:57.633946', '2024-10-16 07:51:57.633946', '2024-10-16', 1),
(6, ' electronic typesetting.', '8990288db4b3bcf1bb0fe174e369a30a.jpg', '<p>Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetti', 'Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.', '2024-10-16 07:52:19.761513', '2024-10-16 07:52:19.761513', '2024-10-16', 1),
(7, 'Lorem Ipsum is simply electronic typesetting.', 'fe70ef4b9abf2173a069ec8e3b481e45.jpeg', '<p>Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetti', 'Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.', '2024-10-16 07:52:41.159657', '2024-10-16 07:52:41.159657', '2024-10-16', 1),
(8, 'Hostinger AI Website Builder', '2f063f334ba52d2c7181a6a148923731.png', '<p>hbjhbjh</p>', 'hbb', '2024-10-18 10:17:50.165503', '2024-10-18 10:17:50.165503', '2024-10-18', 2);

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `id` int(11) NOT NULL,
  `companyname` varchar(223) NOT NULL,
  `email` varchar(225) NOT NULL,
  `phone` int(12) NOT NULL,
  `whatsapp` int(12) NOT NULL,
  `address` varchar(225) NOT NULL,
  `short_address` varchar(225) NOT NULL,
  `company_email` varchar(225) NOT NULL,
  `office_hours` int(225) DEFAULT NULL,
  `working_days` varchar(225) DEFAULT NULL,
  `facebook_url` varchar(225) DEFAULT NULL,
  `twitter_url` varchar(225) NOT NULL,
  `linkedin_url` varchar(225) NOT NULL,
  `instagram_url` varchar(225) NOT NULL,
  `youtube_url` varchar(225) NOT NULL,
  `copyright` varchar(225) NOT NULL,
  `short_desc` varchar(225) NOT NULL,
  `meta_title` varchar(225) NOT NULL,
  `meta_desc` varchar(225) DEFAULT NULL,
  `meta_keyword` varchar(225) NOT NULL,
  `icon` varchar(225) NOT NULL,
  `logo` varchar(223) NOT NULL,
  `footer_logo` varchar(225) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `delete_status` tinyint(6) NOT NULL DEFAULT 1,
  `currentdate` timestamp(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`id`, `companyname`, `email`, `phone`, `whatsapp`, `address`, `short_address`, `company_email`, `office_hours`, `working_days`, `facebook_url`, `twitter_url`, `linkedin_url`, `instagram_url`, `youtube_url`, `copyright`, `short_desc`, `meta_title`, `meta_desc`, `meta_keyword`, `icon`, `logo`, `footer_logo`, `created_at`, `updated_at`, `delete_status`, `currentdate`) VALUES
(1, 'allegient', 'futurifyai@gmail.com', 1236549874, 2147483647, ' address1', ' address2                      ', 'hjgjhg@gmail.com', 8, '5 days', 'https://www.w3schools.com/', 'https://www.w3schools.com/', 'https://www.w3schools.com/', 'https://www.w3schools.com/', 'https://www.w3schools.com/', 'Copyright © 2014-2024 Customer Success. All rights reserved.', 'Lorem ipsum dolorLorem ipsum dolor sits amet consectetur adipisicing', 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Tenetur adipisci facilis cupiditate recusandae aperiam temporibus corporis itaque quis facere, numquam,', 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Tenetur adipisci facilis cupiditate recusandae aperiam temporibus ', 'mete keyword', 'b76923f9477ab2a9ca0365ec04564d93.png', 'c12fa6a367603438b05b3ca749dcb12e.png', '8b35212f4e891e8df0f443a7283c42ec.png', '2024-10-11 08:37:38.354524', '2024-10-11 08:37:38.354524', 1, '2024-10-11 08:37:38.354524');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `title` varchar(223) NOT NULL,
  `image` varchar(223) NOT NULL,
  `description` varchar(225) NOT NULL,
  `short_desc` varchar(500) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `currentdate` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `delete_status` tinyint(223) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `image`, `description`, `short_desc`, `created_at`, `updated_at`, `currentdate`, `delete_status`) VALUES
(1, 'Rahul ', '8ecc8ea5309f7bbdc5d082d53a141357.jpeg', '<p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Lorem ipsum dolor, sit amet consectetur adipisicing elit. Lorem ipsum dolor, sit amet consectetur adipisicing elit.&nbsp;</p>', 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. ', '2024-10-16 07:18:59.470625', '2024-10-20 18:30:00.000000', '2024-10-16', 1),
(2, 'Mohan', '27ba03443a2ee9ba3555520d85c10c7c.jfif', '<p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Lorem ipsum dolor, sit amet consectetur adipisicing elit.&nbsp;</p>', 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. ', '2024-10-16 07:19:31.655138', '2024-10-15 18:30:00.000000', '2024-10-16', 1),
(3, 'Ram pal', 'a1e16bdfd31b9ee0551f5fe7362ef163.jpg', '<p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Lorem ipsum dolor, sit amet consectetur adipisicing elit.&nbsp;</p>', 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. ', '2024-10-16 07:20:06.847224', '2024-10-15 18:30:00.000000', '2024-10-16', 1),
(4, 'Komal pal', '8c19939a078c66274ae313fc4b087f93.jpg', '<p>Lorem ipsum dolor, sit amet consectetur adipisicing elit.&nbsp;</p>', 'Web Developer', '2024-10-16 07:20:44.286141', '2024-10-15 18:30:00.000000', '2024-10-16', 2),
(5, 'Sandeep kumar', '436ab67d2cecf21e33a75e80f2d74150.jpg', '<p><strong>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Lorem ipsum dolor, sit amet consectetur adipisicing elit.&nbsp;</strong></p>', 'node js developer', '2024-10-16 07:21:31.459217', '2024-10-15 18:30:00.000000', '2024-10-16', 1),
(6, 'Komal pal', '40fbd53ce15570fd411387408dbe37af.jpg', '<p>testimg</p>', 'we designer', '2024-10-16 07:39:25.847185', '2024-10-15 18:30:00.000000', '2024-10-16', 1),
(7, 'Demo', '453e1c85a22550dd746a735f0171c563.jpg', '<p>You may combine any of the options above.</p><p>For example, to get a specific image that is grayscale and blurred.</p>', 'testing demo', '2024-10-16 07:47:00.764033', '2024-10-15 18:30:00.000000', '2024-10-16', 1);

-- --------------------------------------------------------

--
-- Table structure for table `home`
--

CREATE TABLE `home` (
  `id` int(11) NOT NULL,
  `name` varchar(223) NOT NULL,
  `logo` varchar(223) NOT NULL,
  `phone` int(12) NOT NULL,
  `email` varchar(225) NOT NULL,
  `description` varchar(225) NOT NULL,
  `message` varchar(500) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `delete_status` tinyint(223) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `home`
--

INSERT INTO `home` (`id`, `name`, `logo`, `phone`, `email`, `description`, `message`, `created_at`, `updated_at`, `delete_status`) VALUES
(1, 'rohan', '344f703d7f2b3342fe6a7d3db6e9da32.jpg', 1236549874, 'amit@gmail.com', '<p>The inline editor &nbsp;testing desffkgnj&nbsp;</p>', 'title ', '2024-09-17 04:25:59.262205', '2024-09-17 18:30:00.000000', 2),
(2, 'name ram', 'f545f370961a2bee4b1352cb58e6bb95.jpg', 2147483647, 'amitpal@gmail.com', '<p>The inline editor type lets you create your content directly in its target location with the help of a floating toolbar that appears when the editable.</p>', 'Send to message name title test', '2024-09-17 04:26:30.957792', '2024-09-17 18:30:00.000000', 1),
(3, 'Ram', '77c0561c7d2ea0b276837de417dc208d.jpg', 1234567654, 'amit@gmail.com', '<p>test description</p>', 'Send to messages Ram', '2024-09-17 04:27:23.804317', '2024-09-17 18:30:00.000000', 1),
(4, 'ramu', '41cf05ca5221fccf61a83e627191613e.jpg', 2147483647, '', '', 'Send to message ramu', '2024-09-17 04:27:51.205101', '2024-09-17 04:27:51.205101', 1),
(5, 'amit kumar ola', 'e64b7f3212297afa5a795abad7a13cce.jpg', 1236547878, 'amitpal@gmail.com', '<p>description testing&nbsp;</p>', 'title test', '2024-09-18 05:57:47.534247', '2024-09-18 05:57:47.534247', 1),
(6, 'ram lal ', 'ee1801262e2af20cb049604bd66e63b6.jpg', 2147483647, 'futurifyai@gmail.com', '<p>The inline editor type lets you create your content directly in its target location with the help of a floating toolbar that appears when the editable text is focused.</p>', 'title for testing ', '2024-09-18 06:12:21.966793', '2024-09-18 06:12:21.966793', 1),
(7, 'rohan', '9d83bfaddb87a3d67b8ec206fe4607eb.jpg', 1236549874, 'futurifyai@gmail.com', '<p>The inline editor type lets you create your content directly in its target location with the help of a floating toolbar that appears when the editable</p>', 'tttt', '2024-09-18 07:27:53.838049', '2024-09-18 07:27:53.838049', 1),
(8, 'name2', 'b29ad4f4bd1b99e56fd0497cd4423c01.jpg', 2147483647, 'name@gmail.com', '<p>description test</p>', 'tittle na,e', '2024-09-18 08:50:44.776215', '2024-09-18 08:50:44.776215', 1),
(9, 'sanu', '3b403573c1d7f1d779aa80b4ee414110.jpg', 1523647895, 'sanu@gmail.com', '<p>description&nbsp;</p>', 'tittle', '2024-09-18 09:15:56.438032', '2024-09-17 18:30:00.000000', 1),
(10, 'name test fjbnrhnbk rthjrioj ', '529cc9f6d914a16cbc8220ea8491e3bf.jpg', 2147483647, 'name@gmail.com', '<p>The inline editor type lets you create your content directly in its target location with the help of a floating toolbar that appears when the editable</p>', 'name tittle', '2024-09-18 09:21:45.312722', '2024-09-17 18:30:00.000000', 1),
(11, 'wuetqwut', 'b049fea84124bbe5b29c27b6b4ed0997.jpg', 2147483647, 'name@gmail.com', '<p>The inline editor type lets you create your content directly in its target location with the help of a floating toolbar that appears when the editable</p>', 'kbhugvu yfgyg ', '2024-09-18 09:23:24.196190', '2024-09-18 09:23:24.196190', 1),
(12, 'sanu kumar', 'e84c44d6cdb14bf8b5e4644487a8f90f.png', 2147483647, 'name@gmail.com', '<p>desc</p>', 'test', '2024-09-28 07:44:54.748706', '2024-09-28 07:44:54.748706', 1);

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `id` int(11) NOT NULL,
  `title` varchar(223) NOT NULL,
  `image` varchar(223) NOT NULL,
  `description` varchar(225) NOT NULL,
  `short_desc` varchar(500) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `currentdate` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `delete_status` tinyint(223) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`id`, `title`, `image`, `description`, `short_desc`, `created_at`, `updated_at`, `currentdate`, `delete_status`) VALUES
(1, 'Rahul kumar', '', '<p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Lorem ipsum dolor, sit amet consectetur adipisicing elit. Lorem ipsum dolor, sit amet consectetur adipisicing elit.&nbsp;</p>', 'Lorem ipsum dolor, sit amet consectetur adipisicing elit. ', '2024-10-10 06:43:12.879359', '2024-10-15 18:30:00.000000', '', 2),
(2, 'testing2', 'cf4b669676ddfd16943a40ef2730e91f.png', '<p>uguyg</p>', 'guygu', '2024-10-10 07:15:56.634861', '2024-10-10 07:15:56.634861', '', 2),
(3, 'title test', 'df2d8ecfab0003e6a6da6c7729f1b2a0.png', '<p>jojrfjrgj</p>', 'toiroj', '2024-10-10 10:30:59.150974', '2024-10-09 18:30:00.000000', '', 2),
(4, 'title', 'bb6e7d93098346ef5c963f9c7c86fead.png', '<p>description</p>', 'short description', '2024-10-10 12:03:44.504336', '2024-10-10 12:03:44.504336', '', 2),
(5, 'rttyft', 'afda6acc81ed90b82453ab31e9fe598f.png', '<p>tftft</p>', 'tftft', '2024-10-10 12:05:26.310204', '2024-10-10 12:05:26.310204', '', 2),
(6, 'tftyfyt', '4455f8847a8d15f6817531e95b11ec7b.png', '<p>tftftftyftyf</p>', 'tfyfyt', '2024-10-10 12:05:41.393397', '2024-10-10 12:05:41.393397', '', 2),
(7, 'tfyufyf', '15095e8206917e192f29774247ee5556.png', '<p>yfyf</p>', 'yfyufy', '2024-10-10 12:07:32.196127', '2024-10-10 12:07:32.196127', '', 2),
(8, 'title testing part', '6909c78179aefa69b5220bc17f758b47.jpg', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting.', '2024-10-10 12:08:07.663288', '2024-10-10 18:30:00.000000', '', 2),
(9, 'tfyfy', '49ef352b3949ea77b1d9ea0c31794e9b.png', '<p>fyt</p>', 'yfyfy', '2024-10-10 12:10:01.864847', '2024-10-10 12:10:01.864847', '', 2),
(10, 'What is Lorem Ipsum?', '9f236b0ead06f4393699976b6d6feac7.png', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book', '2024-10-10 12:10:28.353546', '2024-10-10 18:30:00.000000', '', 2),
(11, 'Life Insurance', '125c6115db748acfe3002b691212a11a.png', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a', 'Lorem Ipsum is simply electronic typesetting.', '2024-10-10 12:11:11.300621', '2024-10-20 18:30:00.000000', '', 1),
(12, 'Health Insurance', '3f949e7fee0f988e250a05e51bc68c88.png', '<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, eum! Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, eum! Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis,', 'Lorem ipsum dolor sit amet consectetur adipisicing elit Perspiciatis, eum', '2024-10-10 12:15:08.737784', '2024-10-14 18:30:00.000000', '', 1),
(13, 'Car Insurance', '9f6f46724565fc8958ba459a23424388.png', '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to mak', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', '2024-10-10 12:15:41.470812', '2024-10-14 18:30:00.000000', '', 1),
(14, 'Home Insurance', 'b3b89e22abf85d512befc236dd7500f4.png', '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to mak', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', '2024-10-10 12:34:34.543273', '2024-10-14 18:30:00.000000', '', 1),
(15, 'Lorem Ipsum is simply dummy.', '196e42e7371d6a2a6b713d0810ec8a32.jpg', '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to mak', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', '2024-10-11 04:34:11.461291', '2024-10-14 18:30:00.000000', '', 1),
(16, 'Lorem Ipsum is simply  typesetting industry.', '896eb0b5676476786f969e31b5205d35.jpg', '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to mak', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', '2024-10-11 04:36:09.773891', '2024-10-14 18:30:00.000000', '', 1),
(17, 'Lorem Ipsum ', 'a7f86434dfb94866e5b62e4950723c78.jpg', '<p>Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetti', 'Lorem Ipsum is simply electronic typesetting.', '2024-10-16 07:53:08.797118', '2024-10-16 07:53:08.797118', '2024-10-16', 1),
(18, 'Lorem Ipsum is simply electronic typesetting.', 'c699f148e7af58e98e868d1a6f7579a4.jpg', '<p>vLorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesett', 'Lorem Ipsum is simply electronic typesetting.Lorem Ipsum is simply electronic typesetting.', '2024-10-16 07:53:25.855484', '2024-10-16 07:53:25.855484', '2024-10-16', 1),
(19, 'jbhjhb', 'a013dd73bd2b620e47a68512d6c506fd.jpg', '<p>jbjhbj</p>', 'jhbjhb', '2024-10-18 10:33:51.417719', '2024-10-18 10:33:51.417719', '2024-10-18', 2);

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `title` varchar(223) NOT NULL,
  `image` varchar(223) NOT NULL,
  `description` varchar(225) NOT NULL,
  `short_desc` varchar(500) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `currentdate` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `delete_status` tinyint(223) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`id`, `title`, `image`, `description`, `short_desc`, `created_at`, `updated_at`, `currentdate`, `delete_status`) VALUES
(1, 'Your Your uploadFile uploadFile method looks bhbbh jh', 'aa82a1c383d4c1cf3b1105b06eec9555.png', 'Your uploadFile uploadFile method looks mostly correct, but there are a couple of improvements you can make for better error handling and clarity. Here\'s a revised version of the function:uploadFile method looks mostly correc', 'Your uploadFile uploadFile method looks mostly correct, but there are a couple of improvements you can make for better error handling and clarity. Here\'s a revised version of the function:uploadFile method looks mostly correc', '2024-10-14 07:28:56.869064', '2024-10-20 18:30:00.000000', '2024-10-14', 1);

-- --------------------------------------------------------

--
-- Table structure for table `testimonial`
--

CREATE TABLE `testimonial` (
  `id` int(11) NOT NULL,
  `title` varchar(223) NOT NULL,
  `image` varchar(223) NOT NULL,
  `description` varchar(225) NOT NULL,
  `short_desc` varchar(500) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `currentdate` varchar(40) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `delete_status` tinyint(223) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonial`
--

INSERT INTO `testimonial` (`id`, `title`, `image`, `description`, `short_desc`, `created_at`, `updated_at`, `currentdate`, `delete_status`) VALUES
(1, 'testing dfhbkjdfhkj fgjbkfjh ', '9de843cfd05c5bc56b1290ce39f97823.jpg', '<p>description jbgerh rogjoijrghoi tjhortjhoij rjhojjergjerhgk erjkhgkerhgkhgkj kerhgkehrgkjhe rekhgkerhgkj </p>', 'short desc jbgkrt rtjhkrtjhj rtjhrtj ', '2024-10-11 11:11:09.034428', '2024-10-14 18:30:00.000000', '', 2),
(2, 'sdfg', '2ed8bf0600120eff9a17f37b04f2c648.jpg', '<p>12e3wf</p>', '2rfegrhb', '2024-10-11 11:18:25.343753', '2024-10-11 11:18:25.343753', '2024-10-11', 2),
(3, 'komal ', '4718ededd18247b659538db0c80c15d9.jpg', 'Your uploadFile uploadFile method looks mostly correct, but there are a couple of improvements you can make for better error handling and clarity. Here\'s a revised version of the function:uploadFile method looks mostly correc', 'web developer', '2024-10-11 12:01:48.439814', '2024-10-20 18:30:00.000000', '2024-10-11', 1),
(4, 'Rahul kumar', '6e0a154fe6ebbc15118ea42d910108ae.jpg', 'Your uploadFile method looks mostly correct, but there are a couple of improvements you can make for better error handling and clarity. Here\'s a revised version of the function:Your uploadFile method looks mostly correct, but', 'web designer', '2024-10-11 12:02:53.127490', '2024-10-15 18:30:00.000000', '2024-10-11', 1),
(5, 'Rahul', 'f5a6ee8acd8dd316e98e8427d5349d3d.jpg', '<p>Your uploadFile method looks mostly correct, but there are a couple of improvements you can make for better error handling and clarity. Here\'s a revised version of the function:Your uploadFile method looks mostly correct, ', 'Developer', '2024-10-11 12:06:38.367068', '2024-10-15 18:30:00.000000', '2024-10-11', 1),
(6, 'fgyuff', 'f43da38b8383b68c4dbd759f1c0f1473.png', '<p>uguguyguy</p>', 'fyguygu', '2024-10-11 12:08:00.650576', '2024-10-11 12:08:00.650576', '2024-10-11', 2),
(7, 'Amit pal', 'f3c62f1f2225c55588aee77067fd28f1.jpg', 'thod looks mostly correct, but there are a couple of improvements you can make for better error handling and clarity. Here\'s a revised version of the function:Your uploadFile method looks mostly c', 'Graphic designer', '2024-10-14 07:16:53.292694', '2024-10-15 18:30:00.000000', '2024-10-14', 1),
(8, 'tfgoighio', '24152c9ad295a8f01a9bb3fef430b387.png', '<p>uguguyguy</p>', 'ughuyguyg', '2024-10-14 07:19:28.097691', '2024-10-14 07:19:28.097691', '2024-10-14', 2);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(223) NOT NULL,
  `phone` int(12) NOT NULL,
  `email` varchar(225) NOT NULL,
  `message` varchar(500) NOT NULL,
  `subject` varchar(225) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `updated_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `currentdate` date DEFAULT NULL,
  `delete_status` tinyint(223) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `phone`, `email`, `message`, `subject`, `created_at`, `updated_at`, `currentdate`, `delete_status`) VALUES
(1, 'rohan', 1236549874, 'futurifyai@gmail.com', 'cgfcg', 'subject', '2024-10-15 07:54:53.535596', '2024-10-15 07:54:53.535596', NULL, 1),
(2, 'mohan', 2147483647, 'futurcfifyai@gmail.com', 'bh', 'subject2', '2024-10-15 07:55:34.036059', '2024-10-15 07:55:34.036059', NULL, 1),
(3, 'name', 1236549874, 'erpmfg@centaurgoa.com', '', '', '2024-10-15 07:58:17.706307', '2024-10-15 07:58:17.706307', '2024-10-15', 1),
(4, 'rohan', 1236549777, 'futurifhbjbjhyai@gmail.com', 'test', 'subject', '2024-10-15 09:21:31.885344', '2024-10-15 09:21:31.885344', '2024-10-15', 1),
(5, 'rohan', 1236549888, 'rohan@gmail.com', 'test demo', 'test', '2024-10-15 09:36:58.903290', '2024-10-15 09:36:58.903290', '2024-10-15', 1),
(6, 'ramu', 1236549874, 'futujbjhbhjrifyai@gmail.com', '', '', '2024-10-15 09:41:36.824178', '2024-10-15 09:41:36.824178', '2024-10-15', 1),
(7, 'gjfhf', 1236549874, 'futuriyfuyfytfyai@gmail.com', 'ytfyf', 'ytfyu', '2024-10-16 06:18:53.464358', '2024-10-16 06:18:53.464358', '2024-10-16', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banner`
--
ALTER TABLE `banner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home`
--
ALTER TABLE `home`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonial`
--
ALTER TABLE `testimonial`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `banner`
--
ALTER TABLE `banner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `company`
--
ALTER TABLE `company`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `home`
--
ALTER TABLE `home`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `testimonial`
--
ALTER TABLE `testimonial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
