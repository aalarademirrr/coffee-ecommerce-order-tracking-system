<?php
include './components/connect.php';
include './components/shop_helpers.php';

start_shop_session();
$user_id = get_logged_in_user_id();
redirect_if_guest($user_id);
handle_logout_request();
ensure_shop_extensions($conn);

$success_msg = [];
$warning_msg = [];

if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = trim($_POST['password'] ?? '');

    if ($name === '' || $email === '') {
        $warning_msg[] = 'Ad ve email alanlari zorunludur.';
    } else {
        if ($password !== '') {
            $update = $conn->prepare("UPDATE users SET name = ?, email = ?, password = ? WHERE user_id = ?");
            $update->execute([$name, $email, $password, $user_id]);
        } else {
            $update = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE user_id = ?");
            $update->execute([$name, $email, $user_id]);
        }

        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $success_msg[] = 'Profil bilgileriniz güncellendi.';
    }
}

if (isset($_POST['save_address'])) {
    $payload = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'district' => trim($_POST['district'] ?? ''),
        'address_line' => trim($_POST['address_line'] ?? ''),
        'address_type' => trim($_POST['address_type'] ?? 'home'),
    ];

    if (in_array('', $payload, true)) {
        $warning_msg[] = 'Adres formundaki tüm alanları doldurun.';
    } else {
        save_user_address($conn, $user_id, $payload);
        $success_msg[] = 'Kayıtlı adresiniz güncellendi.';
    }
}

$userStmt = $conn->prepare("SELECT * FROM users WHERE user_id = ? LIMIT 1");
$userStmt->execute([$user_id]);
$user = $userStmt->fetch(PDO::FETCH_ASSOC);

$savedAddress = get_user_saved_address($conn, $user_id);

$orderCountStmt = $conn->prepare("SELECT COUNT(DISTINCT CASE WHEN order_group <> '' THEN order_group ELSE order_id END) FROM orders WHERE user_id = ?");
$orderCountStmt->execute([$user_id]);
$orderCount = (int) $orderCountStmt->fetchColumn();

$wishlistCountStmt = $conn->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
$wishlistCountStmt->execute([$user_id]);
$wishlistCount = (int) $wishlistCountStmt->fetchColumn();

$cartCountStmt = $conn->prepare("SELECT COALESCE(SUM(qty),0) FROM cart WHERE user_id = ?");
$cartCountStmt->execute([$user_id]);
$cartCount = (int) $cartCountStmt->fetchColumn();

$recentOrdersStmt = $conn->prepare("
    SELECT
        CASE WHEN order_group <> '' THEN order_group ELSE order_id END AS order_code,
        MAX(date) AS order_date,
        SUM(price * qty) AS total_amount,
        SUM(qty) AS total_items,
        MAX(status) AS order_status,
        MAX(payment_status) AS payment_status
    FROM orders
    WHERE user_id = ?
    GROUP BY CASE WHEN order_group <> '' THEN order_group ELSE order_id END
    ORDER BY order_date DESC
    LIMIT 4
");
$recentOrdersStmt->execute([$user_id]);
$recentOrders = $recentOrdersStmt->fetchAll(PDO::FETCH_ASSOC);

$wishlistStmt = $conn->prepare("
    SELECT p.product_id, p.name, p.price, p.image, p.status
    FROM wishlist w
    INNER JOIN products p ON w.product_id = p.product_id
    WHERE w.user_id = ?
    ORDER BY p.name ASC
    LIMIT 4
");
$wishlistStmt->execute([$user_id]);
$wishlistItems = $wishlistStmt->fetchAll(PDO::FETCH_ASSOC);
$wishlistItems = array_map('localize_product_record', $wishlistItems);
?>

<style>
<?php include './style.css'; ?>
</style>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kullanıcı Paneli</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<?php include './components/header.php'; ?>

<div class="main">
    <div class="banner">
        <h1>Panelim</h1>
    </div>

    <div class="title2">
        <a href="home.php">HOME</a><span> / PANELİM</span>
    </div>

    <section style="padding:3rem 6%; display:grid; gap:2rem;">
        <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:1rem;">
            <div style="background:#fff8f1; border-radius:1.25rem; padding:1.5rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                <h3 style="font-size:2rem; color:#8a5a3b;"><?= $orderCount; ?></h3>
                <p style="color:#5d5148;">Toplam sipariş</p>
            </div>
            <div style="background:#fff; border-radius:1.25rem; padding:1.5rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                <h3 style="font-size:2rem; color:#8a5a3b;"><?= $wishlistCount; ?></h3>
                <p style="color:#5d5148;">Favori ürün</p>
            </div>
            <div style="background:#fff; border-radius:1.25rem; padding:1.5rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                <h3 style="font-size:2rem; color:#8a5a3b;"><?= $cartCount; ?></h3>
                <p style="color:#5d5148;">Sepetteki adet</p>
            </div>
            <div style="background:#fff; border-radius:1.25rem; padding:1.5rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                <h3 style="font-size:1.3rem; color:#2f241d;"><?= htmlspecialchars($savedAddress['city'] ?? 'Adres yok'); ?></h3>
                <p style="color:#5d5148;">Kayıtlı teslimat şehri</p>
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1.15fr .85fr; gap:2rem; align-items:start;">
            <div style="display:grid; gap:1.5rem;">
                <div style="background:#fff8f1; border-radius:1.5rem; padding:2rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                    <p style="text-transform:uppercase; letter-spacing:.16rem; color:#8a5a3b; font-weight:700;">Kullanıcı özetiniz</p>
                    <h2 style="font-size:2rem; color:#2f241d; margin:.7rem 0;"><?= htmlspecialchars($user['name'] ?? 'Kullanıcı'); ?></h2>
                    <p style="color:#5d5148;"><?= htmlspecialchars($user['email'] ?? ''); ?></p>
                    <p style="color:#5d5148; margin-top:.75rem;">Kayıtlı adres:
                        <?= htmlspecialchars($savedAddress ? build_full_address($savedAddress) : 'Henüz kayıtlı adres yok.'); ?>
                    </p>
                </div>

                <div style="background:#fff; border-radius:1.5rem; padding:1.6rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                    <div style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap; margin-bottom:1rem;">
                        <h3 style="font-size:1.6rem; color:#2f241d;">Sipariş geçmişi</h3>
                        <a href="orders.php" class="btn">Tüm siparişler</a>
                    </div>
                    <?php if ($recentOrders): ?>
                        <div style="display:grid; gap:.9rem;">
                            <?php foreach ($recentOrders as $order): ?>
                                <div style="padding:1rem; border:1px solid #eee; border-radius:1rem; display:grid; gap:.4rem;">
                                    <strong style="color:#2f241d;"><?= htmlspecialchars($order['order_code']); ?></strong>
                                    <p style="color:#5d5148;">Tarih: <?= htmlspecialchars($order['order_date']); ?> | Ürün adedi: <?= (int) $order['total_items']; ?></p>
                                    <p style="color:#5d5148;">Toplam: <?= (int) $order['total_amount']; ?> TL | Durum: <?= htmlspecialchars($order['order_status']); ?> | Ödeme: <?= htmlspecialchars(format_payment_status((string) $order['payment_status'])); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p style="color:#5d5148;">Henüz siparişiniz yok.</p>
                    <?php endif; ?>
                </div>

                <div style="background:#fff; border-radius:1.5rem; padding:1.6rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                    <div style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap; margin-bottom:1rem;">
                        <h3 style="font-size:1.6rem; color:#2f241d;">Favorilerim</h3>
                        <a href="wishlist.php" class="btn">Tüm favoriler</a>
                    </div>
                    <?php if ($wishlistItems): ?>
                        <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:1rem;">
                            <?php foreach ($wishlistItems as $item): ?>
                                <a href="view_page.php?pid=<?= urlencode($item['product_id']); ?>" style="background:#fff8f1; border-radius:1rem; padding:1rem; display:grid; gap:.6rem; text-decoration:none;">
                                    <img src="img/<?= htmlspecialchars($item['image']); ?>" alt="<?= htmlspecialchars($item['name']); ?>" style="width:100%; height:150px; object-fit:cover; border-radius:.9rem;">
                                    <strong style="color:#2f241d;"><?= htmlspecialchars($item['name']); ?></strong>
                                    <span style="color:#8a5a3b; font-weight:700;"><?= (int) $item['price']; ?> TL</span>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p style="color:#5d5148;">Favori listeniz henüz boş.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div style="display:grid; gap:1.5rem;">
                <div style="background:#fff; border-radius:1.5rem; padding:2rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                    <h3 style="font-size:1.7rem; color:#2f241d; margin-bottom:1rem;">Profil bilgileri</h3>
                    <form method="post" style="display:grid; gap:.9rem;">
                        <input type="text" name="name" class="box" required value="<?= htmlspecialchars($user['name'] ?? ''); ?>" placeholder="Ad soyad">
                        <input type="email" name="email" class="box" required value="<?= htmlspecialchars($user['email'] ?? ''); ?>" placeholder="Email">
                        <input type="password" name="password" class="box" placeholder="Yeni şifre (isteğe bağlı)">
                        <button type="submit" name="update_profile" class="btn">Bilgileri Kaydet</button>
                    </form>
                </div>

                <div style="background:#fff; border-radius:1.5rem; padding:2rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                    <h3 style="font-size:1.7rem; color:#2f241d; margin-bottom:1rem;">Kayıtlı adres</h3>
                    <form method="post" style="display:grid; gap:.9rem;">
                        <input type="text" name="full_name" class="box" required placeholder="Teslim alacak kişi" value="<?= htmlspecialchars($savedAddress['full_name'] ?? ($user['name'] ?? '')); ?>">
                        <input type="text" name="phone" class="box" required placeholder="Telefon" value="<?= htmlspecialchars($savedAddress['phone'] ?? ''); ?>">
                        <input type="text" name="city" class="box" required placeholder="Şehir" value="<?= htmlspecialchars($savedAddress['city'] ?? ''); ?>">
                        <input type="text" name="district" class="box" required placeholder="İlce" value="<?= htmlspecialchars($savedAddress['district'] ?? ''); ?>">
                        <textarea name="address_line" class="box" required placeholder="Mahalle, sokak, bina no, daire no" style="min-height:120px; resize:vertical;"><?= htmlspecialchars($savedAddress['address_line'] ?? ''); ?></textarea>
                        <select name="address_type" class="box">
                            <option value="home" <?= ($savedAddress['address_type'] ?? '') === 'home' ? 'selected' : ''; ?>>Ev</option>
                            <option value="office" <?= ($savedAddress['address_type'] ?? '') === 'office' ? 'selected' : ''; ?>>Ofis</option>
                        </select>
                        <button type="submit" name="save_address" class="btn">Adresi Kaydet</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include './components/footer.php'; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="./script.js"></script>
<?php include './components/alert.php'; ?>

</body>
</html>
