-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1:3306:3307
-- Üretim Zamanı: 09 May 2026, 20:34:56
-- Sunucu sürümü: 10.4.32-MariaDB
-- PHP Sürümü: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `coffee_shop`
--

DROP TABLE IF EXISTS `wishlist`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `subscribers`;
DROP TABLE IF EXISTS `site_images`;
DROP TABLE IF EXISTS `product_reviews`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `organization`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `message`;
DROP TABLE IF EXISTS `customer_addresses`;
DROP TABLE IF EXISTS `cart`;
DROP TABLE IF EXISTS `admin`;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `admin`
--

CREATE TABLE `admin` (
  `admin_id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL,
  `profile` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `email`, `password`, `profile`) VALUES
('AaUJiv9kDMrEJY5jIuPd', 'Yash Parmar', 'yash@gmail.com', 'd39b5a3b8a1f761686687e10a77d369ab8e97f03', 'WhatsApp Image 2024-09-21 at 23.24.44_a7c2f96d.jpg'),
('ToKI0Jt6xOjBfwUh3wy4', 'Kano Sojitra', 'kano@gmail.com', '3eef87363e2ffb31bf490b2dafc2c3c9f7a25662', 'IMG_20240116_170443_544.jpg'),
('SUPuJU8PJ7PTUvYijPp5', 'Kano Sojitra', 'kanosojitra@gmail.com', '3eef87363e2ffb31bf490b2dafc2c3c9f7a25662', 'IMG_20240116_170443_544.jpg'),
('', '', 'alara.demir@ogr.gelisim.edu.tr', '1234', ''),
('', '', 'alara.demir@ogr.gelisim.edu.tr', '1234', '');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cart`
--

CREATE TABLE `cart` (
  `cart_id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `product_id` varchar(20) NOT NULL,
  `price` int(10) NOT NULL,
  `qty` int(2) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `product_id`, `price`, `qty`) VALUES
('1PJNnixzgKDB9E5HWSkB', '5PnlOYI142tVBAOehmFq', 'wPN9uEUShtYt9G38y2oI', 100, 1),
('ph7lWVuqEZUPAm7o95Xl', '5PnlOYI142tVBAOehmFq', 'oX55laOBiwOgEOtu33Km', 200, 1),
('69fbcbf21a118', '0vjwzb739tyenp48mrcq', 'oX55laOBiwOgEOtu33Km', 200, 167),
('69fbcc1eac3ec', '0vjwzb739tyenp48mrcq', '7esL5AXHZnE9FJaPOyg1', 60, 5),
('69fbcc746ff0e', '0vjwzb739tyenp48mrcq', '8irY4357LmeADiGSZwao', 320, 7);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `customer_addresses`
--

CREATE TABLE `customer_addresses` (
  `address_id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `city` varchar(80) NOT NULL,
  `district` varchar(80) NOT NULL,
  `address_line` varchar(255) NOT NULL,
  `address_type` varchar(20) NOT NULL DEFAULT 'home',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `customer_addresses`
--

INSERT INTO `customer_addresses` (`address_id`, `user_id`, `full_name`, `phone`, `city`, `district`, `address_line`, `address_type`, `created_at`, `updated_at`) VALUES
('69ff70dc79fb8', 'hgys7xcdp8ia2jm5bt4o', 'alara', '5645646440', 'istanbul', 'küçükçekmece', 'inönü mah.', 'home', '2026-05-09 20:37:32', '2026-05-09 20:37:32');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `message`
--

CREATE TABLE `message` (
  `message_id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(11) NOT NULL,
  `message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `message`
--

INSERT INTO `message` (`message_id`, `user_id`, `name`, `email`, `number`, `message`) VALUES
('NXzxG9RpCit7l8IzTfCH', 'cbGCKttJQq3Zv6b6r1Aq', 'Niraj Sojitra', 'nirajsojitra11@gmail.com', '06351505351', 'how r u ?'),
('j1UdviaKIxsKEu5fR0dL', 'MlO6uFgDQCfttM1eKnl3', 'Nayan Parmar', 'nayanparmar@gmail.com', '7865435678', 'hello');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `orders`
--

CREATE TABLE `orders` (
  `order_id` varchar(20) NOT NULL,
  `order_group` varchar(30) NOT NULL DEFAULT '',
  `user_id` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `address_type` varchar(10) NOT NULL,
  `method` varchar(50) NOT NULL,
  `product_id` varchar(20) NOT NULL,
  `price` int(10) NOT NULL,
  `qty` int(10) NOT NULL,
  `date` date NOT NULL,
  `status` varchar(50) NOT NULL,
  `payment_status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `orders`
--

INSERT INTO `orders` (`order_id`, `order_group`, `user_id`, `name`, `number`, `email`, `address`, `address_type`, `method`, `product_id`, `price`, `qty`, `date`, `status`, `payment_status`) VALUES
('XtaSIDSx73dynBwxOX9b', '', 'MlO6uFgDQCfttM1eKnl3', 'Nayan Parmar', '7865435678', 'nayanparmar@gmail.com', 'bapod, 2, vadodara, india, 390012', 'home', 'cash on delivery', 'bSADEsBxuWCB0QKUMctR', 170, 1, '2024-10-23', 'canceled', ''),
('FEgVPvwcQOiFJ6J1KPZ0', '', 'MlO6uFgDQCfttM1eKnl3', 'Nayan Parmar', '7865435678', 'nayanparmar@gmail.com', 'bapod, 2, vadodara, india, 390012', 'home', 'cash on delivery', 'wf6PS7stkDlxojnPrfEY', 120, 1, '2024-10-23', 'complete', 'complete'),
('XM9W1UybaSc9aq2vqvVU', '', 'MlO6uFgDQCfttM1eKnl3', 'Nayan Parmar', '7865435678', 'nayanparmar@gmail.com', 'bapod, 2, vadodara, india, 390012', 'home', 'cash on delivery', 'E8fWA0ZTMphzudQXZHiP', 500, 1, '2024-10-23', 'complete', 'complete'),
('0FroTE8xKz2rEDy25SGR', '', 'JusW6dP5snqXGDDQjs36', 'Nayan Parmar', '0635150535', 'nirajsojitra11@gmail.com', 'near bus station, 1, hariyasan, India, 360410', 'home', 'cash on delivery', 'wPN9uEUShtYt9G38y2oI', 100, 2, '2024-11-08', 'canceled', 'complete'),
('S5aqLVfGS1lR8CmZGqR3', '', '7ARGJozQ6HvgLuxr5Wx2', 'Niraj Sojitra', '6351505351', 'nirajsojitra11@gmail.com', 'near bus station, 2, hariyasan, India, 360410', 'home', 'cash on delivery', '8irY4357LmeADiGSZwao', 320, 1, '2024-11-09', 'pending', ''),
('Rg5M6LgT9w8en4WijyGh', '', '7ARGJozQ6HvgLuxr5Wx2', 'Niraj Sojitra', '6351505351', 'nirajsojitra11@gmail.com', 'near bus station, 2, hariyasan, India, 360410', 'home', 'cash on delivery', 'WE1fLA10Tg5CXiFoClem', 250, 2, '2024-11-09', 'pending', ''),
('69ff70dc744f0', 'ORD-0DC744EA', 'hgys7xcdp8ia2jm5bt4o', 'alara', '5645646440', 'aalarademirrr@gmail.com', 'inönü mah., küçükçekmece, istanbul', 'home', 'Kapida odeme', 'oX55laOBiwOgEOtu33Km', 200, 1, '2026-05-09', 'Hazırlanıyor', 'kapıda_odeme_bekleniyor');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `organization`
--

CREATE TABLE `organization` (
  `user_id` varchar(20) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `number` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `organization`
--

INSERT INTO `organization` (`user_id`, `name`, `email`, `number`) VALUES
('7ARGJozQ6HvgLuxr5Wx2', 'Niraj Sojitra', 'nirajsojitra11@gmail.com', '06351505351'),
('cbGCKttJQq3Zv6b6r1Aq', 'Nayan Parmar', 'nayanparmar@gmail.com', '6351505351');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `products`
--

CREATE TABLE `products` (
  `product_id` varchar(20) NOT NULL,
  `name` varchar(250) NOT NULL,
  `price` int(50) NOT NULL,
  `image` varchar(255) NOT NULL,
  `product_details` varchar(1000) NOT NULL,
  `status` varchar(100) NOT NULL,
  `stock_qty` int(11) NOT NULL DEFAULT 25,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `products`
--

INSERT INTO `products` (`product_id`, `name`, `price`, `image`, `product_details`, `status`, `stock_qty`, `is_featured`) VALUES
('wPN9uEUShtYt9G38y2oI', 'Green Africana ', 100, 'green africana.jpg', 'Green Africana offers eco-conscious coffee, rooted in African heritage. Sustainably farmed, rich in flavor, and crafted with care, it celebrates culture, wellness, and nature while promoting ethical trade, community growth, and authentic African pride.', 'active', 25, 0),
('u6hSF1Tn6W54sS2Xnbtz', 'nutracitta coffee ', 290, 'nutracitta coffee 17.png', 'Nutracitta Coffee is a premium blend that combines rich flavors and health benefits. Sourced from high-altitude farms, it offers a smooth, aromatic experience, promoting wellness and vitality with every sip.', 'active', 25, 0),
('X4lfIVnQvKjyrJAdiKgx', 'green coffee seed powder', 600, 'green coffee seed powder 25.png', 'Green coffee seed powder is made from unroasted coffee beans, retaining natural antioxidants and chlorogenic acids. Known for its earthy taste, it supports wellness, boosts energy, and promotes a healthy lifestyle with gentle vitality.', 'active', 25, 0),
('oX55laOBiwOgEOtu33Km', 'Amerikan Siyah Kahvesi', 200, 'american coffee.jpg', 'Amerikan Siyah Kahvesi, sade ama güçlü bir kahve deneyimi sunar. Süt ve şeker olmadan servis edilir; kavrulmuş çekirdeğin saf tadını, derin aromasını ve yumuşak bitişini öne çıkarır.', 'active', 24, 0),
('8AfsRRusTUEGLqSP2Bmx', 'Coffea Canephora ', 150, 'Coffea Canephora.jpg', 'Coffea canephora, commonly known as Robusta, offers a strong, bold flavor with earthy notes. Naturally higher in caffeine, it provides intense energy, a full body, and rich crema, making it ideal for espressos and blends.', 'active', 25, 0),
('XlAhuyblsNrqxkAAUtyE', 'premium green coofee beans ', 340, 'premium green coofee beans 16.png', 'Our premium green coffee beans boast a vibrant aroma and rich flavor profile, sourced from the finest farms. They are meticulously selected for quality, ensuring a perfect roast every time. Enjoy freshness!', 'active', 25, 0),
('8irY4357LmeADiGSZwao', 'Nicaragua Arabica ', 320, 'Nicaragua Arabica.webp', 'Nicaragua 100% Arabica boasts smooth, balanced flavors with notes of chocolate, citrus, and floral sweetness. Grown in volcanic soils, it delivers a rich aroma, bright acidity, and silky body, celebrating pure specialty coffee excellence.', 'active', 25, 0),
('5Bs3qHdq0f8YelVYfbxM', 'mushroom coffee ', 430, 'mushroom coffee 19.png', 'Mushroom coffee blends traditional coffee with medicinal mushrooms like lion&#39;s mane and chaga, offering a rich, earthy flavor. It boosts energy, enhances focus, and supports immune health without jitters.', 'active', 25, 0),
('7esL5AXHZnE9FJaPOyg1', 'Coffee chai', 60, 'coffee chai 31.png', 'Coffee Chai blends rich espresso with spiced chai, uniting bold coffee intensity and aromatic warmth. Infused with cinnamon, cardamom, and cloves, it offers a creamy, energizing drink that’s both comforting and exotic in flavor.', 'deactive', 25, 0);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `product_reviews`
--

CREATE TABLE `product_reviews` (
  `review_id` varchar(20) NOT NULL,
  `product_id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `rating` int(1) NOT NULL,
  `comment` varchar(600) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `site_images`
--

CREATE TABLE `site_images` (
  `id` int(11) NOT NULL,
  `img_key` varchar(50) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `site_images`
--

INSERT INTO `site_images` (`id`, `img_key`, `image_path`) VALUES
(1, 'slider1', NULL),
(2, 'slider2', NULL),
(3, 'slider3', NULL),
(4, 'slider4', NULL),
(5, 'slider5', NULL),
(6, 'slider6', NULL),
(7, 'slider7', NULL),
(8, 'slider8', NULL),
(9, 'slider9', NULL),
(10, 'slider10', NULL),
(11, 'slider11', NULL),
(12, 'slider12', NULL),
(13, 'slider13', NULL),
(14, 'slider14', NULL),
(15, 'slider15', NULL),
(16, 'slider16', NULL),
(17, 'slider17', NULL),
(18, 'slider18', NULL),
(19, 'slider19', NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `subscribers`
--

CREATE TABLE `subscribers` (
  `user_id` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `subscribers`
--

INSERT INTO `subscribers` (`user_id`, `email`) VALUES
('7ARGJozQ6HvgLuxr5Wx2', 'nirajsojitra@gmail.com'),
('cbGCKttJQq3Zv6b6r1Aq', 'nayanparmar@gmail.com'),
('5PnlOYI142tVBAOehmFq', 'niraj@gmail.com'),
('5o97nxhujr321c4bwgdq', ''),
('h234bckegjkcm6809nd', 'ilaydemir@12gmail.com');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `user_id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(50) NOT NULL,
  `user_type` varchar(100) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `user_type`) VALUES
('0vjwzb739tyenp48mrcq', 'mustafa58', 'mustibaba58@gmail.com', 'mustibaba3758', 'admin'),
('hgys7xcdp8ia2jm5bt4o', 'alara', 'aalarademirrr@gmail.com', '4444', 'user'),
('h234bckegjkcm6809nd', 'alara', 'alara.demir@ogr.gelisim.edu.tr', '1234', 'admin');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wishlist`
--

CREATE TABLE `wishlist` (
  `wishlist_id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `product_id` varchar(20) NOT NULL,
  `price` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `wishlist`
--

INSERT INTO `wishlist` (`wishlist_id`, `user_id`, `product_id`, `price`) VALUES
('FINrYtcffeF6ayEqQ0UY', '7ARGJozQ6HvgLuxr5Wx2', '8irY4357LmeADiGSZwao', 320),
('pfiBOI3Z6DHVCmIhw8eL', 'cbGCKttJQq3Zv6b6r1Aq', 'oX55laOBiwOgEOtu33Km', 200),
('NVU06PlObntMSH0nQCrg', 'cbGCKttJQq3Zv6b6r1Aq', 'wPN9uEUShtYt9G38y2oI', 100),
('MuZzjHcWuE1LbLPR07bk', '7ARGJozQ6HvgLuxr5Wx2', 'oX55laOBiwOgEOtu33Km', 200),
('QcepeEQrOX69ef1Jnr4P', '5PnlOYI142tVBAOehmFq', 'oX55laOBiwOgEOtu33Km', 200),
('sXwKYmqHZpYKvb1fZdcm', '5PnlOYI142tVBAOehmFq', 'wPN9uEUShtYt9G38y2oI', 100),
('l9QkRPhqgSH0CovrU2aI', '7ARGJozQ6HvgLuxr5Wx2', 'wPN9uEUShtYt9G38y2oI', 100),
('KBvpRSoYDIr4QBu6sGPU', 'JusW6dP5snqXGDDQjs36', 'wPN9uEUShtYt9G38y2oI', 100),
('69fbca5e38d1d', '0vjwzb739tyenp48mrcq', '8irY4357LmeADiGSZwao', 320),
('69fbca607a38c', '0vjwzb739tyenp48mrcq', 'XlAhuyblsNrqxkAAUtyE', 340),
('69fbca6147841', '0vjwzb739tyenp48mrcq', '8AfsRRusTUEGLqSP2Bmx', 150),
('69fbca61cedae', '0vjwzb739tyenp48mrcq', 'oX55laOBiwOgEOtu33Km', 200),
('69fbca63a9f10', '0vjwzb739tyenp48mrcq', 'X4lfIVnQvKjyrJAdiKgx', 600),
('69fbca69badb7', '0vjwzb739tyenp48mrcq', '7esL5AXHZnE9FJaPOyg1', 60),
('69fbccb0074c6', '0vjwzb739tyenp48mrcq', 'wPN9uEUShtYt9G38y2oI', 100),
('69fbccb2801cd', '0vjwzb739tyenp48mrcq', 'u6hSF1Tn6W54sS2Xnbtz', 290),
('69fbccbb771b9', '0vjwzb739tyenp48mrcq', '5Bs3qHdq0f8YelVYfbxM', 430);

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD PRIMARY KEY (`address_id`),
  ADD UNIQUE KEY `uniq_user_address` (`user_id`);

--
-- Tablo için indeksler `site_images`
--
ALTER TABLE `site_images`
  ADD PRIMARY KEY (`id`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `site_images`
--
ALTER TABLE `site_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
