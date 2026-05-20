<?php
include './components/connect.php';
session_start();

$user_id = $_SESSION['user_id'] ?? '';

if(isset($_POST['logout'])){
    session_destroy();
    header('location: login.php');
    exit();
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
    <title>Hakkında</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<?php include './components/header.php'; ?>

<div class="main">
    <div class="banner">
        <h1>Hakkında</h1>
    </div>

    <div class="title2">
        <a href="home.php">HOME</a><span> / HAKKINDA</span>
    </div>

    <section style="padding: 3rem 6%; display:grid; grid-template-columns:1.2fr .8fr; gap:2rem; align-items:center;">
        <div>
            <p style="text-transform:uppercase; letter-spacing:.18rem; color:#8a5a3b; font-weight:700;">Kahve dukkani degil, kahve deneyimi</p>
            <h2 style="font-size:2.6rem; color:#2f241d; margin:1rem 0;">Diğer sitelerden farkımız: Ürünü değil, doğru kahve seçimini ön plana cıkarıyoruz.</h2>
            <p style="font-size:1rem; line-height:1.8; color:#5d5148;">
                Bu proje sadece ürün sergileyen klasik bir kahve sitesi olmak yerine, ziyaretçinin damak zevkine uygun çekirdeği
                bulmasına yardım eden bir yapıyla kurgulandı. Güçlü içim sevenler, yumuşak ve dengeli tat arayanlar ya da
                aromatik notalari keşfetmek isteyenler burada daha bilinçli seçim yapabilsin istiyoruz.
            </p>
            <p style="font-size:1rem; line-height:1.8; color:#5d5148;">
                Hedefimiz, her ürünün arkasında bir hikaye, bir tat karakteri ve bir demleme önerisi sunarak kullanıcıya daha özel
                bir deneyim yaşatmak. Yani bizde kahve sadece satın alınan bir ürün değil, keşfedilen bir karakter.
            </p>
        </div>
        <div>
            <img src="./img/banner.jpg" alt="Kahve hikayesi" style="width:100%; border-radius:1.5rem; box-shadow:0 20px 45px rgba(0,0,0,.15);">
        </div>
    </section>

    <section style="padding: 1rem 6% 3rem;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1.5rem;">
            <article style="background:#fff8f1; border-radius:1.25rem; padding:1.5rem; box-shadow:0 12px 25px rgba(0,0,0,.07);">
                <i class='bx bxs-coffee-bean' style="font-size:2rem; color:#8a5a3b;"></i>
                <h3 style="margin:1rem 0 .75rem; color:#2f241d;">Tat profili odaklı seçim</h3>
                <p style="color:#5d5148; line-height:1.7;">Kullanıcılar sadece fiyat veya resme göre değil, kahvenin karakterine göre de karar verebilir.</p>
            </article>
            <article style="background:#fff8f1; border-radius:1.25rem; padding:1.5rem; box-shadow:0 12px 25px rgba(0,0,0,.07);">
                <i class='bx bxs-hot' style="font-size:2rem; color:#8a5a3b;"></i>
                <h3 style="margin:1rem 0 .75rem; color:#2f241d;">Demleme önerileri</h3>
                <p style="color:#5d5148; line-height:1.7;">Her ürün için hangi demleme yönteminin daha iyi sonuç vereceğini öne çıkarmayı hedefliyoruz.</p>
            </article>
            <article style="background:#fff8f1; border-radius:1.25rem; padding:1.5rem; box-shadow:0 12px 25px rgba(0,0,0,.07);">
                <i class='bx bxs-star' style="font-size:2rem; color:#8a5a3b;"></i>
                <h3 style="margin:1rem 0 .75rem; color:#2f241d;">Marka hikayesi</h3>
                <p style="color:#5d5148; line-height:1.7;">Her fincanin arkasında bir tarz, bir his ve bir anlatım kurarak sitede fark oluşturuyoruz.</p>
            </article>
        </div>
    </section>

    <section style="padding: 0 6% 3rem;">
        <div style="background:linear-gradient(135deg, #2f241d, #8a5a3b); color:#fff; border-radius:1.5rem; padding:2rem;">
            <h2 style="font-size:2rem; margin-bottom:1rem;">Marka vizyonumuz</h2>
            <p style="line-height:1.8; max-width:900px;">
                Biz bu sitede "hangi kahve daha ucuz?" sorusundan önce, "hangi kahve bana daha uygun?" sorusunu öne çıkarmak istiyoruz.
                Bu yaklaşım sayesinde proje hem daha profesyonel görünür hem de diğer kahve sitelerinden ayrılan net bir kimlik kazanır.
            </p>
        </div>
    </section>

    <?php include './components/footer.php'; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="./script.js"></script>
<?php include './components/alert.php'; ?>

</body>
</html>
