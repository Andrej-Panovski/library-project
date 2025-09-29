-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2024 at 11:15 PM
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
-- Database: `brainster_library`
--

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `short_bio` varchar(255) NOT NULL,
  `is_deleted` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`id`, `first_name`, `last_name`, `short_bio`, `is_deleted`) VALUES
(1, 'Andrej', 'Panovski', '6538763484478534839479379484657523153563', '2024-06-23 13:32:47'),
(2, 'Brainster', 'Brainster', 'Short bio that contains at least 20 charachters lol', '2024-06-23 13:32:52'),
(3, 'Bob', 'Bobson', '2222222222222222222222222222222222222222222222222222222222222222222222222', '2024-06-22 12:51:02'),
(4, 'Harper', 'Lee', 'Harper Lee was an American novelist known for her Pulitzer Prize-winning novel \"To Kill a Mockingbird.\"', NULL),
(5, 'George', 'Orwell', 'George Orwell, known for his dystopian novels, was an English novelist, essayist, journalist, and critic.', NULL),
(6, 'F Scott', 'Fitzgerald', 'F. Scott Fitzgerald was an American novelist and short story writer known for \"The Great Gatsby.\"', NULL),
(7, 'Jane', 'Austen', 'Jane Austen was an English novelist known primarily for her six major novels, which interpret, critique, and comment upon the British landed gentry at the end of the 18th century.', NULL),
(8, 'J K', 'Rowling', 'J.K. Rowling is a British author, best known for writing the Harry Potter series, which has become one of the best-selling book series in history.', NULL),
(9, 'J D', 'Salinger', 'J.D. Salinger was an American writer best known for his novel \"The Catcher in the Rye.\"', NULL),
(10, 'J R R', 'Tolkien', 'J.R.R. Tolkien was an English writer, poet, philologist, and university professor, best known as the author of the classic high fantasy works \"The Hobbit\" and \"The Lord of the Rings.\"', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `release_date` date NOT NULL,
  `num_of_pages` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `is_deleted` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author_id`, `category_id`, `release_date`, `num_of_pages`, `image`, `is_deleted`) VALUES
(1, 'Edited', 1, 2, '2024-05-27', 3456, 'https://pentagram-production.imgix.net/ea053844-c063-4130-9425-4a193f82e1e3/ps_windows_01.jpg?rect=67%2C364%2C1665%2C1040&w=880&fit=crop&fm=jpg&q=70&auto=format&h=548', '2024-06-18 20:19:34'),
(2, 'Extra good', 3, 2, '2010-06-15', 12, 'https://pentagram-production.imgix.net/ea053844-c063-4130-9425-4a193f82e1e3/ps_windows_01.jpg?rect=67%2C364%2C1665%2C1040&w=880&fit=crop&fm=jpg&q=70&auto=format&h=548', '2024-06-23 12:57:16'),
(3, 'Deleted', 1, 1, '2024-07-06', 32, 'https://pentagram-production.imgix.net/ea053844-c063-4130-9425-4a193f82e1e3/ps_windows_01.jpg?rect=67%2C364%2C1665%2C1040&w=880&fit=crop&fm=jpg&q=70&auto=format&h=548', '2024-06-16 21:14:36'),
(4, 'Bye', 2, 3, '2024-06-11', 6, 'https://pentagram-production.imgix.net/ea053844-c063-4130-9425-4a193f82e1e3/ps_windows_01.jpg?rect=67%2C364%2C1665%2C1040&w=880&fit=crop&fm=jpg&q=70&auto=format&h=548', '2024-06-23 13:33:02'),
(5, 'Nesto', 1, 3, '2024-06-13', 2536475, 'https://pentagram-production.imgix.net/ea053844-c063-4130-9425-4a193f82e1e3/ps_windows_01.jpg?rect=67%2C364%2C1665%2C1040&w=880&fit=crop&fm=jpg&q=70&auto=format&h=548', '2024-06-23 13:33:07'),
(6, 'Harry Potter and the Philosopher\'s Stone', 8, 6, '1997-06-26', 223, 'https://m.media-amazon.com/images/I/81q77Q39nEL._AC_UF894,1000_QL80_.jpg', NULL),
(7, 'To Kill a Mockingbird', 4, 4, '1960-07-11', 281, 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/4f/To_Kill_a_Mockingbird_%28first_edition_cover%29.jpg/1200px-To_Kill_a_Mockingbird_%28first_edition_cover%29.jpg', NULL),
(8, 'Go Set a Watchman', 4, 4, '2015-07-14', 278, 'https://m.media-amazon.com/images/I/91YXvPqn5jL._AC_UF894,1000_QL80_.jpg', NULL),
(9, 'Sense and Sensibility', 7, 3, '1811-10-30', 270, 'https://m.media-amazon.com/images/I/A1BbZLWoEyL._AC_UF894,1000_QL80_.jpg', NULL),
(10, 'Harry Potter and the Chamber of Secrets', 8, 6, '1998-07-02', 251, 'https://m.media-amazon.com/images/I/818umIdoruL._AC_UF894,1000_QL80_.jpg', NULL),
(11, 'Pride and Prejudice', 7, 3, '1813-01-28', 279, 'https://m.media-amazon.com/images/I/91E9-FyfvGL._AC_UF894,1000_QL80_.jpg', NULL),
(12, 'The Great Gatsby', 6, 4, '1925-04-10', 180, 'https://m.media-amazon.com/images/I/91GjOmU7z1L._AC_UF894,1000_QL80_.jpg', NULL),
(13, 'Tender Is the Night', 6, 4, '1934-04-12', 318, 'https://m.media-amazon.com/images/I/81j3ECeg0QL._AC_UF894,1000_QL80_.jpg', NULL),
(14, 'The Lord of the Rings: The Fellowship of the Ring', 10, 8, '1954-07-29', 423, 'https://m.media-amazon.com/images/I/71lKy8RoFUL._AC_UF1000,1000_QL80_.jpg', NULL),
(15, 'The Hobbit', 10, 8, '1937-09-21', 310, 'https://m.media-amazon.com/images/I/71S7Z+YhJFL._AC_UF894,1000_QL80_.jpg', NULL),
(16, 'Franny and Zooey', 9, 3, '1961-01-01', 201, 'https://m.media-amazon.com/images/I/71ENmw1z+vL._AC_UF894,1000_QL80_.jpg', NULL),
(17, '1984', 5, 5, '1949-06-08', 328, 'https://m.media-amazon.com/images/I/61ZewDE3beL._AC_UF894,1000_QL80_.jpg', NULL),
(18, 'The Lord of the Rings: The Two Towers', 10, 8, '1954-11-11', 352, 'https://m.media-amazon.com/images/I/8183Hwkgl6L._AC_UF894,1000_QL80_.jpg', NULL),
(19, 'The Lord of the Rings: The Return of the King', 10, 8, '1955-10-20', 416, 'https://m.media-amazon.com/images/I/61I+emCM3eL._AC_UF894,1000_QL80_.jpg', NULL),
(20, 'The Catcher in the Rye', 9, 7, '1951-07-16', 277, 'https://m.media-amazon.com/images/I/8125BDk3l9L._AC_UF894,1000_QL80_.jpg', NULL),
(21, 'Emma', 7, 3, '1815-12-23', 474, 'https://m.media-amazon.com/images/I/61JkX0mbbyL._AC_UF894,1000_QL80_.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `is_deleted` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `title`, `is_deleted`) VALUES
(1, 'Action', '2024-06-23 13:33:21'),
(2, 'Comedy', '2024-06-23 13:33:25'),
(3, 'Romance', NULL),
(4, 'Fiction', NULL),
(5, 'Science Fiction', NULL),
(6, 'Fantasy', NULL),
(7, 'Young Adult', NULL),
(8, 'Adventure', NULL),
(9, 'Mystery', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `comment_text` varchar(255) NOT NULL,
  `approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `denied` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `book_id`, `comment_text`, `approved`, `created_at`, `denied`) VALUES
(6, 8, 5, 'woooo', 0, '2024-06-20 14:19:13', 1),
(7, 4, 2, 'gggethteh', 0, '2024-06-20 15:42:08', 1),
(9, 4, 5, '44884', 0, '2024-06-20 15:42:21', 1),
(11, 8, 2, 'ghfjgkh', 0, '2024-06-21 12:05:09', 1),
(18, 3, 7, 'hello again', 0, '2024-06-23 21:14:51', 0);

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `note_text` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `user_id`, `book_id`, `note_text`, `created_at`) VALUES
(53, 4, 5, 'sss', '2024-06-22 01:39:12'),
(56, 8, 4, 'pavle', '2024-06-22 01:45:45'),
(57, 8, 2, 'pavle', '2024-06-22 01:45:57'),
(58, 8, 5, 'pavle', '2024-06-22 01:46:07'),
(62, 12, 4, 'wow', '2024-06-23 11:09:52'),
(63, 12, 4, 'no', '2024-06-23 11:10:14'),
(70, 13, 7, 'aaaa', '2024-06-23 21:13:47');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(12) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'Andrej', '$2y$10$8XxAELhMwFe0VtLNlVb4muVyK7ntR.xiLru7LmjLZHSbnTwokv7he', NULL),
(2, 'TestUser1', '$2y$10$TRDGFbtPIR0NqAYIfK0ShuIEsS//5AKhfZQHEHDuv2FO5s.CHje3C', NULL),
(3, 'Hello', '$2y$10$mfh6FzIMvr6jaryw2cadHeqf8dS.xSC2wixeK5yiiP31kzVegtFtW', NULL),
(4, 'Test2', '$2y$10$x/I1eVwQfH8.0lPK5kyodulyIXbP4/jkGHvCj1YZGwKz.6nSj/URi', 'admin'),
(5, 'NewUser', '$2y$10$WVkfOIbawQlyqcyTWv5xh.pv/G8Hr4K1xCD8iOJvsD8HZxSu1kHqC', NULL),
(6, 'NewUserAgain', '$2y$10$uIJ/2wY2E2cP/bLBQp7fMe4qvsh7AhOf37Qy08jvfuBcEII3qqmiy', NULL),
(7, 'ererno', '$2y$10$hvsOorlgUks2dS5cFrcRu.UWjbkZiCbvUHSgMRii2N6AVcrdqVw1a', NULL),
(8, 'Pavle', '$2y$10$ENwfn7u.cVOzNnhwcgKOnOuc.BbDE8Q7qahTUKjn/Jet/f.v0K/jS', NULL),
(9, 'Metodi', '$2y$10$0/M1016a3dQYzYZoQ.h2q.aDR9uynF3saNxST5xbYNhgRwkW0gXs.', NULL),
(10, 'Kisoo', '$2y$10$UtD22XDHpRH/B81Rz7IxlueK69GllW1b9Y24TDzgyrWm21ZsMY.hW', NULL),
(11, 'Lukic', '$2y$10$rxFJQf1cHs/JE/14X4a4sePqXcyLg/8nnAwzLC4ICGmASY.MxVrla', NULL),
(12, 'Newest', '$2y$10$r684mQ6x9LxAP3aR5kM3Le46j8ruuV3/0V8jBUedgMiKEWdk7E656', NULL),
(13, 'CoolUser', '$2y$10$i4jwg2521o7S/7zcqLi2r.roOKU3tBFT2578MGjbzXGYaVa8sXCoi', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user_id` (`user_id`),
  ADD KEY `fk_book_id` (`book_id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notes_user_id` (`user_id`),
  ADD KEY `fk_notes_book_id` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`),
  ADD CONSTRAINT `books_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `fk_book_id` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `fk_notes_book_id` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_notes_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
