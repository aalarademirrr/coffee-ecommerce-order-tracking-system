<?php
include './components/connect.php';
include './components/shop_helpers.php';

start_shop_session();
$user_id = get_logged_in_user_id();
handle_logout_request();
ensure_shop_extensions($conn);
ensure_reviews_table($conn);

$success_msg = [];
$warning_msg = [];
$error_msg = [];

$product_id = $_GET['pid'] ?? '';
$product = $product_id !== '' ? fetch_product_by_id($conn, $product_id) : null;

if (!$product) {
    header('location: view_products.php');
    exit();
}

if (isset($_POST['add_to_wishlist'])) {
    add_product_to_wishlist($conn, $user_id, $product_id, $success_msg, $warning_msg, $error_msg);
}

if (isset($_POST['add_to_cart'])) {
    $qty = normalize_qty($_POST['qty'] ?? 1);
    add_product_to_cart($conn, $user_id, $product_id, $qty, $success_msg, $warning_msg, $error_msg);
}

if (isset($_POST['submit_review'])) {
    redirect_if_guest($user_id);

    $rating = (int) ($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');

    if ($rating < 1 || $rating > 5 || $comment === '') {
        $warning_msg[] = 'Yorum için puan ve açıklama girin.';
    } elseif (!user_has_purchased_product($conn, $user_id, $product_id)) {
        $warning_msg[] = 'Yorum yapabilmek icin önce bu ürünü satın almalısınız.';
    } else {
        $checkReview = $conn->prepare("SELECT 1 FROM product_reviews WHERE product_id = ? AND user_id = ?");
        $checkReview->execute([$product_id, $user_id]);

        if ($checkReview->rowCount() > 0) {
            $updateReview = $conn->prepare("UPDATE product_reviews SET rating = ?, comment = ?, created_at = NOW() WHERE product_id = ? AND user_id = ?");
            $updateReview->execute([$rating, $comment, $product_id, $user_id]);
            $success_msg[] = 'Yorumunuz güncellendi.';
        } else {
            $insertReview = $conn->prepare("INSERT INTO product_reviews(review_id, product_id, user_id, rating, comment) VALUES(?,?,?,?,?)");
            $insertReview->execute([uniqid(), $product_id, $user_id, $rating, $comment]);
            $success_msg[] = 'Yorumunuz kaydedildi.';
        }
    }
}

$story = build_product_story($product);
$stockQty = product_available_qty($product);
$isAvailable = ($product['status'] ?? 'active') === 'active' && $stockQty > 0;

$reviewSummaryStmt = $conn->prepare("
    SELECT COUNT(*) AS total_reviews, ROUND(AVG(rating), 1) AS avg_rating
    FROM product_reviews
    WHERE product_id = ?
");
$reviewSummaryStmt->execute([$product_id]);
$reviewSummary = $reviewSummaryStmt->fetch(PDO::FETCH_ASSOC);

$reviewsStmt = $conn->prepare("
    SELECT pr.rating, pr.comment, pr.created_at, u.name
    FROM product_reviews pr
    LEFT JOIN users u ON pr.user_id = u.user_id
    WHERE pr.product_id = ?
    ORDER BY pr.created_at DESC
");
$reviewsStmt->execute([$product_id]);
$reviews = $reviewsStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
<?php include './style.css'; ?>
</style>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($product['name']); ?></title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<?php include './components/header.php'; ?>

<div class="main">
    <div class="banner">
        <h1><?= htmlspecialchars($product['name']); ?></h1>
    </div>

    <div class="title2">
        <a href="home.php">HOME</a><span> / ÜRÜN DETAYI</span>
    </div>

    <section style="padding:3rem 6%; display:grid; grid-template-columns:1fr 1fr; gap:2rem; align-items:start;">
        <div>
            <img src="img/<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>" style="width:100%; border-radius:1.6rem; box-shadow:0 20px 40px rgba(0,0,0,.12);">
        </div>
        <div style="display:grid; gap:1rem;">
            <p style="text-transform:uppercase; letter-spacing:.16rem; color:#8a5a3b; font-weight:700;">Kahve profili</p>
            <h2 style="font-size:2.5rem; color:#2f241d;"><?= htmlspecialchars($product['name']); ?></h2>
            <p style="font-size:1.2rem; color:#8a5a3b; font-weight:700;"><?= (int) $product['price']; ?> TL</p>
            <p style="color:<?= $isAvailable ? '#276749' : '#9b2c2c'; ?>; font-weight:700;"><?= $isAvailable ? 'Stokta ' . $stockQty . ' adet var' : 'Bu ürün şu an stokta yok'; ?></p>
            <p style="color:#5d5148; line-height:1.8;"><?= htmlspecialchars($product['product_details']); ?></p>
            <p style="color:#5d5148; line-height:1.8;"><strong>Demleme önerisi:</strong> <?= htmlspecialchars($story['brew']); ?></p>
            <p style="color:#5d5148; line-height:1.8;"><strong>Kime uygun:</strong> <?= htmlspecialchars($story['audience']); ?></p>

            <div style="display:flex; gap:.75rem; flex-wrap:wrap;">
                <?php foreach ($story['profile'] as $note): ?>
                    <span style="padding:.6rem 1rem; border-radius:999px; background:#fff8f1; color:#2f241d; border:1px solid #eadccf;"><?= htmlspecialchars($note); ?></span>
                <?php endforeach; ?>
            </div>

            <form method="post" style="display:flex; gap:.8rem; align-items:center; flex-wrap:wrap; margin-top:1rem;">
                <input type="number" name="qty" min="1" max="<?= $stockQty > 0 ? $stockQty : 1; ?>" value="1" class="box" style="width:90px;" <?= $isAvailable ? '' : 'disabled'; ?>>
                <button type="submit" name="add_to_cart" class="btn" <?= $isAvailable ? '' : 'disabled'; ?>>Sepete Ekle</button>
                <button type="submit" name="add_to_wishlist" class="btn" style="background:#3f2a20;">Favoriye Ekle</button>
            </form>

            <div style="background:#fff8f1; border-radius:1.2rem; padding:1.2rem; margin-top:1rem;">
                <h3 style="color:#2f241d;">Kullanıcı puanı</h3>
                <p style="font-size:1.8rem; color:#8a5a3b; font-weight:700;"><?= $reviewSummary['avg_rating'] ?: '0.0'; ?> / 5</p>
                <p style="color:#5d5148;"><?= (int) ($reviewSummary['total_reviews'] ?? 0); ?> yorum</p>
            </div>
        </div>
    </section>

    <section style="padding:0 6% 3rem; display:grid; grid-template-columns:1fr 1fr; gap:2rem; align-items:start;">
        <div style="background:#fff; border-radius:1.5rem; padding:1.8rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
            <h3 style="font-size:1.8rem; color:#2f241d; margin-bottom:1rem;">Yorum yap</h3>
            <form method="post" style="display:grid; gap:.9rem;">
                <select name="rating" class="box" required>
                    <option value="">Puan secin</option>
                    <option value="5">5 - Mükemmel</option>
                    <option value="4">4 - Çok iyi</option>
                    <option value="3">3 - Dengeli</option>
                    <option value="2">2 - Geliştirilebilir</option>
                    <option value="1">1 - Beklentimin altında</option>
                </select>
                <textarea name="comment" class="box" required placeholder="Bu kahve size ne hissettirdi?" style="min-height:160px; resize:vertical;"></textarea>
                <button type="submit" name="submit_review" class="btn">Yorumu Kaydet</button>
                <p style="color:#8f8278; font-size:.95rem;">Yorumlar sadece satın alan kullanıcılar tarafından gönderilebilir.</p>
            </form>
        </div>

        <div style="display:grid; gap:1rem;">
            <h3 style="font-size:1.8rem; color:#2f241d;">Kullanıcı yorumları</h3>
            <?php if ($reviews): ?>
                <?php foreach ($reviews as $review): ?>
                    <article style="background:#fff; border-radius:1.3rem; padding:1.3rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                        <div style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                            <strong style="color:#2f241d;"><?= htmlspecialchars($review['name'] ?: 'Misafir'); ?></strong>
                            <span style="color:#8a5a3b; font-weight:700;"><?= (int) $review['rating']; ?>/5</span>
                        </div>
                        <p style="color:#5d5148; line-height:1.7; margin-top:.7rem;"><?= htmlspecialchars($review['comment']); ?></p>
                        <small style="color:#8f8278;"><?= htmlspecialchars($review['created_at']); ?></small>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="background:#fff; border-radius:1.3rem; padding:1.5rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                    <p style="color:#5d5148;">Bu ürün için henüz yorum yok. İlk yorumu siz bırakın.</p>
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
