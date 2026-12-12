-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Сен 25 2026 г., 10:00
-- Версия сервера: 8.0.13
-- Версия PHP: 7.3.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `eshop`
--
CREATE DATABASE IF NOT EXISTS `eshop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `eshop`;

-- --------------------------------------------------------

--
-- Структура таблицы `catalog`
--

DROP TABLE IF EXISTS `catalog`;
CREATE TABLE `catalog` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `author` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `pubyear` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `ordered_items`
--

DROP TABLE IF EXISTS `ordered_items`;
CREATE TABLE `ordered_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `login` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Хранимые процедуры
--

DELIMITER $$

--
-- Добавление товара в таблицу catalog
--
CREATE PROCEDURE IF NOT EXISTS `spAddItemToCatalog`(IN pTitle VARCHAR(255), IN pAuthor VARCHAR(255), IN pPrice DECIMAL(10,2), IN pPubyear INT)
BEGIN
  INSERT INTO `catalog` (`title`, `author`, `price`, `pubyear`) VALUES (pTitle, pAuthor, pPrice, pPubyear);
END$$

--
-- Выборка всех товаров из таблицы catalog
--
CREATE PROCEDURE IF NOT EXISTS `spGetCatalog`()
BEGIN
  SELECT * FROM `catalog`;
END$$

--
-- Выборка товаров из корзины и таблицы catalog
--
CREATE PROCEDURE IF NOT EXISTS `spGetItemsForBasket`(IN pIds VARCHAR(255))
BEGIN
  SET @sql = CONCAT('SELECT * FROM `catalog` WHERE `id` IN (', pIds, ')');
  PREPARE stmt FROM @sql;
  EXECUTE stmt;
  DEALLOCATE PREPARE stmt;
END$$

--
-- Добавление заказа в таблицу orders
--
CREATE PROCEDURE IF NOT EXISTS `spSaveOrder`(IN pOrderId VARCHAR(255), IN pCustomer VARCHAR(255), IN pEmail VARCHAR(255), IN pPhone VARCHAR(50), IN pAddress TEXT)
BEGIN
  INSERT INTO `orders` (`order_id`, `customer`, `email`, `phone`, `address`, `created`) VALUES (pOrderId, pCustomer, pEmail, pPhone, pAddress, UNIX_TIMESTAMP());
END$$

--
-- Добавление позиций заказа в таблицу ordered_items
--
CREATE PROCEDURE IF NOT EXISTS `spSaveOrderedItems`(IN pOrderId VARCHAR(255), IN pItemId INT, IN pQuantity INT)
BEGIN
  INSERT INTO `ordered_items` (`order_id`, `item_id`, `quantity`) VALUES (pOrderId, pItemId, pQuantity);
END$$

--
-- Выборка позиций из таблицы orders
--
CREATE PROCEDURE IF NOT EXISTS `spGetOrders`()
BEGIN
  SELECT * FROM `orders` ORDER BY `created` DESC;
END$$

--
-- Выборка товаров из таблиц ordered_items и catalog
--
CREATE PROCEDURE IF NOT EXISTS `spGetOrderedItems`(IN pOrderId VARCHAR(255))
BEGIN
  SELECT oi.*, c.title, c.author, c.price, c.pubyear
  FROM `ordered_items` oi
  JOIN `catalog` c ON oi.item_id = c.id
  WHERE oi.order_id = pOrderId;
END$$

--
-- Добавление админа в таблицу admins
--
CREATE PROCEDURE IF NOT EXISTS `spSaveAdmin`(IN pLogin VARCHAR(50), IN pPassword VARCHAR(255), IN pEmail VARCHAR(255))
BEGIN
  INSERT INTO `admins` (`login`, `password`, `email`, `created`) VALUES (pLogin, pPassword, pEmail, UNIX_TIMESTAMP());
END$$

--
-- Выборка админа из таблицы admins
--
CREATE PROCEDURE IF NOT EXISTS `spGetAdmin`(IN pLogin VARCHAR(50))
BEGIN
  SELECT * FROM `admins` WHERE `login` = pLogin;
END$$

DELIMITER ;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
