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
$error_msg = [];

if (isset($_POST['delete_item'])) {
    $wishlist_id = $_POST['wishlist_id'] ?? '';

    $delete = $conn->prepare("DELETE FROM wishlist WHERE wishlist_id = ? AND user_id = ?");
    $delete->execute([$wishlist_id, $user_id]);

    $success_msg[] = 'Ürün favorilerden kaldırıldı.';
}

if (isset($_POST['move_to_cart'])) {
    $product_id = $_POST['product_id'] ?? '';
    $wishlist_id = $_POST['wishlist_id'] ?? '';

    if (add_product_to_cart($conn, $user_id, $product_id, 1, $success_msg, $warning_msg, $error_msg)) {
        $delete = $conn->prepare("DELETE FROM wishlist WHERE wishlist_id = ? AND user_id = ?");
        $delete->execute([$wishlist_id, $user_id]);
    }
}

$select_wishlist = $conn->prepare("
    SELECT w.wishlist_id, p.product_id, p.name, p.price, p.image, p.status, p.stock_qty
    FROM wishlist w
    JOIN products p ON w.product_id = p.product_id
    WHERE w.user_id = ?
    ORDER BY p.name ASC
");
$select_wishlist->execute([$user_id]);
$wishlistItems = $select_wishlist->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Favorilerim</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<?php include './components/header.php'; ?>

<div class="main">
    <div class="banner">
        <h1>Favorilerim</h1>
    </div>

    <div class="title2">
        <a href="home.php">HOME</a><span> / FAVORILER</span>
    </div>

    <section style="padding:3rem 6%;">
        <div style="display:grid; gap:1.2rem;">
            <?php if ($wishlistItems): ?>
                <?php foreach ($wishlistItems as $item): ?>
                    <?php $isAvailable = ($item['status'] ?? 'active') === 'active' && (int) ($item['stock_qty'] ?? 0) > 0; ?>
                    <article style="display:grid; grid-template-columns:140px 1fr; gap:1rem; background:#fff; border-radius:1.5rem; padding:1.2rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                        <img src="img/<?= htmlspecialchars($item['image']); ?>" alt="<?= htmlspecialchars($item['name']); ?>" style="width:140px; height:140px; object-fit:cover; border-radius:1rem;">
                        <div style="display:grid; gap:.7rem;">
                            <div style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                                <h3 style="font-size:1.5rem; color:#2f241d;"><?= htmlspecialchars($item['name']); ?></h3>
                                <span style="padding:.45rem .85rem; border-radius:999px; background:<?= $isAvailable ? '#ecf7ee' : '#fff1f1'; ?>; color:<?= $isAvailable ? '#276749' : '#9b2c2c'; ?>; font-weight:700;">
                                    <?= $isAvailable ? 'Uygun' : 'Stokta yok'; ?>
                                </span>
                            </div>
                            <p style="font-weight:700; color:#8a5a3b;"><?= (int) $item['price']; ?> TL</p>
                            <div style="display:flex; gap:.8rem; flex-wrap:wrap;">
                                <a href="view_page.php?pid=<?= urlencode($item['product_id']); ?>" class="btn">Detaya Git</a>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="wishlist_id" value="<?= htmlspecialchars($item['wishlist_id']); ?>">
                                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($item['product_id']); ?>">
                                    <button type="submit" name="move_to_cart" class="btn" <?= $isAvailable ? '' : 'disabled'; ?>>Sepete Taşıma</button>
                                </form>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="wishlist_id" value="<?= htmlspecialchars($item['wishlist_id']); ?>">
                                    <button type="submit" name="delete_item" class="btn" style="background:#3f2a20;" onclick="return confirm('Ürün favorilerden kaldırılsın mı?');">Sil</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="background:#fff; border-radius:1.5rem; padding:2rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                    <h3 style="color:#2f241d;">Favori listeniz boş.</h3>
                    <p style="color:#5d5148; margin:.8rem 0 1rem;">Beğendiğiniz kahveleri daha sonra ulaşmak için favorilere ekleyebilirsiniz.</p>
                    <a href="view_products.php" class="btn">Ürünlere Dön</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include './components/footer.php'; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="./script.js"></script>
<?php include './components/alert.php'; ?>

</body>
</html>
