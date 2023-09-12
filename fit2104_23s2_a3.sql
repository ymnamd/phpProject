-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Sep 12, 2023 at 11:10 AM
-- Server version: 8.0.33
-- PHP Version: 8.2.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fit2104_23s2_a3`
--

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `id` int NOT NULL,
  `client_fname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_surname` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_phone` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_suburb` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_recruit_channel` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`id`, `client_fname`, `client_surname`, `client_email`, `client_address`, `client_phone`, `client_suburb`, `client_recruit_channel`) VALUES
(1, 'Imanii', 'Jacobs', 'nunc@outlook.edu', '738-3666 Justo Rd.', '0494-054-236', '8435', 'ante. Vivamus non lorem vitae odio sagittis semper. Nam tempor'),
(2, 'Daniel', 'Jennings', 'vulputate@icloud.ca', 'Ap #852-1376 Id, Rd.', '0418-408-819', '2136', 'ante, iaculis nec, eleifend non, dapibus rutrum, justo. Praesent luctus.'),
(3, 'Keaton', 'Orr', 'nibh.lacinia.orci@hotmail.ca', 'Ap #578-5749 Odio. Av.', '0436-736-446', '8553', 'egestas ligula. Nullam feugiat placerat velit. Quisque varius. Nam porttitor'),
(4, 'Edan', 'Cline', 'purus@yahoo.com', 'P.O. Box 744, 2795 Euismod St.', '0404-187-790', '1139', 'turpis egestas. Fusce aliquet magna a neque. Nullam ut nisi'),
(5, 'Zachery', 'Bowers', 'ac.risus.morbi@hotmail.org', '6488 Iaculis Av.', '0456-444-196', '5167', 'lacus. Quisque imperdiet, erat nonummy ultricies ornare, elit elit fermentum'),
(6, 'Dane', 'Evans', 'aliquam@outlook.net', 'Ap #596-5642 Donec St.', '0448-522-648', '5529', 'fringilla, porttitor vulputate, posuere vulputate, lacus. Cras interdum. Nunc sollicitudin'),
(7, 'Amena', 'Dean', 'nascetur@hotmail.org', '414-3645 Nibh Ave', '0484-368-911', '8033', 'purus. Maecenas libero est, congue a, aliquet vel, vulputate eu,'),
(8, 'Wanda', 'May', 'nunc.ac@icloud.ca', 'Ap #432-1079 Ut Street', '0415-821-611', '7757', 'Aliquam ultrices iaculis odio. Nam interdum enim non nisi. Aenean'),
(9, 'Hannah', 'Salas', 'dui@hotmail.ca', '554-2631 Sed Rd.', '0405-227-213', '6762', 'aliquet. Phasellus fermentum convallis ligula. Donec luctus aliquet odio. Etiam'),
(10, 'Raja', 'Sloan', 'bibendum.fermentum.metus@google.ca', 'P.O. Box 127, 9563 Lorem, Avenue', '0436-136-436', '2823', 'sit amet orci. Ut sagittis lobortis mauris. Suspendisse aliquet molestie'),
(11, 'Rinah', 'Rodriquez', 'rutrum.justo@google.com', 'Ap #980-8492 Ultrices. Avenue', '0442-730-417', '4466', 'Vestibulum ante ipsum primis in faucibus orci luctus et ultrices'),
(12, 'Castor', 'Vance', 'in.dolor@icloud.ca', 'Ap #995-5399 Aliquam Ave', '0412-154-163', '2686', 'tellus justo sit amet nulla. Donec non justo. Proin non'),
(13, 'Chaney', 'Ewing', 'scelerisque.scelerisque@hotmail.couk', '559-1909 Cras St.', '0424-634-372', '7708', 'Curabitur massa. Vestibulum accumsan neque et nunc. Quisque ornare tortor'),
(14, 'Blossom', 'Pearson', 'lorem.vitae.odio@hotmail.couk', '609-1803 Nonummy Road', '0463-286-272', '6814', 'sit amet, consectetuer adipiscing elit. Etiam laoreet, libero et tristique'),
(15, 'Kibo', 'King', 'non.sapien@hotmail.net', '502-3549 Fusce Avenue', '0434-216-442', '8233', 'diam lorem, auctor quis, tristique ac, eleifend vitae, erat. Vivamus'),
(26, 'casc', 'caca', 'ca@ca.com', 'dsad', 'asd', 'a', 'das');

-- --------------------------------------------------------

--
-- Table structure for table `client_organisation`
--

CREATE TABLE `client_organisation` (
  `id` int NOT NULL COMMENT 'client organisation id',
  `client_id` int NOT NULL COMMENT 'client id',
  `organisation_id` int NOT NULL COMMENT 'organisation id'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client_organisation`
--

INSERT INTO `client_organisation` (`id`, `client_id`, `organisation_id`) VALUES
(1, 10, 8),
(2, 7, 4),
(3, 13, 12),
(4, 6, 15),
(5, 4, 7),
(6, 14, 10),
(7, 7, 5),
(8, 5, 10),
(9, 11, 3),
(10, 1, 6),
(11, 6, 4),
(12, 7, 5),
(13, 5, 3),
(14, 12, 4),
(15, 10, 9);

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` mediumint UNSIGNED NOT NULL,
  `contact_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `contact_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `contact_phone` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `contact_message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `contact_replied` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int DEFAULT NULL COMMENT 'client id'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `contact_name`, `contact_email`, `contact_phone`, `contact_message`, `contact_replied`, `client_id`) VALUES
(1, 'Jared Hunter', 'tempus.risus@aol.net', '0438-864-267', 'massa. Quisque porttitor eros nec tellus. Nunc lectus pede, ultrices', 'No', 15),
(2, 'Lyle Moses', 'ultricies@icloud.edu', '0457-803-566', 'morbi tristique senectus et netus et malesuada fames ac turpis', 'No', 14),
(3, 'Jocelyn Fletcher', 'in@outlook.org', '0447-146-012', 'eros non enim commodo hendrerit. Donec porttitor tellus non magna.', 'Yes', 13),
(4, 'Hillary Barton', 'fusce.mollis@aol.couk', '0425-138-360', 'lectus rutrum urna, nec luctus felis purus ac tellus. Suspendisse', 'No', 12),
(5, 'Cedric Boyd', 'nec@google.org', '0433-607-405', 'laoreet posuere, enim nisl elementum purus, accumsan interdum libero dui', 'No', 11),
(6, 'Lamar Lowe', 'nunc.id@aol.net', '0418-581-403', 'urna convallis erat, eget tincidunt dui augue eu tellus. Phasellus', 'Yes', 10),
(7, 'Dexter Bradshaw', 'accumsan.sed@google.couk', '0473-908-787', 'eros. Proin ultrices. Duis volutpat nunc sit amet metus. Aliquam', 'No', 9),
(8, 'Trevor Arnold', 'nam.porttitor@aol.ca', '0433-730-110', 'iaculis quis, pede. Praesent eu dui. Cum sociis natoque penatibus', 'No', 8),
(9, 'Hope Price', 'massa.mauris@icloud.couk', '0436-387-113', 'nec, euismod in, dolor. Fusce feugiat. Lorem ipsum dolor sit', 'Yes', 7),
(10, 'Jessica Preston', 'lacus.ut@yahoo.ca', '0461-754-424', 'tortor nibh sit amet orci. Ut sagittis lobortis mauris. Suspendisse', 'No', 6),
(11, 'Colby Alvarado', 'mauris.aliquam.eu@google.net', '0421-835-223', 'malesuada vel, convallis in, cursus et, eros. Proin ultrices. Duis', 'No', 5),
(12, 'Felix Cortez', 'ornare.libero.at@protonmail.net', '0442-756-842', 'tempor augue ac ipsum. Phasellus vitae mauris sit amet lorem', 'Yes', 4),
(13, 'MacKenzie Gonzalez', 'tempor.bibendum@hotmail.org', '0445-663-441', 'blandit at, nisi. Cum sociis natoque penatibus et magnis dis', 'No', 3),
(14, 'Cynthia Caldwell', 'non.egestas.a@hotmail.net', '0444-368-211', 'iaculis quis, pede. Praesent eu dui. Cum sociis natoque penatibus', 'Yes', 2),
(15, 'Mallory Cooper', 'senectus.et@hotmail.org', '0427-525-959', 'ac urna. Ut tincidunt vehicula risus. Nulla eget metus eu', 'No', 1);

-- --------------------------------------------------------

--
-- Table structure for table `organisation`
--

CREATE TABLE `organisation` (
  `id` int NOT NULL,
  `organisation_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `organisation_website` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `organisation_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `organisation_technology` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `organisation_industry` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `organisation_services` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `organisation`
--

INSERT INTO `organisation` (`id`, `organisation_name`, `organisation_website`, `organisation_description`, `organisation_technology`, `organisation_industry`, `organisation_services`) VALUES
(1, 'Eget Industries', 'https://ebay.com', 'tellus sem mollis dui, in sodales elit erat vitae risus.', 'malesuada malesuada. Integer id magna et ipsum cursus vestibulum. Mauris', 'tempor arcu. Vestibulum ut eros non enim commodo hendrerit. Donec', 'a, facilisis non, bibendum sed, est. Nunc laoreet lectus quis'),
(2, 'Aliquet Foundation', 'http://walmart.com', 'eu, ultrices sit amet, risus. Donec nibh enim, gravida sit', 'Donec luctus aliquet odio. Etiam ligula tortor, dictum eu, placerat', 'lobortis risus. In mi pede, nonummy ut, molestie in, tempus', 'Quisque ornare tortor at risus. Nunc ac sem ut dolor'),
(3, 'Lectus Pede LLP', 'https://google.com', 'ipsum primis in faucibus orci luctus et ultrices posuere cubilia', 'Vivamus sit amet risus. Donec egestas. Aliquam nec enim. Nunc', 'at risus. Nunc ac sem ut dolor dapibus gravida. Aliquam', 'Donec vitae erat vel pede blandit congue. In scelerisque scelerisque'),
(4, 'Maecenas Mi Felis Inc.', 'http://netflix.com', 'quam vel sapien imperdiet ornare. In faucibus. Morbi vehicula. Pellentesque', 'neque. In ornare sagittis felis. Donec tempor, est ac mattis', 'nisi. Mauris nulla. Integer urna. Vivamus molestie dapibus ligula. Aliquam', 'Aenean gravida nunc sed pede. Cum sociis natoque penatibus et'),
(5, 'A Sollicitudin LLP', 'https://guardian.co.uk', 'imperdiet nec, leo. Morbi neque tellus, imperdiet non, vestibulum nec,', 'Ut semper pretium neque. Morbi quis urna. Nunc quis arcu', 'in consectetuer ipsum nunc id enim. Curabitur massa. Vestibulum accumsan', 'Cras eu tellus eu augue porttitor interdum. Sed auctor odio'),
(6, 'Justo Faucibus Foundation', 'https://instagram.com', 'enim, gravida sit amet, dapibus id, blandit at, nisi. Cum', 'mattis. Cras eget nisi dictum augue malesuada malesuada. Integer id', 'quis turpis vitae purus gravida sagittis. Duis gravida. Praesent eu', 'quam vel sapien imperdiet ornare. In faucibus. Morbi vehicula. Pellentesque'),
(7, 'Duis Volutpat Nunc Industries', 'http://bbc.co.uk', 'Morbi quis urna. Nunc quis arcu vel quam dignissim pharetra.', 'aliquam arcu. Aliquam ultrices iaculis odio. Nam interdum enim non', 'Mauris molestie pharetra nibh. Aliquam ornare, libero at auctor ullamcorper,', 'interdum feugiat. Sed nec metus facilisis lorem tristique aliquet. Phasellus'),
(8, 'Turpis Nec Institute', 'http://walmart.com', 'mi, ac mattis velit justo nec ante. Maecenas mi felis,', 'Nunc quis arcu vel quam dignissim pharetra. Nam ac nulla.', 'non dui nec urna suscipit nonummy. Fusce fermentum fermentum arcu.', 'ut, nulla. Cras eu tellus eu augue porttitor interdum. Sed'),
(9, 'Donec Felis Inc.', 'http://youtube.com', 'mi. Duis risus odio, auctor vitae, aliquet nec, imperdiet nec,', 'ac libero nec ligula consectetuer rhoncus. Nullam velit dui, semper', 'semper tellus id nunc interdum feugiat. Sed nec metus facilisis', 'mi felis, adipiscing fringilla, porttitor vulputate, posuere vulputate, lacus. Cras'),
(10, 'Arcu Corporation', 'http://netflix.com', 'vulputate mauris sagittis placerat. Cras dictum ultricies ligula. Nullam enim.', 'sodales. Mauris blandit enim consequat purus. Maecenas libero est, congue', 'vitae, erat. Vivamus nisi. Mauris nulla. Integer urna. Vivamus molestie', 'est ac mattis semper, dui lectus rutrum urna, nec luctus'),
(11, 'Arcu Associates', 'https://reddit.com', 'varius et, euismod et, commodo at, libero. Morbi accumsan laoreet', 'erat vel pede blandit congue. In scelerisque scelerisque dui. Suspendisse', 'a, dui. Cras pellentesque. Sed dictum. Proin eget odio. Aliquam', 'mi fringilla mi lacinia mattis. Integer eu lacus. Quisque imperdiet,'),
(12, 'Neque In Ornare LLP', 'https://walmart.com', 'dolor. Donec fringilla. Donec feugiat metus sit amet ante. Vivamus', 'a, enim. Suspendisse aliquet, sem ut cursus luctus, ipsum leo', 'luctus et ultrices posuere cubilia Curae Donec tincidunt. Donec vitae', 'rhoncus. Donec est. Nunc ullamcorper, velit in aliquet lobortis, nisi'),
(13, 'Mollis LLC', 'https://guardian.co.uk', 'fermentum fermentum arcu. Vestibulum ante ipsum primis in faucibus orci', 'In mi pede, nonummy ut, molestie in, tempus eu, ligula.', 'risus. Nulla eget metus eu erat semper rutrum. Fusce dolor', 'turpis vitae purus gravida sagittis. Duis gravida. Praesent eu nulla'),
(14, 'Imperdiet LLC', 'http://instagram.com', 'dolor egestas rhoncus. Proin nisl sem, consequat nec, mollis vitae,', 'Suspendisse dui. Fusce diam nunc, ullamcorper eu, euismod ac, fermentum', 'dis parturient montes, nascetur ridiculus mus. Donec dignissim magna a', 'ante blandit viverra. Donec tempus, lorem fringilla ornare placerat, orci'),
(15, 'Egestas A Scelerisque Inc.', 'http://twitter.com', 'erat, in consectetuer ipsum nunc id enim. Curabitur massa. Vestibulum', 'scelerisque scelerisque dui. Suspendisse ac metus vitae velit egestas lacinia.', 'Aenean euismod mauris eu elit. Nulla facilisi. Sed neque. Sed', 'tortor at risus. Nunc ac sem ut dolor dapibus gravida.');

-- --------------------------------------------------------

--
-- Table structure for table `project`
--

CREATE TABLE `project` (
  `id` mediumint UNSIGNED NOT NULL,
  `project_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `project_sem_year` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `project_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `project_working` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `project_not_working` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL COMMENT 'client id'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project`
--

INSERT INTO `project` (`id`, `project_name`, `project_sem_year`, `project_description`, `project_working`, `project_not_working`, `client_id`) VALUES
(1, 'Louis Gonzales', 'tempus eu,', 'lorem, eget mollis lectus pede et risus. Quisque libero lacus,', 'Proin mi. Aliquam gravida mauris ut mi. Duis risus odio,', 'senectus et netus et malesuada fames ac turpis egestas. Aliquam', 15),
(2, 'Louis Gill', 'accumsan laoreet', 'pede blandit congue. In scelerisque scelerisque dui. Suspendisse ac metus', 'nunc id enim. Curabitur massa. Vestibulum accumsan neque et nunc.', 'Integer tincidunt aliquam arcu. Aliquam ultrices iaculis odio. Nam interdum', 14),
(3, 'Jerry Miller', 'blandit congue.', 'ante, iaculis nec, eleifend non, dapibus rutrum, justo. Praesent luctus.', 'gravida mauris ut mi. Duis risus odio, auctor vitae, aliquet', 'parturient montes, nascetur ridiculus mus. Proin vel arcu eu odio', 13),
(4, 'Brian Collier', 'nibh sit', 'adipiscing elit. Curabitur sed tortor. Integer aliquam adipiscing lacus. Ut', 'libero lacus, varius et, euismod et, commodo at, libero. Morbi', 'convallis, ante lectus convallis est, vitae sodales nisi magna sed', 12),
(5, 'Marshall Stout', 'mollis non,', 'sapien molestie orci tincidunt adipiscing. Mauris molestie pharetra nibh. Aliquam', 'sapien. Nunc pulvinar arcu et pede. Nunc sed orci lobortis', 'fermentum convallis ligula. Donec luctus aliquet odio. Etiam ligula tortor,', 11),
(6, 'Karyn Guzman', 'non sapien', 'sociis natoque penatibus et magnis dis parturient montes, nascetur ridiculus', 'ut lacus. Nulla tincidunt, neque vitae semper egestas, urna justo', 'ut, pellentesque eget, dictum placerat, augue. Sed molestie. Sed id', 10),
(7, 'Amity Hammond', 'dignissim pharetra.', 'nec, malesuada ut, sem. Nulla interdum. Curabitur dictum. Phasellus in', 'hendrerit a, arcu. Sed et libero. Proin mi. Aliquam gravida', 'iaculis nec, eleifend non, dapibus rutrum, justo. Praesent luctus. Curabitur', 9),
(8, 'Salvador Blackwell', 'consequat, lectus', 'dolor vitae dolor. Donec fringilla. Donec feugiat metus sit amet', 'Praesent eu dui. Cum sociis natoque penatibus et magnis dis', 'nec, mollis vitae, posuere at, velit. Cras lorem lorem, luctus', 8),
(9, 'Brielle Nolan', 'enim non', 'aptent taciti sociosqu ad litora torquent per conubia nostra, per', 'semper. Nam tempor diam dictum sapien. Aenean massa. Integer vitae', 'ante dictum cursus. Nunc mauris elit, dictum eu, eleifend nec,', 7),
(10, 'Chase Guy', 'netus et', 'lacinia vitae, sodales at, velit. Pellentesque ultricies dignissim lacus. Aliquam', 'luctus lobortis. Class aptent taciti sociosqu ad litora torquent per', 'enim diam vel arcu. Curabitur ut odio vel est tempor', 6),
(11, 'Kitra Norton', 'sem. Nulla', 'dolor. Fusce feugiat. Lorem ipsum dolor sit amet, consectetuer adipiscing', 'auctor vitae, aliquet nec, imperdiet nec, leo. Morbi neque tellus,', 'dictum. Proin eget odio. Aliquam vulputate ullamcorper magna. Sed eu', 5),
(12, 'Kevin Levine', 'faucibus ut,', 'Proin vel nisl. Quisque fringilla euismod enim. Etiam gravida molestie', 'senectus et netus et malesuada fames ac turpis egestas. Fusce', 'sit amet metus. Aliquam erat volutpat. Nulla facilisis. Suspendisse commodo', 4),
(13, 'Odessa Rollins', 'cursus et,', 'Sed dictum. Proin eget odio. Aliquam vulputate ullamcorper magna. Sed', 'dictum sapien. Aenean massa. Integer vitae nibh. Donec est mauris,', 'ut quam vel sapien imperdiet ornare. In faucibus. Morbi vehicula.', 3),
(14, 'Liberty Jordan', 'nascetur ridiculus', 'massa. Quisque porttitor eros nec tellus. Nunc lectus pede, ultrices', 'cursus vestibulum. Mauris magna. Duis dignissim tempor arcu. Vestibulum ut', 'eu augue porttitor interdum. Sed auctor odio a purus. Duis', 2),
(15, 'Christine Malone', 'arcu. Sed', 'Donec consectetuer mauris id sapien. Cras dolor dolor, tempus non,', 'sed orci lobortis augue scelerisque mollis. Phasellus libero mauris, aliquam', 'a, dui. Cras pellentesque. Sed dictum. Proin eget odio. Aliquam', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` mediumint UNSIGNED NOT NULL,
  `user_username` text COLLATE utf8mb4_general_ci,
  `user_fullname` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_email` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_password` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `user_username`, `user_fullname`, `user_email`, `user_password`) VALUES
(1, 'antman', 'Nathan Altman', 'nathanaltman@gmail.com', 'b43537f814b9ef3c1ef831ebc00c93e17046f3f1b54cc20c5bfbfa2723da5739'),
(2, 'sapien.', 'Sasha Browning', 'yal3eyay@ridisposal.com', '25b98d0f2ed7d1373c3bb9cb973d06a2233ddbc326acba00e0eee526a5951397'),
(3, 'per', 'Vernon Walls', 'joymiguel70@vbmail.top', '91ad80cf90a3284e37d4ebe0b780a13cfa95c1881e5e69edade09aef6393709d'),
(4, 'quis', 'Drake Spencer', 'bradder@realhairlossmedicinecenter.com', '909ffd260856708f7fc2eeebd29aad7640dc34da6823da7979b268c1f78b3160'),
(5, 'lacus', 'Xandra Baxter', 'jek98@yandexmailserv.com', '66a564a3aefb4faaca9c97899a3cd08969b67b9f201617b942bfd7a22c7b99fe'),
(6, 'sit', 'Abra Farrell', 'pcarxt@sikatan.co', 'bfc903591d78895f7edbea8e947d3769f461334c44001a0eca084184abb99ae8'),
(7, 'montes,', 'Kareem Burton', 'tanawattoomto@toowerl.com', 'ec4e7dc9358797370cbf041b0c941f191aee430f8b9b9e5c738a72f2b2310500'),
(8, 'eu', 'Basil Rojas', 'fabienmolisak@wheelingfoods.net', '5a65df539742f922c3ea60a696025294179b95bab1e11807ff2e421fed99d658'),
(9, 'nunc.', 'Dane Chen', 'coco06@lorraineeliseraye.com', 'd29098c128a43f859ef69ac75029c7e4fa96b728b30d9e7961b8ac4da99e4270'),
(10, 'ligula.', 'Gil Hendricks', 'repecueso@maileronline.club', '425ffc9e76ffa57fabf88bfccbfd5d9035c9f188393d266b6838161349b9387b'),
(11, 'sagittis.', 'Abbot Robles', 'joerobertsaz@trulyfreeschool.org', '84c6c98161b6d39a8f30196eb7e7190bd0e6d89aa03cfcb1525218cae558363f'),
(12, 'Nam', 'Giacomo James', 'goodyforu@accountsite.me', '3fccfa4884adff3f04715b6a73d3e4eaa017356eabd693202de87e800fb03d7a'),
(13, 'a,', 'Inez Justice', 'ingredient89@besttimenews.xyz', '59bec8274585d199d716d6a89131c9e951aacaacad435775c13c28225e62a9b0'),
(14, 'non', 'Leah Morton', 'seriy0171@anjaybgo.com', '3f96165815192c7ee6448d069df489cf86387be0b82300f2aef3af5e0056e7e0'),
(15, 'elit,', 'Nash Shepherd', 'nata926677@visblackbox.com', '4f206db6ea22a89615b4d29c6ba82e5a0a2445812fe88dc1f1138c7a8c5c75d1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client_organisation`
--
ALTER TABLE `client_organisation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `organisation_id` (`organisation_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `organisation`
--
ALTER TABLE `organisation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `client_organisation`
--
ALTER TABLE `client_organisation`
  MODIFY `id` int NOT NULL AUTO_INCREMENT COMMENT 'client organisation id', AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` mediumint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `organisation`
--
ALTER TABLE `organisation`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `project`
--
ALTER TABLE `project`
  MODIFY `id` mediumint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` mediumint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `client_organisation`
--
ALTER TABLE `client_organisation`
  ADD CONSTRAINT `client_organisation_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `client_organisation_ibfk_2` FOREIGN KEY (`organisation_id`) REFERENCES `organisation` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `contact_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `project`
--
ALTER TABLE `project`
  ADD CONSTRAINT `project_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
