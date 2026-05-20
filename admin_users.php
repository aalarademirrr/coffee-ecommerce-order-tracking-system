<?php
include "db.php";

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') {
    header('location: ../admin_login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Admin Kullanıcı Paneli</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 980px;
            margin: 0 auto;
            background: white;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.1);
        }

        h2 {
            margin-top: 0;
            color: #2f241d;
        }

        .top-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .top-links a {
            background: #2f241d;
            color: #fff;
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 14px;
        }

        .user {
            padding: 16px;
            border: 1px solid #eee;
            border-radius: 14px;
            margin-bottom: 14px;
        }

        .meta {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin: 12px 0;
        }

        .meta div {
            background: #f8f3ee;
            border-radius: 10px;
            padding: 10px;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        form {
            margin: 0;
        }

        button {
            padding: 9px 12px;
            cursor: pointer;
            border: none;
            border-radius: 10px;
            color: white;
        }

        .admin {
            background: #2f855a;
        }

        .userbtn {
            background: #c05621;
        }

        .delete {
            background: #2d3748;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-links">
        <a href="../home.php">Siteye Dön</a>
        <a href="products.php">Ürün Yönetimi</a>
        <a href="orders.php">Sipariş Yönetimi</a>
        <a href="messages.php">Mesajlar</a>
        <a href="edit_images.php">Resim Yönetimi</a>
        <a href="logout.php">Çıkış Yap</a>
    </div>

    <h2>Kullanıcı Yönetimi</h2>

    <?php
    $result = $conn->query("
        SELECT
            u.*,
            COALESCE((SELECT COUNT(*) FROM orders o WHERE o.user_id = u.user_id), 0) AS order_count,
            COALESCE((SELECT COUNT(*) FROM wishlist w WHERE w.user_id = u.user_id), 0) AS wishlist_count
        FROM users u
        ORDER BY u.user_type DESC, u.name ASC
    ");

    while ($row = $result->fetch_assoc()) {
    ?>
        <div class="user">
            <b><?php echo htmlspecialchars($row['name']); ?></b><br>
            Email: <?php echo htmlspecialchars($row['email']); ?><br>
            Rol: <?php echo htmlspecialchars($row['user_type']); ?>

            <div class="meta">
                <div><strong>Kullanıcı ID</strong><br><?php echo htmlspecialchars($row['user_id']); ?></div>
                <div><strong>Sipariş</strong><br><?php echo (int) $row['order_count']; ?></div>
                <div><strong>Favori</strong><br><?php echo (int) $row['wishlist_count']; ?></div>
            </div>

            <div class="actions">
                <form action="make_admin.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['user_id']); ?>">
                    <input type="hidden" name="type" value="admin">
                    <button class="admin">Admin Yap</button>
                </form>

                <form action="make_admin.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['user_id']); ?>">
                    <input type="hidden" name="type" value="user">
                    <button class="userbtn">Adminliği Kaldır</button>
                </form>

                <?php if ($row['user_id'] !== ($_SESSION['user_id'] ?? '')): ?>
                    <form action="delete_user.php" method="POST" onsubmit="return confirm('Bu kullanıcı silinsin mi?');">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($row['user_id']); ?>">
                        <button class="delete">Kullanıcıyi Sil</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php } ?>
</div>
</body>
</html>
