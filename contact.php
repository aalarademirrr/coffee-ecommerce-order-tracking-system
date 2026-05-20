<?php
include './components/connect.php';
include './components/shop_helpers.php';

start_shop_session();
$user_id = get_logged_in_user_id();
handle_logout_request();

$success_msg = [];
$warning_msg = [];

if (isset($_POST['send_message'])) {
    $name = trim($_POST['name'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $number = trim($_POST['number'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $number === '' || $message === '') {
        $warning_msg[] = 'Lütfen tüm alanları doldurun.';
    } else {
        $insert_message = $conn->prepare("INSERT INTO message(message_id, user_id, name, email, number, message) VALUES(?,?,?,?,?,?)");
        $insert_message->execute([
            uniqid(),
            $user_id !== '' ? $user_id : 'guest',
            $name,
            $email,
            $number,
            $message
        ]);

        $success_msg[] = 'Mesajınız başarıyla gönderildi.';
    }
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
    <title>Iletisim</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<?php include './components/header.php'; ?>

<div class="main">
    <div class="banner">
        <h1>Iletisim</h1>
    </div>

    <div class="title2">
        <a href="home.php">HOME</a><span> / İLETİŞİM</span>
    </div>

    <section style="padding:3rem 6%; display:grid; grid-template-columns:1.05fr .95fr; gap:2rem; align-items:start;">
        <div style="display:grid; gap:1.5rem;">
            <div style="background:#fff8f1; border-radius:1.5rem; padding:2rem; box-shadow:0 12px 25px rgba(0,0,0,.08);">
                <p style="text-transform:uppercase; letter-spacing:.18rem; color:#8a5a3b; font-weight:700;">Bize ulaşın</p>
                <h2 style="font-size:2.2rem; color:#2f241d; margin:1rem 0;">Sipariş, tedarik ve toplu alım süreçlerinde size hızlı ve net bilgi veriyoruz.</h2>
                <p style="line-height:1.8; color:#5d5148;">Formun yanı sıra konum, teslimat ve çalışma saatlerini de paylaşarak güvenli bir alışveriş deneyimi sunuyoruz.</p>

                <div style="display:grid; gap:1rem; margin-top:1.4rem; color:#5d5148;">
                    <div><strong style="color:#2f241d;">Adres:</strong> Kadıköy, İstanbul kahve stüdyosu</div>
                    <div><strong style="color:#2f241d;">Telefon:</strong> +90 555 456 90 00</div>
                    <div><strong style="color:#2f241d;">Email:</strong> kofi@gmail.com</div>
                    <div><strong style="color:#2f241d;">Çalışma saatleri:</strong> Hafta içi 09:00 - 18:00, Cumartesi 10:00 - 16:00</div>
                </div>
            </div>

            <div style="background:#fff; border-radius:1.5rem; overflow:hidden; box-shadow:0 12px 25px rgba(0,0,0,.08);">
                <iframe
                    src="https://www.google.com/maps?q=Kadikoy%20Istanbul&output=embed"
                    width="100%"
                    height="320"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"></iframe>
            </div>

            <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:1rem;">
                <div style="background:#fff; border-radius:1.4rem; padding:1.5rem; box-shadow:0 12px 25px rgba(0,0,0,.08);">
                    <h3 style="font-size:1.4rem; color:#2f241d; margin-bottom:.8rem;">Teslimat bilgisi</h3>
                    <p style="color:#5d5148; line-height:1.7;">İstanbul içi siparişlerde aynı gün hazırlama hedeflenir. Diğer şehirlerde kargo süresi genelde 1-3 iş günüdür.</p>
                </div>
                <div style="background:#fff; border-radius:1.4rem; padding:1.5rem; box-shadow:0 12px 25px rgba(0,0,0,.08);">
                    <h3 style="font-size:1.4rem; color:#2f241d; margin-bottom:.8rem;">Kargo politikasi</h3>
                    <p style="color:#5d5148; line-height:1.7;">750 TL ve üzeri siparişlerde kargo ücretsizdir. Özenli paketleme ile çekirdek ve öğütülmüş kahveler taze şekilde gönderilir.</p>
                </div>
            </div>

            <div style="background:#fff; border-radius:1.5rem; padding:2rem; box-shadow:0 12px 25px rgba(0,0,0,.08);">
                <h3 style="font-size:1.8rem; color:#2f241d; margin-bottom:1rem;">Sik Sorulan Sorular</h3>
                <div style="display:grid; gap:1rem; color:#5d5148; line-height:1.7;">
                    <div>
                        <strong style="color:#2f241d;">Kargo ne kadar sürer?</strong>
                        <p>Stokta olan siparişler genelde 24 saat içinde hazırlanır ve 1-3 iş gününde teslim edilir.</p>
                    </div>
                    <div>
                        <strong style="color:#2f241d;">Hangi kahve bana uygun?</strong>
                        <p>ürün detaylarındaki tat profili, kavrum yapısı ve demleme önerileri seçim yapmanızı kolaylaştırır.</p>
                    </div>
                    <div>
                        <strong style="color:#2f241d;">Toplu alım yapabilir miyim?</strong>
                        <p>Evet. Kafe, ofis ve etkinlik alımları için form üzerinden özel teklif isteyebilirsiniz.</p>
                    </div>
                    <div>
                        <strong style="color:#2f241d;">İade var mı?</strong>
                        <p>Hasarlı veya yanlış gelen ürünlerde teslimattan sonra bizimle hızlıca iletişime geçerek destek alabilirsiniz.</p>
                    </div>
                </div>
            </div>
        </div>

        <form method="post" style="background:#fff; border-radius:1.5rem; padding:2rem; box-shadow:0 12px 25px rgba(0,0,0,.08); display:grid; gap:1rem;">
            <h3 style="font-size:1.8rem; color:#2f241d;">Mesaj Gonder</h3>
            <input type="text" name="name" placeholder="Ad soyad" required class="box" value="<?= htmlspecialchars($_SESSION['user_name'] ?? ''); ?>">
            <input type="email" name="email" placeholder="Email adresiniz" required class="box" value="<?= htmlspecialchars($_SESSION['user_email'] ?? ''); ?>">
            <input type="text" name="number" placeholder="Telefon numarası" required class="box">
            <textarea name="message" placeholder="Mesajinizi yazın" required class="box" style="min-height:180px; resize:vertical;"></textarea>
            <button type="submit" name="send_message" class="btn">Mesaji Gönder</button>
        </form>
    </section>

    <?php include './components/footer.php'; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="./script.js"></script>
<?php include './components/alert.php'; ?>

</body>
</html>
