-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 15, 2026 at 09:27 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `health_sync`
--

-- --------------------------------------------------------

--
-- Table structure for table `daily_logs`
--

CREATE TABLE `daily_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `log_date` date NOT NULL,
  `steps` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `water_ml` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `sleep_hours` decimal(4,1) NOT NULL DEFAULT 0.0,
  `calories` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `weight_kg` decimal(5,2) DEFAULT NULL,
  `mood` enum('great','good','okay','bad','terrible') DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `daily_logs`
--

INSERT INTO `daily_logs` (`id`, `user_id`, `log_date`, `steps`, `water_ml`, `sleep_hours`, `calories`, `weight_kg`, `mood`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-05-02', 13443, 1200, 6.0, 400, 93.80, 'okay', 'Exhausted.  Feel tired and in need of sleep', '2026-05-02 13:54:53', NULL),
(2, 1, '2026-05-08', 22543, 2000, 8.0, 680, 93.30, 'okay', 'Moody', '2026-05-08 17:44:02', NULL),
(3, 2, '2026-05-09', 10000, 2500, 8.0, 1000, 90.00, 'great', 'Happy', '2026-05-08 21:18:41', NULL),
(4, 3, '2026-05-15', 6583, 2500, 7.0, 450, 93.00, 'great', 'Fun and exciting', '2026-05-15 17:14:37', NULL),
(5, 4, '2026-05-15', 10000, 3000, 7.0, 500, 90.00, 'good', 'I feel gooooood', '2026-05-15 19:29:00', NULL),
(6, 1, '2026-05-15', 10000, 2500, 8.0, 200, 83.00, 'good', 'feel awaesome', '2026-05-15 19:34:29', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `exercises`
--

CREATE TABLE `exercises` (
  `id` int(10) UNSIGNED NOT NULL,
  `session_id` int(10) UNSIGNED NOT NULL,
  `NAME` varchar(150) NOT NULL,
  `sets` tinyint(3) UNSIGNED DEFAULT NULL,
  `reps` tinyint(3) UNSIGNED DEFAULT NULL,
  `weight_kg` decimal(6,2) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exercises`
--

INSERT INTO `exercises` (`id`, `session_id`, `NAME`, `sets`, `reps`, `weight_kg`, `notes`) VALUES
(1, 1, 'bench press', 3, 10, 60.00, NULL),
(2, 1, 'lat pull downs', 3, 10, 55.00, NULL),
(3, 1, 'pec flys', 3, 10, 45.00, NULL),
(4, 2, 'leg curls', 3, 10, 65.00, NULL),
(5, 3, 'Leg press', 3, 10, 110.00, NULL),
(6, 3, 'Weigthed Squats', 3, 15, 70.00, NULL),
(7, 4, 'Lat pull downs', 3, 10, 60.00, NULL),
(8, 4, 'Bench press', 3, 10, 50.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `fasting_sessions`
--

CREATE TABLE `fasting_sessions` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime DEFAULT NULL,
  `target_hours` tinyint(3) UNSIGNED NOT NULL DEFAULT 16,
  `STATUS` enum('active','completed','broken') NOT NULL DEFAULT 'active',
  `notes` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fasting_sessions`
--

INSERT INTO `fasting_sessions` (`id`, `user_id`, `start_time`, `end_time`, `target_hours`, `STATUS`, `notes`, `created_at`) VALUES
(1, 1, '2026-05-02 14:20:37', '2026-05-02 14:20:43', 16, 'completed', NULL, '2026-05-02 14:20:37'),
(2, 2, '2026-05-08 21:20:27', '2026-05-08 21:20:38', 16, 'completed', NULL, '2026-05-08 21:20:27'),
(3, 2, '2026-05-08 21:20:43', '2026-05-08 21:21:06', 12, 'completed', NULL, '2026-05-08 21:20:43'),
(4, 3, '2026-05-15 17:17:56', NULL, 16, 'active', NULL, '2026-05-15 17:17:56'),
(5, 4, '2026-05-15 19:30:32', NULL, 16, 'active', NULL, '2026-05-15 19:30:32');

-- --------------------------------------------------------

--
-- Table structure for table `habits`
--

CREATE TABLE `habits` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `NAME` varchar(150) NOT NULL,
  `icon` varchar(10) NOT NULL DEFAULT '⭐',
  `color` varchar(20) NOT NULL DEFAULT 'accent',
  `frequency` enum('daily','weekdays','weekly') NOT NULL DEFAULT 'daily',
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `habits`
--

INSERT INTO `habits` (`id`, `user_id`, `NAME`, `icon`, `color`, `frequency`, `is_archived`, `created_at`) VALUES
(1, 1, 'read 3 pages', '', 'accent', 'daily', 0, '2026-05-08 17:48:33'),
(2, 2, 'drink 2l of water', '⭐', 'accent', 'daily', 0, '2026-05-08 21:21:40'),
(3, 3, 'Drink 2L water', '⭐', 'purple', 'daily', 0, '2026-05-15 17:18:21'),
(4, 3, 'Guitar practice 15 mins daily', '⭐', 'accent', 'daily', 0, '2026-05-15 17:19:04'),
(5, 4, 'Drink 2L of water', '⭐', 'accent', 'daily', 0, '2026-05-15 19:31:51'),
(6, 4, 'Morning jogs', '⭐', 'accent', 'daily', 0, '2026-05-15 19:32:27');

-- --------------------------------------------------------

--
-- Table structure for table `habit_completions`
--

CREATE TABLE `habit_completions` (
  `id` int(10) UNSIGNED NOT NULL,
  `habit_id` int(10) UNSIGNED NOT NULL,
  `completed_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `habit_completions`
--

INSERT INTO `habit_completions` (`id`, `habit_id`, `completed_date`) VALUES
(29, 2, '2026-05-09'),
(35, 3, '2026-05-15'),
(39, 4, '2026-05-15'),
(45, 5, '2026-05-15'),
(51, 6, '2026-05-15');

-- --------------------------------------------------------

--
-- Table structure for table `meals`
--

CREATE TABLE `meals` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `meal_date` date NOT NULL,
  `meal_type` enum('breakfast','lunch','dinner','snack','other') NOT NULL DEFAULT 'other',
  `NAME` varchar(200) NOT NULL,
  `calories` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `protein_g` decimal(6,2) NOT NULL DEFAULT 0.00,
  `carbs_g` decimal(6,2) NOT NULL DEFAULT 0.00,
  `fat_g` decimal(6,2) NOT NULL DEFAULT 0.00,
  `fiber_g` decimal(6,2) DEFAULT NULL,
  `sugar_g` decimal(6,2) DEFAULT NULL,
  `sodium_mg` smallint(5) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `meals`
--

INSERT INTO `meals` (`id`, `user_id`, `meal_date`, `meal_type`, `NAME`, `calories`, `protein_g`, `carbs_g`, `fat_g`, `fiber_g`, `sugar_g`, `sodium_mg`, `notes`, `created_at`) VALUES
(1, 1, '2026-05-08', 'breakfast', 'Coleslaw', 200, 3.00, 1.00, 2.00, NULL, NULL, NULL, 'made coleslaw with boiled eggs sliced into it', '2026-05-08 17:47:37'),
(2, 1, '2026-05-09', 'breakfast', 'Coleslaw', 1200, 29.00, 10.00, 12.00, NULL, NULL, NULL, '', '2026-05-08 18:29:56'),
(3, 2, '2026-05-09', 'breakfast', 'coleslaw', 1200, 50.00, 25.00, 26.00, NULL, NULL, NULL, '', '2026-05-08 21:20:20'),
(4, 3, '2026-05-15', 'breakfast', 'Coleslaw', 300, 75.00, 20.00, 50.00, NULL, NULL, NULL, 'Cabbage, carrots, eggs, and cucumber.', '2026-05-15 17:17:50'),
(5, 4, '2026-05-15', 'breakfast', 'Coleslaw', 400, 75.00, 20.00, 25.00, NULL, NULL, NULL, 'Cabbage, carrots,  eggs', '2026-05-15 19:31:17');

-- --------------------------------------------------------

--
-- Table structure for table `training_sessions`
--

CREATE TABLE `training_sessions` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `NAME` varchar(150) NOT NULL DEFAULT 'Workout',
  `session_date` date NOT NULL,
  `duration_min` smallint(5) UNSIGNED DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `training_sessions`
--

INSERT INTO `training_sessions` (`id`, `user_id`, `NAME`, `session_date`, `duration_min`, `notes`, `created_at`) VALUES
(1, 1, 'upper body', '2026-05-08', 60, '', '2026-05-08 17:45:49'),
(2, 2, 'leg day', '2026-05-09', 60, '', '2026-05-08 21:19:28'),
(3, 3, 'Leg day', '2026-05-15', 60, '', '2026-05-15 17:16:24'),
(4, 4, 'Upper body', '2026-05-15', 60, '', '2026-05-15 19:30:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `NAME` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `bio` text DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `height_cm` decimal(5,2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `NAME`, `email`, `password_hash`, `bio`, `date_of_birth`, `gender`, `height_cm`, `created_at`, `updated_at`) VALUES
(1, 'Jake Something', 'jake@example.com', '$2y$10$ZFvbeQAkmJ7LBSnqp/SZge3H6lovVGB84PB0gt/RuziecC6wYG9fC', 'want to be fit.', '1994-05-11', 'male', 180.00, '2026-05-02 13:51:53', '2026-05-02 13:58:10'),
(2, 'alex', 'alex@example.com', '$2y$10$lAT1yg7NYbWDPc36wcyrIuKEU2G8loQrp8dzl4WMhlVidFvVElTHG', NULL, NULL, NULL, NULL, '2026-05-08 21:16:57', NULL),
(3, 'Francis Goals', 'francis@example.com', '$2y$10$F3Zl6xjVZ6dP30o3to5vFeff/IG3AZn6CeAcNYPS3WLOtgJ0XkNKG', 'Gotta catch em all', '2000-05-25', 'male', 167.00, '2026-05-15 17:13:06', '2026-05-15 17:21:09'),
(4, 'John Doe', 'john@example.com', '$2y$10$IkmEHhMAb4bLKZKWIb6P5efh0FdeQ07k5ZU0urEQLO0CEWC90iwq6', NULL, NULL, NULL, NULL, '2026-05-15 19:27:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_goals`
--

CREATE TABLE `user_goals` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `goal_steps` int(10) UNSIGNED NOT NULL DEFAULT 10000,
  `goal_water_ml` int(10) UNSIGNED NOT NULL DEFAULT 2500,
  `goal_sleep_h` decimal(4,1) NOT NULL DEFAULT 8.0,
  `goal_calories` int(10) UNSIGNED NOT NULL DEFAULT 2200,
  `goal_weight_kg` decimal(5,2) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_goals`
--

INSERT INTO `user_goals` (`user_id`, `goal_steps`, `goal_water_ml`, `goal_sleep_h`, `goal_calories`, `goal_weight_kg`, `updated_at`) VALUES
(1, 10000, 2500, 8.0, 2200, 84.00, NULL),
(3, 10000, 2500, 8.0, 2200, 82.00, NULL),
(4, 10000, 2500, 8.0, 2200, 85.00, NULL);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_daily_summary`
-- (See below for the actual view)
--
CREATE TABLE `v_daily_summary` (
`user_id` int(10) unsigned
,`log_date` date
,`steps` int(10) unsigned
,`water_ml` int(10) unsigned
,`sleep_hours` decimal(4,1)
,`weight_kg` decimal(5,2)
,`mood` enum('great','good','okay','bad','terrible')
,`meal_calories` decimal(27,0)
,`meal_protein_g` decimal(28,2)
,`meal_carbs_g` decimal(28,2)
,`meal_fat_g` decimal(28,2)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_habit_streaks`
-- (See below for the actual view)
--
CREATE TABLE `v_habit_streaks` (
`habit_id` int(10) unsigned
,`user_id` int(10) unsigned
,`name` varchar(150)
,`icon` varchar(10)
,`completions_last_30_days` bigint(21)
);

-- --------------------------------------------------------

--
-- Structure for view `v_daily_summary`
--
DROP TABLE IF EXISTS `v_daily_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_daily_summary`  AS SELECT `dl`.`user_id` AS `user_id`, `dl`.`log_date` AS `log_date`, `dl`.`steps` AS `steps`, `dl`.`water_ml` AS `water_ml`, `dl`.`sleep_hours` AS `sleep_hours`, `dl`.`weight_kg` AS `weight_kg`, `dl`.`mood` AS `mood`, coalesce(`m`.`total_calories`,0) AS `meal_calories`, coalesce(`m`.`total_protein`,0) AS `meal_protein_g`, coalesce(`m`.`total_carbs`,0) AS `meal_carbs_g`, coalesce(`m`.`total_fat`,0) AS `meal_fat_g` FROM (`daily_logs` `dl` left join (select `meals`.`user_id` AS `user_id`,`meals`.`meal_date` AS `meal_date`,sum(`meals`.`calories`) AS `total_calories`,sum(`meals`.`protein_g`) AS `total_protein`,sum(`meals`.`carbs_g`) AS `total_carbs`,sum(`meals`.`fat_g`) AS `total_fat` from `meals` group by `meals`.`user_id`,`meals`.`meal_date`) `m` on(`m`.`user_id` = `dl`.`user_id` and `m`.`meal_date` = `dl`.`log_date`)) ;

-- --------------------------------------------------------

--
-- Structure for view `v_habit_streaks`
--
DROP TABLE IF EXISTS `v_habit_streaks`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_habit_streaks`  AS SELECT `h`.`id` AS `habit_id`, `h`.`user_id` AS `user_id`, `h`.`NAME` AS `name`, `h`.`icon` AS `icon`, count(`hc`.`id`) AS `completions_last_30_days` FROM (`habits` `h` left join `habit_completions` `hc` on(`hc`.`habit_id` = `h`.`id` and `hc`.`completed_date` >= curdate() - interval 30 day)) WHERE `h`.`is_archived` = 0 GROUP BY `h`.`id`, `h`.`user_id`, `h`.`NAME`, `h`.`icon` ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `daily_logs`
--
ALTER TABLE `daily_logs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_date` (`user_id`,`log_date`);

--
-- Indexes for table `exercises`
--
ALTER TABLE `exercises`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_exercises_session` (`session_id`);

--
-- Indexes for table `fasting_sessions`
--
ALTER TABLE `fasting_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_fasting_user` (`user_id`);

--
-- Indexes for table `habits`
--
ALTER TABLE `habits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_habits_user` (`user_id`);

--
-- Indexes for table `habit_completions`
--
ALTER TABLE `habit_completions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_habit_date` (`habit_id`,`completed_date`);

--
-- Indexes for table `meals`
--
ALTER TABLE `meals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_meals_user` (`user_id`);

--
-- Indexes for table `training_sessions`
--
ALTER TABLE `training_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sessions_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_goals`
--
ALTER TABLE `user_goals`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `daily_logs`
--
ALTER TABLE `daily_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `exercises`
--
ALTER TABLE `exercises`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `fasting_sessions`
--
ALTER TABLE `fasting_sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `habits`
--
ALTER TABLE `habits`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `habit_completions`
--
ALTER TABLE `habit_completions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `meals`
--
ALTER TABLE `meals`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `training_sessions`
--
ALTER TABLE `training_sessions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `daily_logs`
--
ALTER TABLE `daily_logs`
  ADD CONSTRAINT `fk_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exercises`
--
ALTER TABLE `exercises`
  ADD CONSTRAINT `fk_exercises_session` FOREIGN KEY (`session_id`) REFERENCES `training_sessions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `fasting_sessions`
--
ALTER TABLE `fasting_sessions`
  ADD CONSTRAINT `fk_fasting_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `habits`
--
ALTER TABLE `habits`
  ADD CONSTRAINT `fk_habits_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `habit_completions`
--
ALTER TABLE `habit_completions`
  ADD CONSTRAINT `fk_completions_habit` FOREIGN KEY (`habit_id`) REFERENCES `habits` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meals`
--
ALTER TABLE `meals`
  ADD CONSTRAINT `fk_meals_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `training_sessions`
--
ALTER TABLE `training_sessions`
  ADD CONSTRAINT `fk_sessions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_goals`
--
ALTER TABLE `user_goals`
  ADD CONSTRAINT `fk_goals_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
