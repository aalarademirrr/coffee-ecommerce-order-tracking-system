<?php

require_once __DIR__ . '/../components/config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    http_response_code(500);
    die('DB bağlantı hatası. InfinityFree MySQL bilgilerini components/config.php dosyasında kontrol edin.');
}

$conn->set_charset(DB_CHARSET);

// Admin dosyalarinda iki isim de kullaniliyor.
$db = $conn;
