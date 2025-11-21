-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 04, 2025 at 04:11 AM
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
-- Database: `hotelsystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `images` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `fullname`, `email`, `password`, `phone`, `images`, `created_at`) VALUES
(1, 'Kirito Shrestha', 'kirito@gmail.com', '$2y$10$d3/Xi.9WUgQN4kyKUlGfUuz2yDqgRxFUJ8WAv..aROjAsuR3G7uya', '9805876543', 'uploads/admin_6794edd82515d2.39677162.jpg', '2025-01-25 13:45:01'),
(2, 'Anish Shrestha', 'anishshrestha09@gmail.com', '$2y$10$VBlqfLSVwq9fwoDWnhSv7eZDgdu.1OA0ZwxYNCwLBuwuR5KMtbO1m', '9818184662', NULL, '2025-01-27 09:51:50'),
(4, 'Anish shrestha', 'anishshrestha2007@gmail.com', 'anish@123', '9818184662', '', '2025-03-11 07:50:33'),
(5, 'Aasish Thapa Magar', 'aashish123@gmail.com', 'aashish123', '9860394514', '', '2025-03-11 07:52:07');

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `hotel_id` int(11) NOT NULL,
  `hotel_name` varchar(255) NOT NULL,
  `hotel_email` varchar(255) NOT NULL,
  `hotel_address` varchar(255) NOT NULL,
  `hotel_contact` varchar(20) NOT NULL,
  `description` text DEFAULT NULL,
  `photos` varchar(255) NOT NULL,
  `ratings` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`hotel_id`, `hotel_name`, `hotel_email`, `hotel_address`, `hotel_contact`, `description`, `photos`, `ratings`) VALUES
(2, 'Hotel Thamel House', 'hotelthamelhouse@gmail.com', 'Kathmandu, Nepal', '0614660427', 'Hotel Thamel House offers a unique blend of traditional Newari architecture and modern amenities in the heart of Kathmandu\'s bustling Thamel district. The hotel is housed in a meticulously preserved 150-year-old Newari building, featuring exquisite craftsmanship, including the iconic peacock window, or \"mayur jhya.\" This dedication to heritage provides guests with an immersive experience of authentic Newari and Nepali hospitality. ', 'thamel.jpg', NULL),
(3, 'Tiger Mountain Pokhara Lodge', 'tigermountain@gmail.com', 'Tiger Mountain Pokhara Lodge, Kandani Danda Pokhara ', '0166122200', 'Tiger Mountain sets standards for comfortable Pokhara hotels. It is 30 minutes from Pokhara; on a hilltop ridge, with panoramic mountain views. With its relaxed atmosphere, sustainable-tourism and conservation ethos, the lodge is a unique haven in Nepal. The lodge has won awards including PATA Heritage and Culture Gold Award. With just 18 rooms, it provides comfort and attention to personal service. An ideal base for walks, day hikes, local culture, massage, yoga, birding, sightseeing and good food. Free Wifi is available in public rooms. Independently audited, the lodge has achieved Gold Standard in the GSTC Travelife Sustainability Audit. People are at the core of every lodge or hotel - over 85% of our staff have been with the lodge since our start, twenty years ago, in October 1998. They are the most precious asset and always strive to ensure every guest has a special time at the lodge.', 'tiger.jpg', NULL),
(4, 'Waterfront Resort by KGH Group', 'waterfrontresort@gmail.com', 'Waterfront Resort by KGH Group, Lakeside Rd, Pokhara 33700', '9801166303', 'Overlooking Phewa Lake, this waterfront hotel is also 6 km from Pokhara Airport and 10 km from the World Peace Pagoda.\r\nThe airy rooms, most with lake-view balconies, come with Wi-Fi, flat-screen TVs and desks, as well as tea and coffeemaking facilities; some also have minibars. Suites add separate lounges. Room service is available.\r\nThere are 2 informal restaurants, and there\'s terrace dining, plus a coffee bar. Other amenities include an outdoor pool and a business center. Horseback riding, paragliding and bicycle rentals are available, as are breakfast and parking.', 'w.jpg', NULL),
(5, 'Landmark Pokhara', 'landmark@gmail.com', 'Lakeside Rd 6, Pokhara 33700', '0166122200', 'Housed in a building made from handmade brick and carved wood, this upmarket hotel is a 3-minute walk from the freshwater Phewa Lake, 4 km from the Patale Chango waterfall and 8 km from Shanti Stupa, a Buddhist monument.\r\nThe warmly decorated rooms feature hand-carved wood furnishings, and come with free Wi-Fi and flat-screens, plus tea and coffeemaking facilities. Upgraded rooms add views of the mountains or the lake. Suites add living areas and sleep up to 4 guests.\r\nBreakfast and parking are complimentary. Other amenities include an open-air restaurant, a cosy bar and a cafe. There\'s also a spa, a garden and a terrace.', 'land.jpg', NULL),
(6, 'Hotel Himalayan Inn', 'hotelhimalayan@gmail.com', ' Lakeside Rd 6, Pokhara ', '0614660427', 'Set among businesses, this down-to-earth hotel is 15 minutes’ walk from Basundhara Park, 7 km from Pokhara International Airport and 11 km from Jaljala Waterfalls.\r\nThe snug, warmly decorated rooms provide TVs and air conditioning, as well as en suite wet rooms or bathrooms. Room service is offered 24/7.\r\nParking and Wi-Fi are available. There are 2 informal restaurants.', 'himalayan.jpg', NULL),
(7, 'Hotel Bhaktapur Inn', 'hotelbhaktapur@gmail.com', 'Hotel Bhaktapur Inn, Byasi -2', '0166122204', 'Set in a residential area, this casual hotel with views of the Himalayas is 12 km from Patan Darbar Square and 15 km from the Narayanhiti Palace Museum. Tribhuvan International Airport is 11 km away.\r\nDown-to-earth rooms with exposed-brick walls feature TVs, fans and en suite wet rooms. Some have balconies.\r\nThere\'s an unassuming restaurant with a rooftop terrace and mountain views. Breakfast is available.', 'b1.jpg', NULL),
(8, 'Ramada by Wyndham', 'ramada@gmail.com', 'Kathmandu Dhumbarahi, Dhumbarahi Road kathmandu', '0143772981', 'This upscale hotel is 3 km from Pashupatinath Temple, 4 km from the landmark Boudha Stupa shrine and 5 km from Tribhuvan International Airport.\r\nWarm, elegant rooms have Wi-Fi, flat-screens and minifridges, as well as tea and coffeemaking facilities. Upgraded rooms add city views and/or sitting areas. Suites offer separate living spaces and/or whirlpool baths. There\'s 24/7 room service.\r\nAmenities include a coffee shop, a relaxed lounge, 2 bars (1 poolside), and a restaurant serving Italian and Chinese cuisine, plus a hot tub and an outdoor pool surrounded by sunloungers. There\'s also a gym with a sauna and a steam room. Breakfast is available.', 'ramada.jpg', NULL),
(9, 'The Everest Hotel', 'everesthotel@gmail.com', 'Madan Bhandari Road, Kathmandu', '0147901000', 'Among shops and eateries in Bogati Tol, this sophisticated hotel is 4 km from Tribhuvan International Airport and 14 km from Shivapuri Nagarjun National Park.\r\nThe conservatively decorated rooms feature flat-screen TVs, Wi-Fi access, minifridges, and tea and coffeemaking facilities. Some have sofas; suites add separate living areas. Club-level quarters offer freebies such as airport transfers and breakfast.\r\nAmenities include an old-world bar, a casual cafe and 2 refined restaurants (1 for Chinese fare), plus an outdoor pool with a poolside bar. There\'s also a barbershop, a fitness room and a business centre. Airport shuttles are available. ', 'everest.jpg', NULL),
(10, 'Hotel Bhadgaon', 'hotelbhadgaon@gmail.com', 'Barahisthan, Bhaktapur 44800', '0166200380', 'n a commercial and residential area off the Araniko Highway, this relaxed hotel is a 10-minute walk from Nyatapola Temple, 12 minutes on foot from 55 Windows Palace and 1 km from Bhaktapur Durbar Square.\r\nWarmly decorated, woodsy rooms have Wi-Fi, TVs, minibars and kettles. Upgraded rooms add balconies.\r\nAmenities include an outdoor pool, a spa and a gym, as well as a restaurant and a poolside bar. Breakfast and parking are available.', 'bhadgon.jpg', NULL),
(11, 'The Malla Hotel', 'hemallahotel@gmail.com', 'Lekhnath Marg, Kathmandu ', '0145183850', 'This relaxed hotel in a lively commercial area is 4 km from Swayambhunath, a temple and 1 km from the Garden of Dreams. The nearest bus stop is a 1-minute walk away.\r\nThe casual rooms feature flat-screen TVs, minifridges and garden views.\r\nAmenities include a business centre and a meeting room, as well as a bar and 3 restaurants. There\'s also an outdoor pool, a garden and a spa area with a gym and a sauna.', 'malla.jpg', NULL),
(12, 'Landmark Kathmandu', 'landmarkkathmandu@gmail.com', 'Durbar Marg, Kathmandu', '0145450860', 'In an area filled with businesses and shops, this informal hotel is an 11-minute walk from Narayanhiti Palace Museum, 5 minutes on foot from the Garden of Dreams and 5 km from Tribhuvan International Airport.\r\nAiry, warmly furnished rooms provide TVs, Wi-Fi, and tea and coffeemaking facilities, in addition to safes, air conditioning and en suite bathrooms.\r\nBreakfast is served in a relaxed restaurant/bar.', 'la.jpg', NULL),
(13, 'Hotel Yak & Yeti', 'yakandyeti@gmail.com', 'Durbar Marg, Kathmandu ', '0142489990', 'This plush hotel is 4 km from both Tribhuvan International Airport and Pashupatinath Temple, a UNESCO World Heritage Site.\r\nBright rooms offer free Wi-Fi, flat-screen TVs and minibars, plus tea and coffeemaking facilities. Elegant suites add living rooms and free access to the spa.\r\nFree perks include airport transfers and American-style breakfast, which is served in a polished restaurant. There\'s also a relaxed bar and an elegant restaurant with a fireplace. Other amenities include a lounge, a gym, and a spa featuring a steam bath, a sauna and a whirlpool. The grounds also offer a pool, gardens and tennis courts.', 'yak.jpg', NULL),
(14, 'Hotel Grand Shambala At Muktinath', 'lomustanghimalayanresort@gmail.com', 'Ranipauwa, Muktinath', '0695900360', 'Lo Mustang Himalayan Resort features free WiFi throughout the property and views of mountain in Muktināth. There is a restaurant serving Nepalese cuisine, and free private parking is available.\r\n\r\nAt the resort, rooms include a desk and a flat-screen TV. At Lo Mustang Himalayan Resort, rooms are equipped with air conditioning and a private bathroom.\r\n\r\nPokhara Airport is 173 km from the property.', 'muktinat.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hotel_images`
--

CREATE TABLE `hotel_images` (
  `hotel_id` int(11) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotel_images`
--

INSERT INTO `hotel_images` (`hotel_id`, `image_name`, `created_at`) VALUES
(2, 'b3_67b9d3841bbaa.jpg', '2025-02-22 13:39:16'),
(2, 'hb_67b9d3842a011.jpg', '2025-02-22 13:39:16'),
(2, 'hb1_67b9d38435612.jpg', '2025-02-22 13:39:16'),
(2, 't2_67b9d3844f976.jpg', '2025-02-22 13:39:16'),
(2, 'thamel_67b9d3845b12c.jpg', '2025-02-22 13:39:16'),
(3, 'hb1_67bac5fff4043.jpg', '2025-02-23 06:53:52'),
(3, 't3_67bac60028063.jpg', '2025-02-23 06:53:52'),
(3, 't4_67bac600335d3.jpg', '2025-02-23 06:53:52'),
(3, 't5_67bac60050548.jpg', '2025-02-23 06:53:52'),
(3, 't7_67bac6005bcf9.jpg', '2025-02-23 06:53:52'),
(3, 't9_67bac6006776f.jpg', '2025-02-23 06:53:52'),
(3, 'tiger_67bac6007346a.jpg', '2025-02-23 06:53:52'),
(4, 'hotel_67bac7a473d37.png', '2025-02-23 07:00:52'),
(4, 'r3_67bac7a4a5cec.jpg', '2025-02-23 07:00:52'),
(4, 't3_67bac7a4dee57.jpg', '2025-02-23 07:00:52'),
(4, 't4_67bac7a503746.jpg', '2025-02-23 07:00:53'),
(4, 'tn2_67bac7a523022.jpg', '2025-02-23 07:00:53'),
(4, 'tn3_67bac7a52e8ed.jpg', '2025-02-23 07:00:53'),
(4, 'w_67bac7a53a173.jpg', '2025-02-23 07:00:53'),
(5, 'b3_67bacd7f7130b.jpg', '2025-02-23 07:25:51'),
(5, 'b5_67bacd7f94eb1.jpg', '2025-02-23 07:25:51'),
(5, 'hb_67bacd7fa0714.jpg', '2025-02-23 07:25:51'),
(5, 'hotel_67bacd7faba64.png', '2025-02-23 07:25:51'),
(5, 'land_67bacd7fb6e5d.jpg', '2025-02-23 07:25:51'),
(6, 'hb_67bad857087be.jpg', '2025-02-23 08:12:07'),
(6, 'hb1_67bad8572d6e8.jpg', '2025-02-23 08:12:07'),
(6, 'hb2_67bad85738f28.jpg', '2025-02-23 08:12:07'),
(6, 'himalayan_67bad85746e8a.jpg', '2025-02-23 08:12:07'),
(7, 'b1_67bad9f8a0654.jpg', '2025-02-23 08:19:04'),
(7, 'b2_67bad9f8c0780.jpg', '2025-02-23 08:19:04'),
(7, 'b3_67bad9f8d174a.jpg', '2025-02-23 08:19:04'),
(7, 'b4_67bad9f8df981.jpg', '2025-02-23 08:19:04'),
(7, 'b5_67bad9f8eafbd.jpg', '2025-02-23 08:19:04'),
(8, 'r_67bc17120e157.jpg', '2025-02-24 06:52:02'),
(8, 'r1_67bc17121e1be.jpg', '2025-02-24 06:52:02'),
(8, 'r2_67bc17122c635.jpg', '2025-02-24 06:52:02'),
(8, 'r3_67bc17123aad8.jpg', '2025-02-24 06:52:02'),
(8, 'ramada_67bc171245ed5.jpg', '2025-02-24 06:52:02'),
(9, 'e_67bc216522fab.jpg', '2025-02-24 07:36:05'),
(9, 'e1_67bc216531ceb.jpg', '2025-02-24 07:36:05'),
(9, 'e2_67bc21655dd63.jpg', '2025-02-24 07:36:05'),
(9, 'e3_67bc216583d19.jpg', '2025-02-24 07:36:05'),
(9, 'e4_67bc21658c79d.jpg', '2025-02-24 07:36:05'),
(9, 'e7_67bc2165979e2.jpg', '2025-02-24 07:36:05'),
(10, 'bh_67bc39758c21a.jpg', '2025-02-24 09:18:45'),
(10, 'bh1_67bc3975a80c9.jpg', '2025-02-24 09:18:45'),
(10, 'bh2_67bc3975c003f.jpg', '2025-02-24 09:18:45'),
(10, 'bh3_67bc3975ce68d.jpg', '2025-02-24 09:18:45'),
(10, 'bh4_67bc3975d9dfa.jpg', '2025-02-24 09:18:45'),
(10, 'bh5_67bc3975e502a.jpg', '2025-02-24 09:18:45'),
(11, 'm_67bc502acf0ab.jpg', '2025-02-24 10:55:38'),
(11, 'm1_67bc502ae28f6.jpg', '2025-02-24 10:55:38'),
(11, 'm2_67bc502b1791e.jpg', '2025-02-24 10:55:39'),
(11, 'm3_67bc502b25de3.jpg', '2025-02-24 10:55:39'),
(11, 'm4_67bc502b36a69.jpg', '2025-02-24 10:55:39'),
(11, 'm5_67bc502b420f6.jpg', '2025-02-24 10:55:39'),
(12, 'la_67bc51a751450.jpg', '2025-02-24 11:01:59'),
(12, 'la1_67bc51a77b517.jpg', '2025-02-24 11:01:59'),
(12, 'la2_67bc51a78ee7d.jpg', '2025-02-24 11:01:59'),
(12, 'la3_67bc51a79a81e.jpg', '2025-02-24 11:01:59'),
(12, 'la4_67bc51a7ab728.jpg', '2025-02-24 11:01:59'),
(13, 'y_67bd91a95cfbf.jpg', '2025-02-25 09:47:21'),
(13, 'y1_67bd91a96eac2.jpg', '2025-02-25 09:47:21'),
(13, 'y2_67bd91a981873.jpg', '2025-02-25 09:47:21'),
(13, 'y3_67bd91a98dca0.jpg', '2025-02-25 09:47:21'),
(13, 'y4_67bd91a9995f6.jpg', '2025-02-25 09:47:21'),
(13, 'y5_67bd91a9a4c7c.jpg', '2025-02-25 09:47:21'),
(14, 'mu_67bd9905aa510.jpg', '2025-02-25 10:18:45'),
(14, 'mu1_67bd9905d323f.jpg', '2025-02-25 10:18:45'),
(14, 'mu2_67bd9905e40b0.jpg', '2025-02-25 10:18:45'),
(14, 'mu3_67bd990616d7d.jpg', '2025-02-25 10:18:46'),
(14, 'mu4_67bd990632f5b.jpg', '2025-02-25 10:18:46');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `khalti_token` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'PENDING',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `reservation_id`, `amount`, `khalti_token`, `status`, `created_at`) VALUES
(9, 1, 5500, 'NqttfV3RN87SM7HRDEWZqQ', 'Completed', '2025-05-08 01:46:39'),
(10, 3, 8500, 'mKcGJ2fiiihJoRNUYdfFRc', 'Completed', '2025-05-08 02:13:23'),
(11, 5, 5000, '6sYqCNmB9HhDe6KdCLUfej', 'Completed', '2025-05-12 15:04:44'),
(12, 6, 9500, 'Q47LPDr5qoGUM2zbcZBGF8', 'Completed', '2025-05-13 06:32:03'),
(13, 7, 8500, 'BZhcBPNTd3dBmcoVPPYE8X', 'Completed', '2025-05-23 01:37:50'),
(14, 8, 24000, 'BhZZvk7s65M4qtxPw8HkMW', 'Completed', '2025-05-30 04:19:21');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int(11) NOT NULL,
  `guest_name` varchar(100) NOT NULL,
  `guests_num` int(11) NOT NULL,
  `contact_information` varchar(255) DEFAULT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `room_number` varchar(20) NOT NULL,
  `room_type` varchar(50) DEFAULT NULL,
  `bed_type` varchar(50) DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `hotel_id` int(11) DEFAULT NULL,
  `booking_date` datetime NOT NULL DEFAULT current_timestamp(),
  `reservation_status` enum('confirmed','pending','cancelled') NOT NULL DEFAULT 'pending',
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `guest_name`, `guests_num`, `contact_information`, `check_in_date`, `check_out_date`, `room_number`, `room_type`, `bed_type`, `total_price`, `payment_method`, `hotel_id`, `booking_date`, `reservation_status`, `email`) VALUES
(1, 'rishi', 1, '1214541672', '2025-05-08', '2025-05-09', '1', 'deluxe', 'single', 5500.00, 'khalti', 2, '2025-05-08 07:31:11', 'confirmed', 'rishi@gmail.com'),
(2, 'rishi', 2, '1214541672', '2025-05-10', '2025-05-11', '1', 'deluxe', 'double', 8500.00, 'khalti', 4, '2025-05-08 07:39:31', 'pending', 'rishi@gmail.com'),
(3, 'rishi', 1, '1214541672', '2025-05-08', '2025-05-09', '1', 'deluxe', 'single', 8500.00, 'khalti', 4, '2025-05-08 07:57:24', 'confirmed', 'rishi@gmail.com'),
(4, 'Kirito Shrestha', 2, '9834567889', '2025-05-12', '2025-05-13', '1', 'family', 'single', 5000.00, 'khalti', 14, '2025-05-12 20:42:05', 'pending', 'don@gmail.com'),
(5, 'Kirito Shrestha', 2, '9834567889', '2025-05-12', '2025-05-13', '1', 'family', 'single', 5000.00, 'khalti', 14, '2025-05-12 20:47:39', 'confirmed', 'don@gmail.com'),
(6, 'Kirito Shrestha', 2, '9834567889', '2025-05-13', '2025-05-14', '1', 'pool-side', 'single', 9500.00, 'khalti', 8, '2025-05-13 12:16:28', 'confirmed', 'don@gmail.com'),
(7, 'Kirito Shrestha', 2, '9834567889', '2025-05-23', '2025-05-24', '1', 'pool-side', 'double', 8500.00, 'khalti', 9, '2025-05-23 07:22:08', 'confirmed', 'don@gmail.com'),
(8, 'Kirito Shrestha', 2, '9834567889', '2025-05-30', '2025-06-05', '1', 'normal', 'single', 24000.00, 'khalti', 5, '2025-05-30 10:03:35', 'confirmed', 'don@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `room_type` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `availability` enum('available','booked','not in service') NOT NULL DEFAULT 'available',
  `rooms_booked` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_id`, `hotel_id`, `room_type`, `quantity`, `Price`, `availability`, `rooms_booked`) VALUES
(1, 2, 'normal', 2, 4000.00, 'available', 0),
(2, 2, 'luxury', 3, 4500.00, 'available', 0),
(3, 2, 'deluxe', 3, 5500.00, 'available', 0),
(4, 2, 'king', 1, 9000.00, 'available', 0),
(5, 2, 'family', 1, 3500.00, 'available', 0),
(6, 3, 'normal', 2, 4000.00, 'available', 0),
(7, 3, 'luxury', 2, 5500.00, 'available', 0),
(8, 3, 'deluxe', 1, 6000.00, 'available', 0),
(9, 3, 'king', 1, 9000.00, 'available', 0),
(10, 3, 'family', 2, 5000.00, 'available', 0),
(11, 3, 'pool-side', 2, 1200.00, 'available', 0),
(12, 4, 'normal', 2, 5000.00, 'available', 0),
(13, 4, 'luxury', 5, 6000.00, 'available', 0),
(14, 4, 'deluxe', 6, 8500.00, 'available', 0),
(15, 4, 'king', 5, 10000.00, 'available', 0),
(16, 4, 'garden-view', 2, 9500.00, 'available', 0),
(17, 4, 'pool-side', 2, 1100.00, 'available', 0),
(18, 4, 'family', 3, 4000.00, 'available', 0),
(24, 6, 'normal', 1, 3500.00, 'available', 0),
(25, 6, 'luxury', 0, 4500.00, 'available', 0),
(26, 6, 'deluxe', 2, 6000.00, 'available', 0),
(27, 6, 'family', 1, 4000.00, 'available', 0),
(28, 7, 'normal', 2, 3000.00, 'available', 0),
(29, 7, 'luxury', 2, 4000.00, 'available', 0),
(30, 7, 'deluxe', 1, 5000.00, 'available', 0),
(31, 7, 'family', 1, 3500.00, 'available', 0),
(32, 5, 'normal', 1, 4000.00, 'available', 0),
(33, 5, 'luxury', 2, 4500.00, 'available', 0),
(34, 5, 'deluxe', 4, 5500.00, 'available', 0),
(35, 5, 'king', 1, 8500.00, 'available', 0),
(36, 8, 'normal', 1, 4000.00, 'available', 0),
(37, 8, 'luxury', 3, 5000.00, 'available', 0),
(38, 8, 'deluxe', 3, 6000.00, 'available', 0),
(39, 8, 'king', 4, 7000.00, 'available', 0),
(40, 8, 'pool-side', 4, 9500.00, 'available', 0),
(41, 8, 'family', 2, 5000.00, 'available', 0),
(42, 8, 'garden-view', 4, 1000.00, 'available', 0),
(43, 9, 'normal', 5, 4500.00, 'available', 0),
(44, 9, 'luxury', 6, 5000.00, 'available', 0),
(45, 9, 'deluxe', 7, 6500.00, 'available', 0),
(46, 9, 'king', 2, 8000.00, 'available', 0),
(47, 9, 'garden-view', 2, 7500.00, 'available', 0),
(48, 9, 'pool-side', 3, 8500.00, 'available', 0),
(49, 9, 'family', 5, 3500.00, 'available', 0),
(50, 10, 'normal', 5, 8000.00, 'available', 0),
(51, 10, 'luxury', 3, 12000.00, 'available', 0),
(52, 10, 'deluxe', 5, 14000.00, 'available', 0),
(53, 10, 'king', 4, 16000.00, 'available', 0),
(54, 10, 'garden-view', 1, 20000.00, 'available', 0),
(55, 10, 'pool-side', 1, 25000.00, 'available', 0),
(56, 10, 'family', 2, 10000.00, 'available', 0),
(57, 11, 'normal', 5, 4500.00, 'available', 0),
(58, 11, 'luxury', 2, 5000.00, 'available', 0),
(59, 11, 'deluxe', 2, 5500.00, 'available', 0),
(60, 11, 'king', 3, 6000.00, 'available', 0),
(61, 11, 'garden-view', 1, 7000.00, 'available', 0),
(62, 11, 'pool-side', 2, 8000.00, 'available', 0),
(63, 11, 'family', 3, 4500.00, 'available', 0),
(64, 11, 'suite', 1, 8500.00, 'available', 0),
(65, 14, 'normal', 2, 4000.00, 'available', 0),
(66, 14, 'luxury', 2, 5500.00, 'available', 0),
(67, 14, 'deluxe', 2, 6500.00, 'available', 0),
(68, 14, 'family', 6, 5000.00, 'available', 0);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `hotel_id` int(11) NOT NULL,
  `service` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`hotel_id`, `service`) VALUES
(2, ' Free Wi-Fi'),
(2, ' Free breakfast'),
(2, ' Free parking'),
(2, ' Accessible'),
(2, 'Air-conditioned'),
(2, 'Laundry service'),
(2, ' Restaurant'),
(2, ' Airport shuttle'),
(2, 'Room service'),
(3, 'Free parking'),
(3, 'Free internet'),
(3, 'Pool'),
(3, 'Free breakfast'),
(3, 'Bicycle rental'),
(3, 'Airport transportation'),
(3, 'Room service'),
(3, 'Baggage storage'),
(3, 'Fireplace'),
(4, 'Free Wi-Fi'),
(4, ' Free breakfast'),
(4, ' Free parking'),
(4, 'Outdoor pool'),
(4, 'Air-conditioned'),
(4, 'Business center'),
(4, 'Laundry service'),
(4, ' Accessible'),
(4, 'Airport shuttle'),
(4, 'Restaurant'),
(5, ' Free Wi-Fi'),
(5, 'Free breakfast'),
(5, ' Free parking'),
(5, 'Accessible'),
(5, 'Outdoor pool'),
(5, 'Air-conditioned'),
(5, 'Restaurant'),
(6, 'Free Wi-Fi '),
(6, 'Breakfast '),
(6, 'Parking'),
(6, 'Air-conditioned'),
(6, 'Kid-friendly'),
(6, ' Restaurant'),
(6, 'Smoke-free'),
(7, 'Free Wi-Fi'),
(7, ' Free parking'),
(7, ' Restaurant'),
(7, 'Kid-friendly'),
(7, 'Airport shuttle'),
(8, 'Free Wi-Fi'),
(8, 'Free breakfast'),
(8, ' Free parking'),
(8, 'Outdoor pool'),
(8, 'Air-conditioned'),
(8, 'Laundry service'),
(8, 'Business center'),
(8, 'Room service'),
(8, ' Restaurant'),
(9, 'Free Wi-Fi'),
(9, 'Free breakfast'),
(9, 'Free parking'),
(9, 'Accessible'),
(9, 'Outdoor pool'),
(9, 'Air-conditioned'),
(9, 'Laundry service'),
(9, 'Business center'),
(9, 'Room service'),
(9, 'Airport shuttle'),
(10, ' Free Wi-Fi'),
(10, ' Free breakfast'),
(10, ' Free parking'),
(10, ' Pool'),
(10, ' Air-conditioned'),
(10, 'Laundry service'),
(10, ' Room service'),
(10, 'Restaurant'),
(10, 'Airport shuttle'),
(10, 'Hot tub'),
(11, 'Free Wi-Fi'),
(11, 'Free breakfast'),
(11, 'Free parking'),
(11, 'Accessible'),
(11, 'Outdoor pool'),
(11, 'Air-conditioned'),
(11, ' Laundry service'),
(11, ' Business center'),
(11, ' Pet-friendly'),
(11, ' Kitchens in some rooms'),
(11, ' Airport shuttle'),
(12, 'Free Wi-Fi'),
(12, 'Accommodation'),
(12, 'Free parking'),
(12, 'Free breakfast'),
(12, 'Air-conditioned'),
(12, ' Laundry service'),
(12, ' Room service'),
(12, 'Business center'),
(13, ' Free Wi-Fi'),
(13, 'Free breakfast'),
(13, 'Free parking'),
(13, 'Accessible'),
(13, 'Laundry service'),
(13, 'Business center'),
(13, 'Room service'),
(13, 'Kid-friendly'),
(13, 'Restaurant'),
(13, 'Airport shuttle'),
(14, 'Free parking'),
(14, 'Non-smoking rooms'),
(14, 'Free WiFi'),
(14, 'Family rooms'),
(14, 'Restaurant'),
(14, 'Room service'),
(14, 'Breakfast');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `images` blob DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fullname`, `email`, `password`, `phone`, `images`) VALUES
(1, 'Kirito Shrestha', 'anishshrestha2007@gmail.com', '$2y$10$GwR0SxokYWe6..sCJhK0POQUsXQsCQ0/QBJHcTdoLHGLoTAZFXhBK', '9818184662', NULL),
(2, 'Alisha Shrestha', 'alisha@gmail.com', '$2y$10$7mfRhI/Fglr1KBCUx3BSpuN.Xhw5d2w5QWnDCQvWGagzI9/abLUya', '9654321678', NULL),
(3, 'Kirito Shrestha', 'don@gmail.com', '$2y$10$QYM9M7oyvrfB8R/C.VLI2.C4zmql1Qi9SnyzxA2BJ5kyZeeUKb912', '9834567889', NULL),
(4, 'alysha', 'alysha@gmail.com', '$2y$10$jgwoFjSFE5/X0GgRb4X9.e0rGsS6ddrYQWYnyvSIpCpD.WFJMRhlG', '1234567891', NULL),
(5, 'Anusha Shrestha', 'anusha@gmail.com', '$2y$10$ba/lSs4Adoie6.atDEpJrOR1APIkut2oNBAF91A/RG/9YDNXICtzm', '9805876541', NULL),
(6, 'surya sir', 'surya@gmail.com', '$2y$10$nZJ2FZBzCPRfPzyqOJlOUOFNLE.rxOfnQphOuG2BfHD3ModWdxDou', '0987654321', NULL),
(7, 'Test', 'testing@gmail.com', '$2y$10$7XcWWfQU0q8cWD86aj8/eeLSmsVgZNvnP4ZLg8sU6bXwwTFiFgj1S', '9818184662', NULL),
(8, 'Alina Shrestha', 'alina@gmail.com', '$2y$10$DrLyr.s6C21JUJ4tQIvshe/rBwLmSVdFlVPUy4NNWp.7swfYRateO', '9860394514', NULL),
(9, 'unika', 'unika@gmail.com', '$2y$10$GPaiOtLm/NnNJFJ2Iku.5edZ7lHh1HhLn9GmSvtk8SY.6VtIXeaOS', '9876543211', NULL),
(10, 'alysha', 'alysha@gmail.com', '$2y$10$0poAMfJzm43HKuW3RBCdYOQY6.PgsJVjtB4HNgyzx0Nw1eC5T/xne', '9087654329', NULL),
(11, 'rishi', 'rishi@gmail.com', '$2y$10$ltcrUs/EM5ZhNPHIgqBUcuIg/l8R/pjJyjkl3zZ6wpwEeDvub8/Ry', '1214541672', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`hotel_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservation_id` (`reservation_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `hotel_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
