-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-12-2025 a las 20:57:13
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `database`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(60) NOT NULL,
  `pass_hash` varchar(255) NOT NULL,
  `role` enum('admin','superadmin') NOT NULL DEFAULT 'admin',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `pass_hash`, `role`, `is_active`, `created_at`) VALUES
(1, 'VeronicaNatasha', '$2y$10$F5wtJ1M9Ls6kBFG0rkHsZOA3941rVSwJaRShPEDRuFydctISQStIK', 'admin', 1, '2025-12-27 21:53:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `booking_requests`
--

CREATE TABLE `booking_requests` (
  `id` int(11) NOT NULL,
  `model_id` int(11) DEFAULT NULL,
  `name` varchar(160) NOT NULL,
  `company` varchar(160) DEFAULT NULL,
  `email` varchar(160) NOT NULL,
  `phone` varchar(60) DEFAULT NULL,
  `job_type` varchar(80) NOT NULL,
  `event_date` date DEFAULT NULL,
  `budget_range` varchar(80) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('nuevo','respondido','cerrado') NOT NULL DEFAULT 'nuevo',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `catalog`
--

CREATE TABLE `catalog` (
  `id` int(11) NOT NULL,
  `title` varchar(160) NOT NULL,
  `subtitle` varchar(160) NOT NULL,
  `category` varchar(50) NOT NULL,
  `video_url` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `access_level` enum('free','premium') NOT NULL DEFAULT 'free'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `catalog`
--

INSERT INTO `catalog` (`id`, `title`, `subtitle`, `category`, `video_url`, `created_at`, `updated_at`, `access_level`) VALUES
(5, 'pasarela profee', 'genesis', 'pasarela', 'https://youtu.be/L_JgpK1bEAE?si=wu6AeYqKlJugQCXG', '2025-12-27 23:05:13', '2025-12-27 23:05:13', 'free'),
(6, 'curso de comunicacion', 'taller de oratoria', 'redes', 'https://youtu.be/r2qMXxMU0Ns?si=GPW96_NH48xPq9AD', '2025-12-28 17:51:27', '2025-12-28 19:34:52', 'free'),
(7, 'video prueba', 'auto limpieza', 'maquillaje', 'https://youtube.com/shorts/wpejTxoakVg?si=rPRErJ1XUbk-wKLT', '2025-12-28 19:35:35', '2025-12-28 20:14:17', 'free');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `home_courses`
--

CREATE TABLE `home_courses` (
  `id` int(11) NOT NULL,
  `course_key` varchar(50) NOT NULL,
  `card_title` varchar(160) NOT NULL,
  `card_desc` varchar(255) NOT NULL,
  `subtitle` varchar(160) NOT NULL,
  `modal_title` varchar(160) NOT NULL,
  `video_url` varchar(255) NOT NULL,
  `duration` varchar(60) NOT NULL DEFAULT '3 Meses',
  `modality` varchar(60) NOT NULL DEFAULT 'Presencial',
  `modules_json` text NOT NULL,
  `benefits_json` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `access_level` enum('free','premium') NOT NULL DEFAULT 'free'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `home_courses`
--

INSERT INTO `home_courses` (`id`, `course_key`, `card_title`, `card_desc`, `subtitle`, `modal_title`, `video_url`, `duration`, `modality`, `modules_json`, `benefits_json`, `created_at`, `updated_at`, `access_level`) VALUES
(1, 'pasarela', 'Pasarela Pro', 'Técnicas avanzadas de desplazamiento, pivot y manejo de escena para desfiles de alta gama.', 'Técnicas de Alta Gama', 'Pasarela Profesional', 'https://youtu.be/L_JgpK1bEAE?si=wu6AeYqKlJugQCXG', '5 Meses', 'Presencial', '[\"Postura y alineación corporal\",\"Giros, pivots y técnica de manos\",\"Manejo de accesorios\",\"Expresión facial\"]', '[\"Diploma certificado\",\"Acceso a castings\",\"Grabación de prácticas\"]', '2025-12-27 19:25:19', '2025-12-27 23:07:04', 'free'),
(2, 'fotopose', 'Foto Pose', 'Domina tu imagen ante la cámara, aprende ángulos y gestión de expresiones para editoriales.', 'Dominio de Cámara', 'Foto Pose & Editorial', 'https://youtu.be/vXitf5APhMQ?si=QrqfkFJA4zNMxYv8', '0 Meses', 'Presencial', '[\"Psicología de la imagen\",\"Ángulos faciales\",\"Uso de la luz\",\"Posado dinámico\"]', '[\"Shooting incluido\",\"Retoque digital\",\"Portafolio digital\"]', '2025-12-27 19:25:19', '2025-12-28 01:41:36', 'free'),
(3, 'marca', 'Marca Personal', 'Protocolo, oratoria y gestión de redes sociales para convertirte en un referente de la industria.', 'Tu Negocio como Modelo', 'Marca Personal & Redes', 'https://youtu.be/kewNvAT9Npw?si=M4HZyZDFtUVJoeTn', '3 Meses', 'Presencial', '[\"Estrategia Instagram\\/TikTok\",\"Oratoria\",\"Protocolo y etiqueta\",\"Negociación\"]', '[\"Asesoría de imagen\",\"Plan de contenidos\",\"Networking\"]', '2025-12-27 19:25:19', '2025-12-28 01:43:17', 'free');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `username` varchar(60) DEFAULT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `ip`, `username`, `success`, `created_at`) VALUES
(1, '::1', 'VeronicaNatasha', 1, '2025-12-27 22:01:30'),
(2, '::1', 'VeronicaNatasha', 1, '2025-12-27 22:55:04'),
(3, '::1', 'VeronicaNatasha', 1, '2025-12-27 22:56:41'),
(4, '::1', 'VeronicaNatasha', 1, '2025-12-27 22:57:56'),
(5, '::1', 'VeronicaNatasha', 1, '2025-12-27 22:58:04'),
(6, '::1', 'VeronicaNatasha', 1, '2025-12-27 23:09:53'),
(7, '::1', 'VeronicaNatasha', 1, '2025-12-27 23:15:08'),
(8, '::1', 'VeronicaNatasha', 1, '2025-12-27 23:20:27'),
(9, '::1', 'VeronicaNatasha', 1, '2025-12-28 02:38:26'),
(10, '::1', 'VeronicaNatasha', 1, '2025-12-28 02:44:32'),
(11, '::1', 'VeronicaNatasha', 0, '2025-12-28 02:49:29'),
(12, '::1', 'VeronicaNatasha', 0, '2025-12-28 02:49:34'),
(13, '::1', 'VeronicaNatasha', 1, '2025-12-28 02:51:13'),
(14, '::1', 'VeronicaNatasha', 1, '2025-12-28 02:55:29'),
(15, '::1', 'VeronicaNatasha', 1, '2025-12-28 02:55:57'),
(16, '::1', 'VeronicaNatasha', 1, '2025-12-28 02:56:06'),
(17, '::1', 'VeronicaNatasha', 1, '2025-12-28 02:56:14'),
(18, '::1', 'VeronicaNatasha', 1, '2025-12-28 04:56:39'),
(19, '::1', 'VeronicaNatasha', 1, '2025-12-28 17:34:08'),
(20, '::1', 'VeronicaNatasha', 1, '2025-12-28 17:43:22'),
(21, '::1', 'VeronicaNatasha', 1, '2025-12-28 17:43:40'),
(22, '::1', 'VeronicaNatasha', 1, '2025-12-28 17:48:30'),
(23, '::1', 'VeronicaNatasha', 1, '2025-12-28 19:27:34'),
(24, '::1', 'VeronicaNatasha', 1, '2025-12-28 19:33:35'),
(25, '::1', 'VeronicaNatasha', 1, '2025-12-28 20:06:52'),
(26, '::1', 'VeronicaNatasha', 1, '2025-12-29 19:30:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `models`
--

CREATE TABLE `models` (
  `id` int(11) NOT NULL,
  `slug` varchar(160) NOT NULL,
  `stage_name` varchar(120) NOT NULL,
  `first_name` varchar(120) DEFAULT NULL,
  `last_name` varchar(120) DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `tags_json` text NOT NULL,
  `bio` varchar(700) NOT NULL,
  `availability` enum('disponible','en_campania','no_disponible') NOT NULL DEFAULT 'disponible',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `height_cm` smallint(6) DEFAULT NULL,
  `bust_cm` smallint(6) DEFAULT NULL,
  `waist_cm` smallint(6) DEFAULT NULL,
  `hips_cm` smallint(6) DEFAULT NULL,
  `shoe_eu` smallint(6) DEFAULT NULL,
  `eye_color` varchar(60) DEFAULT NULL,
  `hair_color` varchar(60) DEFAULT NULL,
  `city` varchar(120) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_photos`
--

CREATE TABLE `model_photos` (
  `id` int(11) NOT NULL,
  `model_id` int(11) NOT NULL,
  `img_path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `premium_access`
--

CREATE TABLE `premium_access` (
  `id` int(11) NOT NULL,
  `email` varchar(160) NOT NULL,
  `access_code` varchar(64) NOT NULL,
  `status` enum('activo','vencido','bloqueado') NOT NULL DEFAULT 'activo',
  `starts_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `role` varchar(120) NOT NULL,
  `category` varchar(50) NOT NULL,
  `img_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `staff`
--

INSERT INTO `staff` (`id`, `name`, `role`, `category`, `img_path`, `created_at`, `updated_at`) VALUES
(9, 'Verobica basso', 'Modelaje inclusivo', 'veronica', '/uploads/staff/staff_1766944196_8e5fa71dff6b.jpg', '2025-12-28 17:49:56', '2025-12-28 17:49:56'),
(10, 'prueba profe', 'maquilladora profesiona', 'maquillaje', '/uploads/staff/staff_1766950563_df4d178e819e.jpg', '2025-12-28 19:36:03', '2025-12-28 19:36:03');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indices de la tabla `booking_requests`
--
ALTER TABLE `booking_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_booking_model` (`model_id`),
  ADD KEY `idx_booking_status` (`status`);

--
-- Indices de la tabla `catalog`
--
ALTER TABLE `catalog`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `home_courses`
--
ALTER TABLE `home_courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_key` (`course_key`);

--
-- Indices de la tabla `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ip_time` (`ip`,`created_at`),
  ADD KEY `idx_user_time` (`username`,`created_at`);

--
-- Indices de la tabla `models`
--
ALTER TABLE `models`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_models_slug` (`slug`),
  ADD KEY `idx_models_active` (`is_active`),
  ADD KEY `idx_models_category` (`category`),
  ADD KEY `idx_models_featured` (`is_featured`),
  ADD KEY `idx_models_availability` (`availability`);

--
-- Indices de la tabla `model_photos`
--
ALTER TABLE `model_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_photos_model` (`model_id`);

--
-- Indices de la tabla `premium_access`
--
ALTER TABLE `premium_access`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_code` (`access_code`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_status` (`status`);

--
-- Indices de la tabla `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `booking_requests`
--
ALTER TABLE `booking_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `catalog`
--
ALTER TABLE `catalog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `home_courses`
--
ALTER TABLE `home_courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `models`
--
ALTER TABLE `models`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `model_photos`
--
ALTER TABLE `model_photos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `premium_access`
--
ALTER TABLE `premium_access`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `booking_requests`
--
ALTER TABLE `booking_requests`
  ADD CONSTRAINT `fk_booking_model` FOREIGN KEY (`model_id`) REFERENCES `models` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `model_photos`
--
ALTER TABLE `model_photos`
  ADD CONSTRAINT `fk_photos_model` FOREIGN KEY (`model_id`) REFERENCES `models` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
