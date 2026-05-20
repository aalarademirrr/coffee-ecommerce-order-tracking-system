<?php

/*
 * InfinityFree veritabani bilgilerini buradan degistirin.
 *
 * InfinityFree panelinde MySQL Databases bolumunde su bilgiler gorunur:
 * - MySQL Host Name  -> DB_HOST
 * - MySQL User Name  -> DB_USER
 * - MySQL Password   -> DB_PASS
 * - MySQL DB Name    -> DB_NAME
 *
 * Lokal XAMPP icin asagidaki varsayilanlar calisir.
 */
if (!defined('DB_HOST')) {
    define('DB_HOST', 'sql309.infinityfree.com');
}

if (!defined('DB_NAME')) {
    define('DB_NAME', 'if0_41894150_coffee_shop');
}

if (!defined('DB_USER')) {
    define('DB_USER', 'if0_41894150');
}

if (!defined('DB_PASS')) {
    define('DB_PASS', 'Kofi12Page');
}

if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', 'utf8mb4');
}
