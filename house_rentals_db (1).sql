-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 16, 2025 at 04:23 PM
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
-- Database: `house_rentals_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `application_id` int(11) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `rental_id` int(11) NOT NULL,
  `tenant_id` int(11) NOT NULL,
  `date` datetime(6) NOT NULL,
  `message` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_group`
--

CREATE TABLE `auth_group` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_group_permissions`
--

CREATE TABLE `auth_group_permissions` (
  `id` bigint(20) NOT NULL,
  `group_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `auth_permission`
--

CREATE TABLE `auth_permission` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `content_type_id` int(11) NOT NULL,
  `codename` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `auth_permission`
--

INSERT INTO `auth_permission` (`id`, `name`, `content_type_id`, `codename`) VALUES
(1, 'Can add log entry', 1, 'add_logentry'),
(2, 'Can change log entry', 1, 'change_logentry'),
(3, 'Can delete log entry', 1, 'delete_logentry'),
(4, 'Can view log entry', 1, 'view_logentry'),
(5, 'Can add permission', 2, 'add_permission'),
(6, 'Can change permission', 2, 'change_permission'),
(7, 'Can delete permission', 2, 'delete_permission'),
(8, 'Can view permission', 2, 'view_permission'),
(9, 'Can add group', 3, 'add_group'),
(10, 'Can change group', 3, 'change_group'),
(11, 'Can delete group', 3, 'delete_group'),
(12, 'Can view group', 3, 'view_group'),
(13, 'Can add content type', 4, 'add_contenttype'),
(14, 'Can change content type', 4, 'change_contenttype'),
(15, 'Can delete content type', 4, 'delete_contenttype'),
(16, 'Can view content type', 4, 'view_contenttype'),
(17, 'Can add session', 5, 'add_session'),
(18, 'Can change session', 5, 'change_session'),
(19, 'Can delete session', 5, 'delete_session'),
(20, 'Can view session', 5, 'view_session'),
(21, 'Can add landlord', 6, 'add_landlord'),
(22, 'Can change landlord', 6, 'change_landlord'),
(23, 'Can delete landlord', 6, 'delete_landlord'),
(24, 'Can view landlord', 6, 'view_landlord'),
(25, 'Can add tenants', 7, 'add_tenants'),
(26, 'Can change tenants', 7, 'change_tenants'),
(27, 'Can delete tenants', 7, 'delete_tenants'),
(28, 'Can view tenants', 7, 'view_tenants'),
(29, 'Can add rentals', 8, 'add_rentals'),
(30, 'Can change rentals', 8, 'change_rentals'),
(31, 'Can delete rentals', 8, 'delete_rentals'),
(32, 'Can view rentals', 8, 'view_rentals'),
(33, 'Can add payments', 9, 'add_payments'),
(34, 'Can change payments', 9, 'change_payments'),
(35, 'Can delete payments', 9, 'delete_payments'),
(36, 'Can view payments', 9, 'view_payments'),
(37, 'Can add applications', 10, 'add_applications'),
(38, 'Can change applications', 10, 'change_applications'),
(39, 'Can delete applications', 10, 'delete_applications'),
(40, 'Can view applications', 10, 'view_applications');

-- --------------------------------------------------------

--
-- Table structure for table `django_admin_log`
--

CREATE TABLE `django_admin_log` (
  `id` int(11) NOT NULL,
  `action_time` datetime(6) NOT NULL,
  `object_id` longtext DEFAULT NULL,
  `object_repr` varchar(200) NOT NULL,
  `action_flag` smallint(5) UNSIGNED NOT NULL CHECK (`action_flag` >= 0),
  `change_message` longtext NOT NULL,
  `content_type_id` int(11) DEFAULT NULL,
  `user_id` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `django_content_type`
--

CREATE TABLE `django_content_type` (
  `id` int(11) NOT NULL,
  `app_label` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `django_content_type`
--

INSERT INTO `django_content_type` (`id`, `app_label`, `model`) VALUES
(1, 'admin', 'logentry'),
(3, 'auth', 'group'),
(2, 'auth', 'permission'),
(4, 'contenttypes', 'contenttype'),
(10, 'rentals_app', 'applications'),
(6, 'rentals_app', 'landlord'),
(9, 'rentals_app', 'payments'),
(8, 'rentals_app', 'rentals'),
(7, 'rentals_app', 'tenants'),
(5, 'sessions', 'session');

-- --------------------------------------------------------

--
-- Table structure for table `django_migrations`
--

CREATE TABLE `django_migrations` (
  `id` bigint(20) NOT NULL,
  `app` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `applied` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `django_migrations`
--

INSERT INTO `django_migrations` (`id`, `app`, `name`, `applied`) VALUES
(1, 'contenttypes', '0001_initial', '2025-11-02 11:33:11.754107'),
(2, 'contenttypes', '0002_remove_content_type_name', '2025-11-02 11:33:11.819764'),
(3, 'auth', '0001_initial', '2025-11-02 11:33:11.999908'),
(4, 'auth', '0002_alter_permission_name_max_length', '2025-11-02 11:33:12.048636'),
(5, 'auth', '0003_alter_user_email_max_length', '2025-11-02 11:33:12.060281'),
(6, 'auth', '0004_alter_user_username_opts', '2025-11-02 11:33:12.068719'),
(7, 'auth', '0005_alter_user_last_login_null', '2025-11-02 11:33:12.078001'),
(8, 'auth', '0006_require_contenttypes_0002', '2025-11-02 11:33:12.080358'),
(9, 'auth', '0007_alter_validators_add_error_messages', '2025-11-02 11:33:12.088657'),
(10, 'auth', '0008_alter_user_username_max_length', '2025-11-02 11:33:12.095902'),
(11, 'auth', '0009_alter_user_last_name_max_length', '2025-11-02 11:33:12.107011'),
(12, 'auth', '0010_alter_group_name_max_length', '2025-11-02 11:33:12.120742'),
(13, 'auth', '0011_update_proxy_permissions', '2025-11-02 11:33:12.128594'),
(14, 'auth', '0012_alter_user_first_name_max_length', '2025-11-02 11:33:12.136928'),
(15, 'rentals_app', '0001_initial', '2025-11-02 11:33:12.560577'),
(16, 'admin', '0001_initial', '2025-11-02 11:33:12.662678'),
(17, 'admin', '0002_logentry_remove_auto_add', '2025-11-02 11:33:12.671055'),
(18, 'admin', '0003_logentry_add_action_flag_choices', '2025-11-02 11:33:12.680025'),
(19, 'rentals_app', '0002_remove_applications_rental_id_and_more', '2025-11-02 11:33:13.832338'),
(20, 'rentals_app', '0003_applications_date', '2025-11-02 11:33:13.852643'),
(21, 'rentals_app', '0004_rentals_date', '2025-11-02 11:33:13.872655'),
(22, 'rentals_app', '0005_rename_location_rentals_property', '2025-11-02 11:33:13.890580'),
(23, 'rentals_app', '0006_rentals_description', '2025-11-02 11:33:13.913555'),
(24, 'rentals_app', '0007_rentals_image', '2025-11-02 11:33:13.932748'),
(25, 'rentals_app', '0008_applications_message', '2025-11-02 11:33:13.954993'),
(26, 'sessions', '0001_initial', '2025-11-02 11:33:13.992242');

-- --------------------------------------------------------

--
-- Table structure for table `django_session`
--

CREATE TABLE `django_session` (
  `session_key` varchar(40) NOT NULL,
  `session_data` longtext NOT NULL,
  `expire_date` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `django_session`
--

INSERT INTO `django_session` (`session_key`, `session_data`, `expire_date`) VALUES
('1s8oupyn3zqjqgw9j9ppe1r7xwvbesaw', '.eJxVjDkOwjAQAP-yNbI2jvGRkj5vsHZ94ACypTipEH9HkVJAOzOaN3jat-L3nla_RJhggMsvYwrPVA8RH1TvTYRWt3VhcSTitF3MLabX7Wz_BoV6gQlCDFY5liNqrTKOxJiTNnx1zgS0ZojIhixLPVpJqFwiNpmJZEyOjIXPF-KvODI:1vKdvw:lWEuzTf5C3_xXxk8wXhMtDcu5TXYAWMKcghGjx7iHq4', '2025-11-30 14:40:52.057113');

-- --------------------------------------------------------

--
-- Table structure for table `landlords`
--

CREATE TABLE `landlords` (
  `id` bigint(20) NOT NULL,
  `password` varchar(128) NOT NULL,
  `last_login` datetime(6) DEFAULT NULL,
  `is_superuser` tinyint(1) NOT NULL,
  `username` varchar(150) NOT NULL,
  `first_name` varchar(150) NOT NULL,
  `last_name` varchar(150) NOT NULL,
  `email` varchar(254) NOT NULL,
  `is_staff` tinyint(1) NOT NULL,
  `is_active` tinyint(1) NOT NULL,
  `date_joined` datetime(6) NOT NULL,
  `phone_number` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `landlords`
--

INSERT INTO `landlords` (`id`, `password`, `last_login`, `is_superuser`, `username`, `first_name`, `last_name`, `email`, `is_staff`, `is_active`, `date_joined`, `phone_number`) VALUES
(1, 'pbkdf2_sha256$600000$hbrEGrCvKq9AcChmm7KszY$e/Gce3WDmtJ2UmxqIp2ECpyMgabydQkZ573f/MXfVp4=', '2025-11-16 14:40:52.053379', 0, 'saitama', '', '', 'meditrackproject20@gmail.com', 0, 1, '2025-11-02 11:34:15.198715', 'saitama');

-- --------------------------------------------------------

--
-- Table structure for table `landlords_groups`
--

CREATE TABLE `landlords_groups` (
  `id` bigint(20) NOT NULL,
  `landlord_id` bigint(20) NOT NULL,
  `group_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `landlords_user_permissions`
--

CREATE TABLE `landlords_user_permissions` (
  `id` bigint(20) NOT NULL,
  `landlord_id` bigint(20) NOT NULL,
  `permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `rent_amount` int(11) NOT NULL,
  `amount_paid` int(11) NOT NULL,
  `balance_due` int(11) NOT NULL,
  `tenant_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rentals`
--

CREATE TABLE `rentals` (
  `rental_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `property` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` enum('available','occupied','inactive') DEFAULT 'available',
  `landlord_id` bigint(20) NOT NULL,
  `date` datetime(6) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rentals`
--

INSERT INTO `rentals` (`rental_id`, `title`, `property`, `price`, `status`, `landlord_id`, `date`, `description`, `image`) VALUES
(2, 'Bahay sa bundok', 'Apartment 69', 5000.00, 'available', 1, '2025-11-02 12:20:27.481279', 'Malamok at malamig pero mura', 'images/kubo_46df4LQ.jpg'),
(3, 'Bahay ni Isko', 'Apateu apateu', 20000.00, 'available', 1, '2025-11-02 12:22:37.973927', 'Mabanas dine, bumili ka na laang ng electric fan mo', 'images/desyerto_bahay.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `tenant_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'inactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tenants`
--

INSERT INTO `tenants` (`tenant_id`, `name`, `email`, `phone_number`, `password`, `status`) VALUES
(1, 'jomar', 'jomarmelendrez18@gmail.com', '0987654321', 'a31e13ec8ee87cc11d759d87fb32d4c5', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`application_id`),
  ADD KEY `applications_rental_id_085925d1_fk_rentals_rental_id` (`rental_id`),
  ADD KEY `applications_tenant_id_01e2dd07_fk_tenants_tenant_id` (`tenant_id`);

--
-- Indexes for table `auth_group`
--
ALTER TABLE `auth_group`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `auth_group_permissions`
--
ALTER TABLE `auth_group_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `auth_group_permissions_group_id_permission_id_0cd325b0_uniq` (`group_id`,`permission_id`),
  ADD KEY `auth_group_permissio_permission_id_84c5c92e_fk_auth_perm` (`permission_id`);

--
-- Indexes for table `auth_permission`
--
ALTER TABLE `auth_permission`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `auth_permission_content_type_id_codename_01ab375a_uniq` (`content_type_id`,`codename`);

--
-- Indexes for table `django_admin_log`
--
ALTER TABLE `django_admin_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `django_admin_log_content_type_id_c4bce8eb_fk_django_co` (`content_type_id`),
  ADD KEY `django_admin_log_user_id_c564eba6_fk_landlords_id` (`user_id`);

--
-- Indexes for table `django_content_type`
--
ALTER TABLE `django_content_type`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `django_content_type_app_label_model_76bd3d3b_uniq` (`app_label`,`model`);

--
-- Indexes for table `django_migrations`
--
ALTER TABLE `django_migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `django_session`
--
ALTER TABLE `django_session`
  ADD PRIMARY KEY (`session_key`),
  ADD KEY `django_session_expire_date_a5c62663` (`expire_date`);

--
-- Indexes for table `landlords`
--
ALTER TABLE `landlords`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `landlords_groups`
--
ALTER TABLE `landlords_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `landlords_groups_landlord_id_group_id_6470d33e_uniq` (`landlord_id`,`group_id`),
  ADD KEY `landlords_groups_group_id_1358c61a_fk_auth_group_id` (`group_id`);

--
-- Indexes for table `landlords_user_permissions`
--
ALTER TABLE `landlords_user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `landlords_user_permissio_landlord_id_permission_i_0bc96df7_uniq` (`landlord_id`,`permission_id`),
  ADD KEY `landlords_user_permi_permission_id_9c5158ae_fk_auth_perm` (`permission_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `payments_tenant_id_cbcc3e33_fk_tenants_tenant_id` (`tenant_id`);

--
-- Indexes for table `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`rental_id`),
  ADD KEY `rentals_landlord_id_f1aca320_fk_landlords_id` (`landlord_id`);

--
-- Indexes for table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`tenant_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `application_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auth_group`
--
ALTER TABLE `auth_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auth_group_permissions`
--
ALTER TABLE `auth_group_permissions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `auth_permission`
--
ALTER TABLE `auth_permission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `django_admin_log`
--
ALTER TABLE `django_admin_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `django_content_type`
--
ALTER TABLE `django_content_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `django_migrations`
--
ALTER TABLE `django_migrations`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `landlords`
--
ALTER TABLE `landlords`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `landlords_groups`
--
ALTER TABLE `landlords_groups`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `landlords_user_permissions`
--
ALTER TABLE `landlords_user_permissions`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rentals`
--
ALTER TABLE `rentals`
  MODIFY `rental_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tenants`
--
ALTER TABLE `tenants`
  MODIFY `tenant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_rental_id_085925d1_fk_rentals_rental_id` FOREIGN KEY (`rental_id`) REFERENCES `rentals` (`rental_id`),
  ADD CONSTRAINT `applications_tenant_id_01e2dd07_fk_tenants_tenant_id` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`tenant_id`);

--
-- Constraints for table `auth_group_permissions`
--
ALTER TABLE `auth_group_permissions`
  ADD CONSTRAINT `auth_group_permissio_permission_id_84c5c92e_fk_auth_perm` FOREIGN KEY (`permission_id`) REFERENCES `auth_permission` (`id`),
  ADD CONSTRAINT `auth_group_permissions_group_id_b120cbf9_fk_auth_group_id` FOREIGN KEY (`group_id`) REFERENCES `auth_group` (`id`);

--
-- Constraints for table `auth_permission`
--
ALTER TABLE `auth_permission`
  ADD CONSTRAINT `auth_permission_content_type_id_2f476e4b_fk_django_co` FOREIGN KEY (`content_type_id`) REFERENCES `django_content_type` (`id`);

--
-- Constraints for table `django_admin_log`
--
ALTER TABLE `django_admin_log`
  ADD CONSTRAINT `django_admin_log_content_type_id_c4bce8eb_fk_django_co` FOREIGN KEY (`content_type_id`) REFERENCES `django_content_type` (`id`),
  ADD CONSTRAINT `django_admin_log_user_id_c564eba6_fk_landlords_id` FOREIGN KEY (`user_id`) REFERENCES `landlords` (`id`);

--
-- Constraints for table `landlords_groups`
--
ALTER TABLE `landlords_groups`
  ADD CONSTRAINT `landlords_groups_group_id_1358c61a_fk_auth_group_id` FOREIGN KEY (`group_id`) REFERENCES `auth_group` (`id`),
  ADD CONSTRAINT `landlords_groups_landlord_id_7a96a192_fk_landlords_id` FOREIGN KEY (`landlord_id`) REFERENCES `landlords` (`id`);

--
-- Constraints for table `landlords_user_permissions`
--
ALTER TABLE `landlords_user_permissions`
  ADD CONSTRAINT `landlords_user_permi_permission_id_9c5158ae_fk_auth_perm` FOREIGN KEY (`permission_id`) REFERENCES `auth_permission` (`id`),
  ADD CONSTRAINT `landlords_user_permissions_landlord_id_79ff8aae_fk_landlords_id` FOREIGN KEY (`landlord_id`) REFERENCES `landlords` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_tenant_id_cbcc3e33_fk_tenants_tenant_id` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`tenant_id`);

--
-- Constraints for table `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `rentals_landlord_id_f1aca320_fk_landlords_id` FOREIGN KEY (`landlord_id`) REFERENCES `landlords` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
