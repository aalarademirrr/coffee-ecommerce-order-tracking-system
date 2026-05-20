<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id = $user_id ?? '';
$user_name = $_SESSION['user_name'] ?? 'Misafir';
$user_email = $_SESSION['user_email'] ?? 'Giriş yapılmadı';
$total_cart_items = 0;
$total_wishlist_items = 0;

if ($user_id !== '') {
    $count_items = $conn->prepare("SELECT COALESCE(SUM(qty), 0) FROM cart WHERE user_id = ?");
    $count_items->execute([$user_id]);
    $total_cart_items = (int) $count_items->fetchColumn();

    $count_wishlist = $conn->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
    $count_wishlist->execute([$user_id]);
    $total_wishlist_items = (int) $count_wishlist->fetchColumn();
}
?>

<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

<header class="header">
    <div class="flex">
        <a href="home.php" class="logo">
            <img src="img/header_logo.avif" alt="Logo">
        </a>
        <nav class="navbar">
            <a href="home.php">Ana Menü</a>
            <a href="view_products.php">Ürünler</a>
            <a href="custom_coffee.php">Kendi Kahveni Oluştur</a>
            <a href="orders.php">Siparişler</a>
            <a href="profile.php">Panelim</a>
            <a href="about.php">Hakkında</a>
            <a href="contact.php">İletişim</a>
        </nav>

        <div class="icons">
            <i class="bx bxs-user" id="user-btn"></i>
            <a href="wishlist.php">
                <i class="bx bx-heart"></i>
                <span><?= $total_wishlist_items; ?></span>
            </a>
            <a href="cart.php" class="cart-btn">
                <i class="bx bx-cart"></i>
                <span><?= $total_cart_items; ?></span>
            </a>
            <i class="bx bx-list-plus" id="menu-btn"></i>
        </div>

        <div class="user-box">
            <p>Kullanıcı: <span><?= htmlspecialchars($user_name); ?></span></p>
            <p>E-posta: <span><?= htmlspecialchars($user_email); ?></span></p>
            <?php if ($user_id !== ''): ?>
                <a href="profile.php" class="mini-link">Profilimi Aç</a>
                <form method="post">
                    <button type="submit" name="logout" class="logout-btn" onclick="return confirm('Çıkış yapılsın mı?');">Çıkış Yap</button>
                </form>
            <?php else: ?>
                <div class="auth-links">
                    <a href="login.php" class="mini-link">Giriş Yap</a>
                    <a href="admin_login.php" class="mini-link">Admin Girişi</a>
                    <a href="register.php" class="mini-link">Kaydol</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>

<style>
.header {
    position: sticky;
    top: 0;
    left: 0;
    right: 0;
    background-color: #fff;
    box-shadow: 0 .5rem 1rem rgba(0,0,0,0.1);
    padding: 0.5rem 7%;
    z-index: 1000;
}

.header .flex {
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    gap: 1rem;
}

.header .flex .logo img {
    width: 180px;
    height: 60px;
    object-fit: contain;
}

.navbar {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
}

.navbar a {
    margin: 0 0.8rem;
    font-size: 1rem;
    color: #333;
    text-decoration: none;
    font-weight: 500;
    transition: .2s linear;
}

.navbar a:hover {
    color: #be9c79;
}

.icons {
    display: flex;
    align-items: center;
}

.icons i,
.icons a {
    margin-left: 1.2rem;
    font-size: 1.5rem;
    color: #333;
    text-decoration: none;
    cursor: pointer;
}

.icons i:hover,
.icons a:hover {
    color: #be9c79;
}

.icons span {
    font-size: .9rem;
    background-color: #be9c79;
    color: #fff;
    padding: 2px 6px;
    border-radius: 50%;
    vertical-align: top;
    margin-left: -5px;
}

.user-box {
    position: absolute;
    top: 120%;
    right: 0;
    background-color: #fff;
    box-shadow: 0 .5rem 1rem rgba(0,0,0,0.1);
    padding: 1.5rem;
    text-align: center;
    width: 21rem;
    display: none;
    border-radius: 1rem;
}

.user-box.active {
    display: block;
}

.user-box p {
    font-size: 1rem;
    color: #666;
    margin-bottom: .8rem;
}

.logout-btn,
.mini-link {
    display: inline-block;
    background-color: #be9c79;
    color: #fff;
    padding: 8px 15px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
    text-decoration: none;
    margin-top: .5rem;
}

.auth-links {
    display: flex;
    gap: .7rem;
    justify-content: center;
    flex-wrap: wrap;
}

#menu-btn {
    display: none;
}

@media (max-width: 991px) {
    #menu-btn {
        display: inline-block;
    }

    .navbar {
        display: none;
    }

    .header .flex {
        flex-wrap: wrap;
    }
}
</style>

<script>
let userBtn = document.querySelector('#user-btn');
let userBox = document.querySelector('.user-box');

if (userBtn && userBox) {
    userBtn.onclick = () => {
        userBox.classList.toggle('active');
    };

    window.onscroll = () => {
        userBox.classList.remove('active');
    };
}
</script>
