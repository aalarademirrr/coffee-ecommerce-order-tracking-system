<?php
include "db.php";
include "../components/shop_helpers.php";

session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') {
    header('location: ../admin_login.php');
    exit();
}


$message = '';

if (isset($_POST['add_product'])) {
    $product_id = substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyz'), 0, 20);
    $name = trim($_POST['name'] ?? '');
    $price = (int) ($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    $details = trim($_POST['product_details'] ?? '');
    $status = trim($_POST['status'] ?? 'active');
    $stock_qty = max(0, (int) ($_POST['stock_qty'] ?? 0));
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if ($name !== '' && $price > 0 && $image !== '' && $details !== '') {
        $stmt = $conn->prepare("INSERT INTO products(product_id, name, price, image, product_details, status, stock_qty, is_featured) VALUES(?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssisssii", $product_id, $name, $price, $image, $details, $status, $stock_qty, $is_featured);
        $stmt->execute();
        $message = 'Ürün eklendi.';
    } else {
        $message = 'Lütfen tüm alanları doldurun.';
    }
}

if (isset($_POST['update_product'])) {
    $product_id = $_POST['product_id'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $price = (int) ($_POST['price'] ?? 0);
    $image = trim($_POST['image'] ?? '');
    $details = trim($_POST['product_details'] ?? '');
    $status = trim($_POST['status'] ?? 'active');
    $stock_qty = max(0, (int) ($_POST['stock_qty'] ?? 0));
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, image = ?, product_details = ?, status = ?, stock_qty = ?, is_featured = ? WHERE product_id = ?");
    $stmt->bind_param("sisssiis", $name, $price, $image, $details, $status, $stock_qty, $is_featured, $product_id);
    $stmt->execute();
    $message = 'Ürün güncellendi.';
}

if (isset($_POST['delete_product'])) {
    $product_id = $_POST['product_id'] ?? '';
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("s", $product_id);
    $stmt->execute();
    $message = 'Ürün silindi.';
}

$products = $conn->query("
    SELECT
        p.*,
        COALESCE(SUM(c.qty), 0) AS cart_reserved
    FROM products p
    LEFT JOIN cart c ON p.product_id = c.product_id
    GROUP BY p.product_id
    ORDER BY p.is_featured DESC, p.name ASC
");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Ürün Yönetimi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 30px;
        }

        .topbar {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .topbar a {
            text-decoration: none;
            background: #2f241d;
            color: white;
            padding: 10px 14px;
            border-radius: 10px;
        }

        .grid {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 24px;
            align-items: start;
        }

        .panel {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-sizing: border-box;
        }

        button {
            background: #8a5a3b;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 14px;
            cursor: pointer;
        }

        .product-card {
            border: 1px solid #eee;
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 16px;
        }

        .product-card img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
            display: block;
            margin-bottom: 10px;
        }

        .meta {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 12px;
        }

        .meta div {
            background: #f7f2ec;
            border-radius: 10px;
            padding: 10px;
            font-size: 14px;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }

        .checkbox input {
            width: auto;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="topbar">
        <a href="index.php">Admin Ana Sayfa</a>
        <a href="admin_users.php">Kullanıcı Yönetimi</a>
        <a href="orders.php">Sipariş Yönetimi</a>
        <a href="messages.php">Mesajlar</a>
        <a href="edit_images.php">Görsel Yönetimi</a>
        <a href="logout.php">Çıkış Yap</a>
    </div>

    <?php if ($message !== ''): ?>
        <div class="panel" style="margin-bottom:20px;"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="grid">
        <div class="panel">
            <h2>Yeni Ürün Ekle</h2>
            <form method="post">
                <input type="text" name="name" placeholder="Ürün adı" required>
                <input type="number" name="price" placeholder="Fiyat" required>
                <input type="number" name="stock_qty" placeholder="Stok adedi" min="0" value="25" required>
                <input type="text" name="image" placeholder="Resim dosya adı, örnek: kahve.jpg" required>
                <textarea name="product_details" placeholder="Ürün açıklaması" required></textarea>
                <select name="status">
                    <option value="active">Aktif</option>
                    <option value="deactive">Pasif</option>
                </select>
                <label class="checkbox">
                    <input type="checkbox" name="is_featured">
                    Öne çıkan ürün olarak işaretle
                </label>
                <button type="submit" name="add_product">Ürün Ekle</button>
            </form>
        </div>

        <div class="panel">
            <h2>Ürün Listesi</h2>
            <?php while ($row = $products->fetch_assoc()) { $row = localize_product_record($row); ?>
                <div class="product-card">
                    <img src="../img/<?php echo htmlspecialchars($row['image']); ?>" alt="">
                    <div class="meta">
                        <div><strong>Stok</strong><br><?php echo (int) $row['stock_qty']; ?></div>
                        <div><strong>Sepette</strong><br><?php echo (int) $row['cart_reserved']; ?></div>
                        <div><strong>Durum</strong><br><?php echo $row['status'] === 'active' ? 'Aktif' : 'Pasif'; ?></div>
                    </div>
                    <form method="post">
                        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($row['product_id']); ?>">
                        <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                        <input type="number" name="price" value="<?php echo (int) $row['price']; ?>" required>
                        <input type="number" name="stock_qty" value="<?php echo (int) $row['stock_qty']; ?>" min="0" required>
                        <input type="text" name="image" value="<?php echo htmlspecialchars($row['image']); ?>" required>
                        <textarea name="product_details" required><?php echo htmlspecialchars($row['product_details']); ?></textarea>
                        <select name="status">
                            <option value="active" <?php echo $row['status'] === 'active' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="deactive" <?php echo $row['status'] === 'deactive' ? 'selected' : ''; ?>>Pasif</option>
                        </select>
                        <label class="checkbox">
                            <input type="checkbox" name="is_featured" <?php echo (int) $row['is_featured'] === 1 ? 'checked' : ''; ?>>
                            Öne çıkan ürün
                        </label>
                        <button type="submit" name="update_product">Güncelle</button>
                        <button type="submit" name="delete_product" onclick="return confirm('Bu ürün silinsin mi?');" style="background:#2f241d;">Sil</button>
                    </form>
                </div>
            <?php } ?>
        </div>
    </div>
</body>
</html>
