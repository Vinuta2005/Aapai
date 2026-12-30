SET NAMES utf8mb4;
CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
CREATE TABLE `ai_chat_logs` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `user_message` text NOT NULL,
  `bot_reply` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `worker_id` int(11) DEFAULT NULL,
  `worker_name` varchar(100) DEFAULT NULL,
  `service_name` varchar(255) DEFAULT NULL,
  `house` varchar(255) DEFAULT NULL,
  `landmark` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `booking_date` date DEFAULT NULL,
  `booking_time` time DEFAULT NULL,
  `problem` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `service_charge` int(11) DEFAULT 0,
  `visiting_charge` int(11) DEFAULT 0,
  `total_price` int(11) DEFAULT 0,
  `status` varchar(50) DEFAULT 'Pending',
  `booking_status` varchar(50) DEFAULT 'Pending',
  `payment_method` varchar(20) DEFAULT NULL,
  `payment_status` varchar(20) DEFAULT 'Pending',
  `completion_otp` varchar(6) DEFAULT NULL,
  `otp_verified` tinyint(1) DEFAULT 0,
  `full_address` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `service_rating` int(11) DEFAULT NULL,
  `worker_rating` int(11) DEFAULT NULL,
  `review` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `transaction_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `icon` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `categories` (`id`, `category_name`, `icon`) VALUES
(6, 'Transportation', 'fa-truck'),
(7, 'Home Repair', 'fa-wrench'),
(8, 'Cleaning', 'fa-broom'),
(11, 'Painter', 'fas fa-paint-roller'),
(12, 'AC Technician', 'fas fa-snowflake'),
(13, 'TV Repair', 'fas fa-tv'),
(16, 'Carpenter', 'fas fa-hammer'),
(17, 'CCTV installation', 'fas fa-video');
CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(30) DEFAULT 'Open',
  `ai_sentiment` varchar(30) DEFAULT NULL,
  `ai_priority` varchar(20) DEFAULT NULL,
  `ai_summary` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` int(11) DEFAULT 0,
  `icon` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `services` (`id`, `service_name`, `category`, `description`, `price`, `icon`, `city`) VALUES
(18, 'Ac Repair', 'AC Technician', 'Ac Repair', 0, 'uploads/services/1780549208_AirConditioningRepairInEdmonton.jpg', 'karwar'),
(19, 'Plumber Service', 'Home Repair', 'Plumber Service', 0, 'uploads/services/1780549260_ExpertPlumbingServicesbyHandymanUniqueFastReliable.jpg', 'karwar'),
(20, 'Home Cleaning Service', 'Cleaning', 'Home Cleaning Service', 0, 'uploads/services/1780549327_download.jpg', 'karwar'),
(21, 'Tempo Transport Service', 'Transportation', 'Tempo Transport Service', 0, 'uploads/services/1780549412_IsTempoTravellerSafeforKidsSeniorCitizens_ACompleteSafetyGuide.jpg', 'karwar'),
(22, 'Carpenter', 'Carpenter', 'Carpenter Service', 0, 'uploads/services/1780549490_Carpenterworkingwithequipmentonwoodentableincarpentryshop_womanworksinacarpentryshop_.jpg', 'karwar'),
(23, 'CCTV installation', 'CCTV installation', 'CCTV installation', 0, 'uploads/services/1780549749_CCTVInstallation.jpg', 'karwar'),
(24, 'TV Repair', 'TV Repair', 'TV Repair', 0, 'uploads/services/1780549798_TVRepairinKathmandu_FastReliableService.jpg', 'karwar'),
(25, 'Painter', 'Painter', 'Painter', 0, 'uploads/services/1780574932_download1.jpg', 'karwar');
CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `house` varchar(255) DEFAULT NULL,
  `landmark` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `full_address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
CREATE TABLE `workers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `experience` varchar(50) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `service_charge` int(11) DEFAULT 0,
  `visiting_charge` int(11) DEFAULT 0,
  `about_me` text DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL,
  `id_proof` varchar(255) DEFAULT NULL,
  `upi_id` varchar(100) DEFAULT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `availability` varchar(50) DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `ai_chat_logs`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `workers`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
ALTER TABLE `ai_chat_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `workers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
