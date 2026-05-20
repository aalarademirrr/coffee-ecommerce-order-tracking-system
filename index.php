<?php
include "db.php";

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') {
    header('location: ../admin_login.php');
    exit();
}

$userCount = (int) $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$productCount = (int) $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$messageCount = (int) $conn->query("SELECT COUNT(*) AS total FROM message")->fetch_assoc()['total'];
$orderCount = (int) $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
$featuredCount = 0;

$featuredColumn = $db->query("SHOW COLUMNS FROM products LIKE 'is_featured'");
if ($featuredColumn && $featuredColumn->num_rows > 0) {
    $featuredCount = (int) $conn->query("SELECT COUNT(*) AS total FROM products WHERE is_featured = 1")->fetch_assoc()['total'];
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Admin Paneli</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f1ed; margin:0; padding:30px; }
        .wrap { max-width:1100px; margin:0 auto; }
        .hero { background:linear-gradient(135deg, #2f241d, #8a5a3b); color:#fff; padding:28px; border-radius:20px; margin-bottom:24px; }
        .links { display:flex; gap:12px; flex-wrap:wrap; margin-top:16px; }
        .links a { background:#fff; color:#2f241d; padding:10px 14px; border-radius:10px; text-decoration:none; font-weight:700; }
        .grid { display:grid; grid-template-columns:repeat(5, 1fr); gap:16px; }
        .card { background:#fff; border-radius:16px; padding:20px; box-shadow:0 10px 30px rgba(0,0,0,.08); }
        .card h3 { margin:0; font-size:30px; color:#8a5a3b; }
        .card p { color:#5d5148; }
        @media (max-width: 900px) { .grid { grid-template-columns:repeat(2, 1fr); } }
        @media (max-width: 600px) { .grid { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="hero">
            <h1>Admin Kontrol Merkezi</h1>
            <p>Kullanıcılar, ürünler, siparişler ve gelen mesajlar tek merkezden yönetilebilir.</p>
            <div class="links">
                <a href="products.php">Ürün Yönetimi</a>
                <a href="orders.php">Sipariş Yönetimi</a>
                <a href="admin_users.php">Kullanıcı Yönetimi</a>
                <a href="messages.php">Mesajlar</a>
                <a href="../home.php">Siteye Dön</a>
            </div>
        </div>

        <div class="grid">
            <div class="card">
                <h3><?= $userCount; ?></h3>
                <p>Toplam kullanıcı</p>
            </div>
            <div class="card">
                <h3><?= $productCount; ?></h3>
                <p>Toplam ürün</p>
            </div>
            <div class="card">
                <h3><?= $orderCount; ?></h3>
                <p>Toplam sipariş satırı</p>
            </div>
            <div class="card">
                <h3><?= $messageCount; ?></h3>
                <p>Gelen mesaj</p>
            </div>
            <div class="card">
                <h3><?= $featuredCount; ?></h3>
                <p>Öne çıkan ürün</p>
            </div>
        </div>
    </div>
</body>
</html>
