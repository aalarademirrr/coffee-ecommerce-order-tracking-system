<?php
include "db.php";

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') {
    header('location: ../admin_login.php');
    exit();
}


$message = '';

if (isset($_POST['update_status'])) {
    $orderCode = $_POST['order_code'] ?? '';
    $status = trim($_POST['status'] ?? 'pending');
    $paymentStatus = trim($_POST['payment_status'] ?? 'bekleniyor');

    $stmt = $conn->prepare("
        UPDATE orders
        SET status = ?, payment_status = ?
        WHERE (CASE WHEN order_group <> '' THEN order_group ELSE order_id END) = ?
    ");
    $stmt->bind_param("sss", $status, $paymentStatus, $orderCode);
    $stmt->execute();
    $message = 'Sipariş durumu güncellendi.';
}

$orders = $conn->query("
    SELECT
        CASE WHEN o.order_group <> '' THEN o.order_group ELSE o.order_id END AS order_code,
        MAX(o.date) AS order_date,
        MAX(o.name) AS customer_name,
        MAX(o.email) AS customer_email,
        MAX(o.number) AS customer_phone,
        MAX(o.address) AS delivery_address,
        MAX(o.method) AS payment_method,
        MAX(o.status) AS order_status,
        MAX(o.payment_status) AS payment_status,
        SUM(o.qty) AS total_items,
        SUM(o.qty * o.price) AS total_amount,
        GROUP_CONCAT(CONCAT(p.name, ' x', o.qty) ORDER BY p.name SEPARATOR ' | ') AS items
    FROM orders o
    LEFT JOIN products p ON p.product_id = o.product_id
    GROUP BY CASE WHEN o.order_group <> '' THEN o.order_group ELSE o.order_id END
    ORDER BY order_date DESC
");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Admin Sipariş Yönetimi</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f2f2f2; margin:0; padding:30px; }
        .container { max-width:1100px; margin:0 auto; background:#fff; border-radius:16px; padding:24px; box-shadow:0 0 40px rgba(0,0,0,.1); }
        .top-links { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; }
        .top-links a { background:#2f241d; color:#fff; text-decoration:none; padding:10px 14px; border-radius:10px; font-size:14px; }
        .order { border:1px solid #eee; border-radius:14px; padding:18px; margin-bottom:16px; }
        .meta { display:grid; grid-template-columns:repeat(3, 1fr); gap:10px; margin:14px 0; }
        .meta div { background:#f8f3ee; border-radius:10px; padding:10px; }
        select, button { padding:10px; border-radius:10px; border:1px solid #ddd; }
        button { background:#8a5a3b; color:#fff; border:none; cursor:pointer; }
        .row { display:flex; gap:10px; flex-wrap:wrap; align-items:center; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-links">
        <a href="../home.php">Siteye Dön</a>
        <a href="products.php">Ürün Yönetimi</a>
        <a href="admin_users.php">Kullanıcı Yönetimi</a>
        <a href="messages.php">Mesajlar</a>
        <a href="logout.php">Çıkış Yap</a>
    </div>

    <h2>Sipariş Yönetimi</h2>
    <?php if ($message !== ''): ?>
        <p style="background:#f8f3ee; padding:12px; border-radius:10px;"><?= htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php while ($row = $orders->fetch_assoc()) { ?>
        <div class="order">
            <h3 style="margin-top:0; color:#2f241d;"><?= htmlspecialchars($row['order_code']); ?></h3>
            <p><strong>Müşteri:</strong> <?= htmlspecialchars($row['customer_name']); ?> | <?= htmlspecialchars($row['customer_email']); ?> | <?= htmlspecialchars($row['customer_phone']); ?></p>
            <p><strong>Adres:</strong> <?= htmlspecialchars($row['delivery_address']); ?></p>
            <p><strong>Ürünler:</strong> <?= htmlspecialchars($row['items']); ?></p>

            <div class="meta">
                <div><strong>Tarih</strong><br><?= htmlspecialchars($row['order_date']); ?></div>
                <div><strong>Toplam Adet</strong><br><?= (int) $row['total_items']; ?></div>
                <div><strong>Toplam Tutar</strong><br><?= (int) $row['total_amount']; ?> TL</div>
            </div>

            <form method="post" class="row">
                <input type="hidden" name="order_code" value="<?= htmlspecialchars($row['order_code']); ?>">
                <label>Sipariş durumu</label>
                <select name="status">
                    <option value="pending" <?= $row['order_status'] === 'pending' ? 'selected' : ''; ?>>beklemede</option>
                    <option value="Hazırlanıyor" <?= $row['order_status'] === 'Hazırlanıyor' ? 'selected' : ''; ?>>hazırlanıyor</option>
                    <option value="kargoda" <?= $row['order_status'] === 'kargoda' ? 'selected' : ''; ?>>kargoda</option>
                    <option value="teslim edildi" <?= $row['order_status'] === 'teslim edildi' ? 'selected' : ''; ?>>teslim edildi</option>
                    <option value="iptal edildi" <?= $row['order_status'] === 'iptal edildi' ? 'selected' : ''; ?>>iptal edildi</option>
                </select>
                <label>Ödeme durumu</label>
                <select name="payment_status">
                    <option value="bekleniyor" <?= $row['payment_status'] === 'bekleniyor' ? 'selected' : ''; ?>>Bekleniyor</option>
                    <option value="kapida_odeme_bekleniyor" <?= in_array($row['payment_status'], ['kapida_odeme_bekleniyor', 'kapıda_ödeme_bekleniyor'], true) ? 'selected' : ''; ?>>Kapıda ödeme bekleniyor</option>
                    <option value="odeme_alindi" <?= in_array($row['payment_status'], ['odeme_alindi', 'ödeme_alındı'], true) ? 'selected' : ''; ?>>Ödeme alındı</option>
                    <option value="iade edildi" <?= $row['payment_status'] === 'iade edildi' ? 'selected' : ''; ?>>İade edildi</option>
                </select>
                <button type="submit" name="update_status">Kaydet</button>
            </form>
        </div>
    <?php } ?>
</div>
</body>
</html>
