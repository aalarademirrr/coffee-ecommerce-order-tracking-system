<?php
include "db.php";

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') {
    header('location: ../admin_login.php');
    exit();
}

$message = '';

if (isset($_POST['delete_message'])) {
    $messageId = $_POST['message_id'] ?? '';
    if ($messageId !== '') {
        $stmt = $conn->prepare("DELETE FROM message WHERE message_id = ?");
        $stmt->bind_param("s", $messageId);
        $stmt->execute();
        $message = 'Mesaj silindi.';
    }
}

$messages = $conn->query("SELECT * FROM message ORDER BY message_id DESC");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Admin Mesajlar</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f2f2f2; margin:0; padding:30px; }
        .container { max-width:1000px; margin:0 auto; background:#fff; border-radius:16px; padding:24px; box-shadow:0 0 40px rgba(0,0,0,.1); }
        .top-links { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; }
        .top-links a { background:#2f241d; color:#fff; text-decoration:none; padding:10px 14px; border-radius:10px; font-size:14px; }
        .card { border:1px solid #eee; border-radius:14px; padding:18px; margin-bottom:16px; }
        button { background:#2f241d; color:#fff; border:none; border-radius:10px; padding:10px 14px; cursor:pointer; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-links">
        <a href="../home.php">Siteye Dön</a>
        <a href="products.php">Ürün Yönetimi</a>
        <a href="orders.php">Sipariş Yönetimi</a>
        <a href="admin_users.php">Kullanıcı Yönetimi</a>
    </div>

    <h2>Gelen Mesajlar</h2>
    <?php if ($message !== ''): ?>
        <p style="background:#f8f3ee; padding:12px; border-radius:10px;"><?= htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <?php while ($row = $messages->fetch_assoc()) { ?>
        <div class="card">
            <p><strong>Ad:</strong> <?= htmlspecialchars($row['name']); ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($row['email']); ?></p>
            <p><strong>Telefon:</strong> <?= htmlspecialchars($row['number']); ?></p>
            <p><strong>Mesaj:</strong> <?= nl2br(htmlspecialchars($row['message'])); ?></p>
            <form method="post" onsubmit="return confirm('Bu mesaj silinsin mi?');">
                <input type="hidden" name="message_id" value="<?= htmlspecialchars($row['message_id']); ?>">
                <button type="submit" name="delete_message">Mesaji Sil</button>
            </form>
        </div>
    <?php } ?>
</div>
</body>
</html>
