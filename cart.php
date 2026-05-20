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

$savedAddress = get_user_saved_address($conn, $user_id);

if (isset($_POST['update_qty'])) {
    $cart_id = $_POST['cart_id'] ?? '';
    $qty = normalize_qty($_POST['qty'] ?? 1);

    $cartCheck = $conn->prepare("
        SELECT c.product_id, p.name, p.stock_qty, p.status
        FROM cart c
        INNER JOIN products p ON c.product_id = p.product_id
        WHERE c.cart_id = ? AND c.user_id = ?
        LIMIT 1
    ");
    $cartCheck->execute([$cart_id, $user_id]);
    $cartRow = $cartCheck->fetch(PDO::FETCH_ASSOC);

    if (!$cartRow) {
        $warning_msg[] = 'Sepet ürünü bulunamadı.';
    } elseif (($cartRow['status'] ?? 'active') !== 'active') {
        $warning_msg[] = 'Bu ürün geçici olarak siparişe kapalı.';
    } else {
        $stockQty = max(0, (int) ($cartRow['stock_qty'] ?? 0));
        if ($stockQty < 1) {
            $warning_msg[] = 'Bu ürün stokta kalmadı.';
        } else {
            $finalQty = min($qty, $stockQty);
            $update = $conn->prepare("UPDATE cart SET qty = ? WHERE cart_id = ? AND user_id = ?");
            $update->execute([$finalQty, $cart_id, $user_id]);

            if ($finalQty < $qty) {
                $warning_msg[] = 'Stok nedeniyle adet ' . $finalQty . ' olarak güncellendi.';
            } else {
                $success_msg[] = 'Ürün adeti güncellendi.';
            }
        }
    }
}

if (isset($_POST['remove_item'])) {
    $cart_id = $_POST['cart_id'] ?? '';
    $delete = $conn->prepare("DELETE FROM cart WHERE cart_id = ? AND user_id = ?");
    $delete->execute([$cart_id, $user_id]);
    $success_msg[] = 'Ürün sepetten kaldırıldı.';
}

if (isset($_POST['place_order'])) {
    $name = trim($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $number = trim($_POST['number'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $addressLine = trim($_POST['address_line'] ?? '');
    $addressType = trim($_POST['address_type'] ?? 'home');
    $method = trim($_POST['method'] ?? 'Kapıda ödeme');
    $saveAddress = isset($_POST['save_address']);

    if ($name === '' || $email === '' || $number === '' || $city === '' || $district === '' || $addressLine === '') {
        $warning_msg[] = 'Sipariş için teslimat bilgilerini eksiksiz girin.';
    } else {
        $cartStmt = $conn->prepare("
            SELECT c.cart_id, c.product_id, c.price, c.qty, p.name, p.stock_qty, p.status
            FROM cart c
            INNER JOIN products p ON c.product_id = p.product_id
            WHERE c.user_id = ?
        ");
        $cartStmt->execute([$user_id]);
        $cartRows = $cartStmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$cartRows) {
            $warning_msg[] = 'Sipariş vermek için önce sepete ürün ekleyin.';
        } else {
            $addressPayload = [
                'full_name' => $name,
                'phone' => $number,
                'city' => $city,
                'district' => $district,
                'address_line' => $addressLine,
                'address_type' => $addressType,
            ];

            $validatedRows = [];
            $hasStockIssue = false;

            foreach ($cartRows as $row) {
                if (($row['status'] ?? 'active') !== 'active') {
                    $warning_msg[] = $row['name'] . ' şu an siparişe kapalı.';
                    $hasStockIssue = true;
                    continue;
                }

                $stockQty = max(0, (int) ($row['stock_qty'] ?? 0));
                if ($stockQty < 1) {
                    $warning_msg[] = $row['name'] . ' stokta kalmadı.';
                    $hasStockIssue = true;
                    continue;
                }

                if ((int) $row['qty'] > $stockQty) {
                    $updateQty = $conn->prepare("UPDATE cart SET qty = ? WHERE cart_id = ? AND user_id = ?");
                    $updateQty->execute([$stockQty, $row['cart_id'], $user_id]);
                    $warning_msg[] = $row['name'] . ' adeti stokla uyumlu olacak şekilde güncellendi.';
                    $hasStockIssue = true;
                    continue;
                }

                $validatedRows[] = $row;
            }

            if ($hasStockIssue) {
                $savedAddress = $addressPayload;
            } elseif (!$validatedRows) {
                $warning_msg[] = 'Siparişe uygun ürün bulunamadı.';
            } else {
                $address = build_full_address($addressPayload);
                $paymentStatus = strpos($method, 'Kart') !== false ? 'odeme_alindi' : 'kapida_odeme_bekleniyor';
                $orderGroup = 'ORD-' . strtoupper(substr(uniqid(), -8));

                $insertOrder = $conn->prepare("
                    INSERT INTO orders(order_id, order_group, user_id, name, number, email, address, address_type, method, product_id, price, qty, date, status, payment_status)
                    VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
                ");

                $reduceStock = $conn->prepare("UPDATE products SET stock_qty = stock_qty - ? WHERE product_id = ?");

                foreach ($validatedRows as $row) {
                    $insertOrder->execute([
                        uniqid(),
                        $orderGroup,
                        $user_id,
                        $name,
                        $number,
                        $email,
                        $address,
                        $addressType,
                        $method,
                        $row['product_id'],
                        $row['price'],
                        $row['qty'],
                        date('Y-m-d'),
                        'Hazırlanıyor',
                        $paymentStatus,
                    ]);

                    $reduceStock->execute([(int) $row['qty'], $row['product_id']]);
                }

                $clearCart = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
                $clearCart->execute([$user_id]);

                if ($saveAddress) {
                    save_user_address($conn, $user_id, $addressPayload);
                    $savedAddress = get_user_saved_address($conn, $user_id);
                }

                $success_msg[] = 'Siparişiniz oluşturuldu. Takip kodu: ' . $orderGroup;
            }
        }
    }
}

$cartQuery = $conn->prepare("
    SELECT c.cart_id, c.qty, c.price, p.product_id, p.name, p.image, p.product_details, p.stock_qty, p.status
    FROM cart c
    INNER JOIN products p ON c.product_id = p.product_id
    WHERE c.user_id = ?
    ORDER BY p.name ASC
");
$cartQuery->execute([$user_id]);
$cartItems = $cartQuery->fetchAll(PDO::FETCH_ASSOC);
$cartItems = array_map('localize_product_record', $cartItems);

$cartSubtotal = 0;
foreach ($cartItems as $item) {
    $cartSubtotal += ((int) $item['price'] * (int) $item['qty']);
}
$shippingFee = $cartSubtotal >= 750 || $cartSubtotal === 0 ? 0 : 49;
$grandTotal = $cartSubtotal + $shippingFee;
?>

<style>
<?php include './style.css'; ?>
</style>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sepet ve Ödeme</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<?php include './components/header.php'; ?>

<div class="main">
    <div class="banner">
        <h1>Sepetim</h1>
    </div>

    <div class="title2">
        <a href="home.php">HOME</a><span> / SEPET</span>
    </div>

    <section style="padding: 3rem 6%; display:grid; grid-template-columns: 1.7fr 1fr; gap:2rem; align-items:start;">
        <div style="display:grid; gap:1.2rem;">
            <?php if ($cartItems): ?>
                <?php foreach ($cartItems as $item): ?>
                    <?php
                    $itemTotal = (int) $item['price'] * (int) $item['qty'];
                    $stockQty = max(0, (int) ($item['stock_qty'] ?? 0));
                    $isAvailable = ($item['status'] ?? 'active') === 'active' && $stockQty > 0;
                    ?>
                    <article style="display:grid; grid-template-columns:140px 1fr; gap:1rem; background:#fff; border-radius:1.5rem; padding:1.2rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                        <img src="img/<?= htmlspecialchars($item['image']); ?>" alt="<?= htmlspecialchars($item['name']); ?>" style="width:140px; height:140px; object-fit:cover; border-radius:1rem;">
                        <div style="display:grid; gap:.7rem;">
                            <div>
                                <div style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap; align-items:center;">
                                    <h3 style="font-size:1.5rem; color:#2f241d;"><?= htmlspecialchars($item['name']); ?></h3>
                                    <span style="padding:.45rem .85rem; border-radius:999px; background:<?= $isAvailable ? '#ecf7ee' : '#fff1f1'; ?>; color:<?= $isAvailable ? '#276749' : '#9b2c2c'; ?>; font-weight:700;">
                                        <?= $isAvailable ? 'Stok: ' . $stockQty : 'Siparişe kapalı'; ?>
                                    </span>
                                </div>
                                <p style="color:#5d5148; line-height:1.7;"><?= htmlspecialchars($item['product_details']); ?></p>
                            </div>
                            <p style="font-weight:700; color:#8a5a3b;"><?= (int) $item['price']; ?> TL x <?= (int) $item['qty']; ?> = <?= $itemTotal; ?> TL</p>
                            <div style="display:flex; gap:.8rem; flex-wrap:wrap;">
                                <form method="post" style="display:flex; gap:.7rem; align-items:center; flex-wrap:wrap;">
                                    <input type="hidden" name="cart_id" value="<?= htmlspecialchars($item['cart_id']); ?>">
                                    <input type="number" name="qty" min="1" max="<?= $stockQty > 0 ? $stockQty : 1; ?>" value="<?= (int) $item['qty']; ?>" class="box" style="width:90px;" <?= $isAvailable ? '' : 'disabled'; ?>>
                                    <button type="submit" name="update_qty" class="btn" <?= $isAvailable ? '' : 'disabled'; ?>>Güncelle</button>
                                </form>
                                <form method="post">
                                    <input type="hidden" name="cart_id" value="<?= htmlspecialchars($item['cart_id']); ?>">
                                    <button type="submit" name="remove_item" class="btn" style="background:#3f2a20;">Kaldır</button>
                                </form>
                                <a href="view_page.php?pid=<?= urlencode($item['product_id']); ?>" class="btn">Detaya Git</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="background:#fff; border-radius:1.5rem; padding:2rem; box-shadow:0 12px 24px rgba(0,0,0,.08);">
                    <h3 style="color:#2f241d;">Sepetiniz boş.</h3>
                    <p style="color:#5d5148; margin:.8rem 0 1rem;">Kahve koleksiyonumuzu keşfederek size uygun ürünü seçin.</p>
                    <a href="view_products.php" class="btn">Ürünleri Keşfet</a>
                </div>
            <?php endif; ?>
        </div>

        <aside style="background:#fff8f1; border-radius:1.5rem; padding:1.7rem; box-shadow:0 12px 24px rgba(0,0,0,.08); display:grid; gap:1rem;">
            <div>
                <p style="text-transform:uppercase; letter-spacing:.16rem; color:#8a5a3b; font-weight:700;">Ödeme</p>
                <h2 style="font-size:2rem; color:#2f241d; margin-top:.5rem;"><?= $grandTotal; ?> TL</h2>
            </div>

            <div style="display:grid; gap:.45rem; color:#5d5148;">
                <div style="display:flex; justify-content:space-between; gap:1rem;">
                    <span>Ara toplam</span>
                    <strong><?= $cartSubtotal; ?> TL</strong>
                </div>
                <div style="display:flex; justify-content:space-between; gap:1rem;">
                    <span>Kargo</span>
                    <strong><?= $shippingFee === 0 ? 'Ücretsiz' : $shippingFee . ' TL'; ?></strong>
                </div>
                <div style="display:flex; justify-content:space-between; gap:1rem; padding-top:.5rem; border-top:1px solid #eadccf;">
                    <span>Genel Toplam</span>
                    <strong><?= $grandTotal; ?> TL</strong>
                </div>
            </div>

            <p style="color:#5d5148; line-height:1.7;">Siparişiniz oluştuktan sonra durumunu Siparişler sayfasından takip edebilirsiniz.</p>

            <form method="post" style="display:grid; gap:.8rem;">
                <input type="text" name="name" class="box" placeholder="Ad soyad" required value="<?= htmlspecialchars($savedAddress['full_name'] ?? ($_SESSION['user_name'] ?? '')); ?>">
                <input type="email" name="email" class="box" placeholder="Email" required value="<?= htmlspecialchars($_SESSION['user_email'] ?? ''); ?>">
                <input type="text" name="number" class="box" placeholder="Telefon" required value="<?= htmlspecialchars($savedAddress['phone'] ?? ''); ?>">
                <input type="text" name="city" class="box" placeholder="Şehir" required value="<?= htmlspecialchars($savedAddress['city'] ?? ''); ?>">
                <input type="text" name="district" class="box" placeholder="İlce" required value="<?= htmlspecialchars($savedAddress['district'] ?? ''); ?>">
                <textarea name="address_line" class="box" placeholder="Mahalle, sokak, bina no, daire no" required style="min-height:120px; resize:vertical;"><?= htmlspecialchars($savedAddress['address_line'] ?? ''); ?></textarea>
                <select name="address_type" class="box">
                    <option value="home" <?= ($savedAddress['address_type'] ?? '') === 'home' ? 'selected' : ''; ?>>Ev Adresi</option>
                    <option value="office" <?= ($savedAddress['address_type'] ?? '') === 'office' ? 'selected' : ''; ?>>Ofis Adresi</option>
                </select>
                <select name="method" class="box">
                    <option value="Kapıda ödeme">Kapıda ödeme</option>
                    <option value="Kart ile ödeme">Kart ile ödeme</option>
                </select>
                <label style="display:flex; gap:.6rem; align-items:center; color:#5d5148;">
                    <input type="checkbox" name="save_address" checked>
                    Bu adresi hesabıma kaydet
                </label>
                <button type="submit" name="place_order" class="btn" <?= $cartItems ? '' : 'disabled'; ?>>Siparişi Tamamla</button>
            </form>
        </aside>
    </section>

    <?php include './components/footer.php'; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="./script.js"></script>
<?php include './components/alert.php'; ?>

</body>
</html>
