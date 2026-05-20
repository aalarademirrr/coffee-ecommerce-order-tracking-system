<?php
include './components/connect.php';
include './components/shop_helpers.php';

start_shop_session();
$user_id = get_logged_in_user_id();
handle_logout_request();
ensure_shop_extensions($conn);

$success_msg = [];
$warning_msg = [];
$error_msg = [];

if (isset($_POST['add_to_wishlist'])) {
    $product_id = $_POST['product_id'] ?? '';
    add_product_to_wishlist($conn, $user_id, $product_id, $success_msg, $warning_msg, $error_msg);
}

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'] ?? '';
    $qty = normalize_qty($_POST['qty'] ?? 1);
    add_product_to_cart($conn, $user_id, $product_id, $qty, $success_msg, $warning_msg, $error_msg);
}
?>

<style>
<?php include './style.css'; ?>
</style>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ürünler</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<?php include './components/header.php'; ?>

<div class="main">
    <div class="banner">
        <h1>Ürünler</h1>
    </div>

    <div class="title2">
        <a href="home.php">HOME</a><span> / ÜRÜNLER</span>
    </div>

    <section style="padding:2rem 6%; background:#f8f3ee; margin:2rem 6%; border-radius:1.5rem;">
        <p style="text-transform:uppercase; letter-spacing:.16rem; color:#8a5a3b; font-weight:700;">Keşfetme odaklı katalog</p>
        <h2 style="font-size:2rem; color:#2f241d; margin-top:.8rem;">Tat profili, demleme önerisi ve yorumlarla doğru kahveyi seçin.</h2>
    </section>

    <section class="products">
        <div class="box-container">
            <?php
            $select_products = $conn->prepare("SELECT product_id, name, price, image, product_details, stock_qty, is_featured FROM products WHERE status = ? ORDER BY is_featured DESC, name ASC");
            $select_products->execute(['active']);

            if ($select_products->rowCount() > 0) {
                while ($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)) {
                    $fetch_product = localize_product_record($fetch_product);
                    $stockQty = max(0, (int) ($fetch_product['stock_qty'] ?? 0));
                    $isAvailable = $stockQty > 0;
            ?>
            <form action="" method="post" class="box">
                <img src="img/<?= htmlspecialchars($fetch_product['image']); ?>" alt="<?= htmlspecialchars($fetch_product['name']); ?>" class="img">

                <?php if ((int) ($fetch_product['is_featured'] ?? 0) === 1): ?>
                    <div style="display:inline-block; margin:.6rem 0; padding:.35rem .8rem; border-radius:999px; background:#fff8f1; color:#8a5a3b; font-weight:700;">One Cikan</div>
                <?php endif; ?>

                <div class="button">
                    <a href="view_page.php?pid=<?= urlencode($fetch_product['product_id']); ?>" class="bx bx-show"></a>
                    <button type="submit" name="add_to_wishlist" aria-label="Favorilere ekle">
                        <i class="bx bx-heart"></i>
                    </button>
                </div>

                <h3 class="name"><?= htmlspecialchars($fetch_product['name']); ?></h3>
                <p style="padding:.5rem 0; color:#5d5148; line-height:1.6;"><?= htmlspecialchars($fetch_product['product_details']); ?></p>
                <p style="color:<?= $isAvailable ? '#276749' : '#9b2c2c'; ?>; font-weight:700;"><?= $isAvailable ? 'Stokta ' . $stockQty . ' adet' : 'Stokta yok'; ?></p>

                <input type="hidden" name="product_id" value="<?= htmlspecialchars($fetch_product['product_id']); ?>">

                <div class="flex">
                    <p class="price"><?= (int) $fetch_product['price']; ?> TL</p>
                    <input type="number" name="qty" min="1" value="1" max="<?= $stockQty > 0 ? $stockQty : 1; ?>" class="qty" <?= $isAvailable ? '' : 'disabled'; ?>>
                </div>

                <div class="button">
                    <button type="submit" name="add_to_cart" <?= $isAvailable ? '' : 'disabled'; ?>>
                        <i class="bx bx-cart"></i> sepete ekle
                    </button>
                </div>
            </form>
            <?php
                }
            } else {
                echo '<p class="empty">Henüz ürün eklenmemiş.</p>';
            }
            ?>
        </div>
    </section>

    <?php include './components/footer.php'; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="./script.js"></script>
<?php include './components/alert.php'; ?>

</body>
</html>
