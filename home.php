<?php
include './components/connect.php';
include './components/shop_helpers.php';

start_shop_session();
$user_id = get_logged_in_user_id();
redirect_if_guest($user_id);
handle_logout_request();

$images = [];
$stmt = $conn->query("SELECT img_key, image_path FROM site_images");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $images[$row['img_key']] = $row['image_path'];
}

function home_image(array $images, string $key, string $fallback): string
{
    $value = trim((string) ($images[$key] ?? ''));
    if ($value !== '') {
        return 'kahveci/uploads/' . $value;
    }

    return 'img/' . $fallback;
}
?>

<style>
<?php include './style.css'; ?>

.home-hero {
    position: relative;
    min-height: 86vh;
    overflow: hidden;
}

.home-slider {
    display: flex;
    transition: transform .7s ease;
}

.home-slide {
    min-width: 100%;
    min-height: 86vh;
    position: relative;
}

.home-slide img {
    width: 100%;
    height: 86vh;
    object-fit: cover;
    filter: brightness(.5);
}

.home-copy {
    position: absolute;
    inset: 0;
    display: grid;
    place-content: center;
    text-align: center;
    color: #fff;
    padding: 2rem;
}

.home-copy h1 {
    font-size: 4.2rem;
    margin-bottom: 1rem;
}

.home-copy p {
    max-width: 760px;
    line-height: 1.8;
    font-size: 1.2rem;
    margin: 0 auto 1.2rem;
}

.home-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 54px;
    height: 54px;
    border-radius: 50%;
    background: rgba(255,255,255,.92);
    display: grid;
    place-items: center;
    cursor: pointer;
    z-index: 3;
    font-size: 2rem;
    color: #2f241d;
}

.home-arrow.left { left: 20px; }
.home-arrow.right { right: 20px; }

.home-dots {
    position: absolute;
    left: 50%;
    bottom: 24px;
    transform: translateX(-50%);
    display: flex;
    gap: .6rem;
    z-index: 3;
}

.home-dots span {
    width: 12px;
    height: 12px;
    background: rgba(255,255,255,.5);
    border-radius: 50%;
    cursor: pointer;
}

.home-dots span.active {
    width: 28px;
    border-radius: 999px;
    background: #fff;
}

.feature-grid,
.promo-grid,
.brand-grid {
    display: grid;
    gap: 1.5rem;
}

.feature-grid {
    grid-template-columns: 1fr 1fr;
    align-items: center;
    padding: 3rem 6%;
}

.feature-grid img,
.promo-card img,
.brand-card img {
    width: 100%;
    border-radius: 1.4rem;
    object-fit: cover;
}

.promo-grid {
    grid-template-columns: repeat(3, 1fr);
}

.promo-card,
.brand-card,
.service-card {
    background: #fff;
    border-radius: 1.4rem;
    padding: 1rem;
    box-shadow: 0 12px 24px rgba(0,0,0,.08);
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    padding: 3rem 6%;
}

.service-card {
    text-align: center;
}

.service-card img {
    width: 70px;
    height: 70px;
    object-fit: contain;
    margin-bottom: .8rem;
}

.brand-grid {
    grid-template-columns: repeat(4, 1fr);
}

@media (max-width: 900px) {
    .feature-grid,
    .promo-grid,
    .services-grid,
    .brand-grid {
        grid-template-columns: 1fr;
    }

    .home-copy h1 {
        font-size: 2.8rem;
    }
}
</style>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kahve Dükkanı - Ana Sayfa</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
</head>
<body>

<?php include './components/header.php'; ?>

<div class="main">
    <section class="home-hero">
        <div class="home-arrow left" onclick="prevHomeSlide()">&#10094;</div>
        <div class="home-arrow right" onclick="nextHomeSlide()">&#10095;</div>

        <div class="home-slider" id="homeSlider">
            <div class="home-slide">
                <img src="img/s1.webp" alt="Kahve slider 1">
                <div class="home-copy">
                    <h1>Saf Kahve Deneyimi</h1>
                    <p>Taze çekirdekler, özenli kavrum ve güçlü aroma ile her yudumda daha karakterli bir kahve deneyimi yaşayın.</p>
                    <a href="view_products.php" class="btn">Şimdi Satın Al</a>
                </div>
            </div>
            <div class="home-slide">
                <img src="img/s2.webp" alt="Kahve slider 2">
                <div class="home-copy">
                    <h1>Günün Enerjisini Yükseltin</h1>
                    <p>Farklı damak zevklerine hitap eden çekirdeklerimizle sabah rutininizi daha keyifli hale getirin.</p>
                    <a href="view_products.php" class="btn">Ürünleri Keşfet</a>
                </div>
            </div>
            <div class="home-slide">
                <img src="img/s3.jpg" alt="Kahve slider 3">
                <div class="home-copy">
                    <h1>Her Yudumda Lezzet</h1>
                    <p>Demleme önerileri, yorumlar ve tat profilleriyle size uygun kahveyi daha kolay seçin.</p>
                    <a href="view_products.php" class="btn">Koleksiyonu İncele</a>
                </div>
            </div>
            <div class="home-slide">
                <img src="img/s4.jpg" alt="Kahve slider 4">
                <div class="home-copy">
                    <h1>Doğadan Fincana</h1>
                    <p>Özenle seçilen çekirdeklerle kahve keyfinizi daha profesyonel bir alışveriş deneyimine dönüştürün.</p>
                    <a href="view_products.php" class="btn">Hemen Başla</a>
                </div>
            </div>
        </div>

        <div class="home-dots">
            <span class="active" onclick="setHomeSlide(0)"></span>
            <span onclick="setHomeSlide(1)"></span>
            <span onclick="setHomeSlide(2)"></span>
            <span onclick="setHomeSlide(3)"></span>
        </div>
    </section>

    <section class="feature-grid">
        <div>
            <img src="<?= htmlspecialchars(home_image($images, 'slider1', 'container.webp')); ?>" alt="Kaliteli malzemeler">
        </div>
        <div>
            <p style="text-transform:uppercase; letter-spacing:.18rem; color:#8a5a3b; font-weight:700;">Kaliteli seçim</p>
            <h1 style="font-size:2.8rem; color:#2f241d; margin:1rem 0;">En kaliteli kahve ekipmanları ve çekirdeklerle güçlü bir deneyim.</h1>
            <p style="color:#5d5148; line-height:1.8;">Burası sadece kahve satın alınan bir alan değil; doğru ürünü bulabileceğiniz, yorumları inceleyebileceğiniz ve siparişlerinizi kolayca yönetebileceğiniz bir deneyim alanı.</p>

            <div style="display:grid; gap:1rem; margin-top:1.4rem;">
                <div><strong>Kahve Makinesi:</strong> Hızlı ve dengeli demleme için seçili ekipmanlar.</div>
                <div><strong>Kahve Öğütücü:</strong> Tazelik ve aroma kaybını azaltan çekim kalitesi.</div>
                <div><strong>Kahve Bardakları:</strong> Sunumu tamamlayan sade ve estetik servis ürünleri.</div>
            </div>
        </div>
    </section>

    <section style="padding:0 6% 3rem;">
        <div style="display:grid; gap:1.5rem;">
            <div style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap; align-items:end;">
                <div>
                    <p style="text-transform:uppercase; letter-spacing:.18rem; color:#8a5a3b; font-weight:700;">Popüler ürünler</p>
                    <h2 style="font-size:2.3rem; color:#2f241d;">Kahve severlerin en çok incelediği seçimler</h2>
                </div>
                <a href="view_products.php" class="btn">Tüm ürünler</a>
            </div>

            <div class="promo-card" style="padding:0; overflow:hidden;">
                <img src="<?= htmlspecialchars(home_image($images, 'slider3', 'hero_image.jpg')); ?>" alt="Hero banner" style="height:360px;">
                <div style="padding:1.4rem;">
                    <h3 style="font-size:2rem; color:#2f241d;">Saf kahvenin gücünü keşfedin</h3>
                    <p style="color:#5d5148; line-height:1.8;">Doğallık, enerji ve zengin aroma bir araya geliyor. Farklı kavrum ve tat profillerini tek yerde inceleyin.</p>
                </div>
            </div>

            <div class="promo-grid">
                <?php
                $promoKeys = [
                    ['slider4', 'card0.jpg'],
                    ['slider5', 'card1.jpg'],
                    ['slider6', 'card2.jpg'],
                    ['slider7', 'card3.jpg'],
                    ['slider8', 'card4.jpg'],
                    ['slider9', 'card.jpg'],
                ];
                foreach ($promoKeys as [$key, $fallback]):
                ?>
                    <div class="promo-card">
                        <img src="<?= htmlspecialchars(home_image($images, $key, $fallback)); ?>" alt="Promosyon görseli" style="height:220px;">
                        <a href="view_products.php" class="btn" style="margin-top:1rem;">İncele</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section style="padding:0 6% 3rem;">
        <div class="promo-grid" style="grid-template-columns:repeat(2, 1fr);">
            <div class="promo-card" style="position:relative; overflow:hidden;">
                <img src="<?= htmlspecialchars(home_image($images, 'slider10', 'left.jpg')); ?>" alt="Kampanya 1" style="height:280px;">
                <div style="padding:1rem 0 0;">
                    <span style="color:#8a5a3b; font-weight:700;">Büyük teklifler</span>
                    <h3 style="font-size:1.8rem; color:#2f241d;">Seçili ürünlerde özel fırsatlar</h3>
                    <a href="view_products.php" class="btn">İncele</a>
                </div>
            </div>
            <div class="promo-card" style="position:relative; overflow:hidden;">
                <img src="<?= htmlspecialchars(home_image($images, 'slider11', 'right.jpg')); ?>" alt="Kampanya 2" style="height:280px;">
                <div style="padding:1rem 0 0;">
                    <span style="color:#8a5a3b; font-weight:700;">Yeni lezzet</span>
                    <h3 style="font-size:1.8rem; color:#2f241d;">Coffee House koleksiyonunu keşfedin</h3>
                    <a href="view_products.php" class="btn">İncele</a>
                </div>
            </div>
        </div>
    </section>

    <section class="services-grid">
        <div class="service-card">
            <img src="./img/icon2.png" alt="Tasarruf">
            <h3 style="color:#2f241d;">Büyük tasarruf</h3>
            <p style="color:#5d5148;">Kampanyalı ürünlerle her siparişte avantaj yakalayın.</p>
        </div>
        <div class="service-card">
            <img src="./img/icon1.png" alt="Destek">
            <h3 style="color:#2f241d;">7/24 destek</h3>
            <p style="color:#5d5148;">Sipariş ve ürün seçimi sürecinde her zaman destek alın.</p>
        </div>
        <div class="service-card">
            <img src="./img/icon0.png" alt="Hediye">
            <h3 style="color:#2f241d;">Hediye kuponları</h3>
            <p style="color:#5d5148;">Dönemsel kampanyalarda ek fırsat ve kuponlar kazanın.</p>
        </div>
        <div class="service-card">
            <img src="./img/icon.png" alt="Ödeme">
            <h3 style="color:#2f241d;">Kapıda ödeme</h3>
            <p style="color:#5d5148;">Güvenli ve kolay alışveriş için esnek ödeme seçenekleri.</p>
        </div>
    </section>

    <section style="padding:0 6% 3rem;">
        <div style="margin-bottom:1.4rem;">
            <h3 style="font-size:2rem; color:#2f241d;">Kahve Markalarımız</h3>
            <p style="color:#5d5148;">Her fincanı daha özel hale getiren seçili kahve stilleri</p>
        </div>

        <div class="brand-grid">
            <div class="brand-card">
                <img src="<?= htmlspecialchars(home_image($images, 'slider12', 'card0.jpg')); ?>" alt="Mocha" style="height:220px;">
                <h3 style="margin-top:1rem; color:#2f241d;">Mocha</h3>
            </div>
            <div class="brand-card">
                <img src="<?= htmlspecialchars(home_image($images, 'slider13', 'card1.jpg')); ?>" alt="Caramel Macchiato" style="height:220px;">
                <h3 style="margin-top:1rem; color:#2f241d;">Caramel Macchiato</h3>
            </div>
            <div class="brand-card">
                <img src="<?= htmlspecialchars(home_image($images, 'slider14', 'card2.jpg')); ?>" alt="Americano" style="height:220px;">
                <h3 style="margin-top:1rem; color:#2f241d;">Americano</h3>
            </div>
            <div class="brand-card">
                <img src="<?= htmlspecialchars(home_image($images, 'slider15', 'card3.jpg')); ?>" alt="Latte" style="height:220px;">
                <h3 style="margin-top:1rem; color:#2f241d;">Latte</h3>
            </div>
        </div>
    </section>

    <?php include './components/footer.php'; ?>
</div>

<script>
let homeIndex = 0;
const homeSlider = document.getElementById('homeSlider');
const homeDots = document.querySelectorAll('.home-dots span');
let homeTimer = null;

function updateHomeSlider() {
    if (!homeSlider) return;
    homeSlider.style.transform = `translateX(-${homeIndex * 100}%)`;
    homeDots.forEach((dot, index) => dot.classList.toggle('active', index === homeIndex));
}

function nextHomeSlide() {
    homeIndex = (homeIndex + 1) % 4;
    updateHomeSlider();
}

function prevHomeSlide() {
    homeIndex = (homeIndex - 1 + 4) % 4;
    updateHomeSlider();
}

function setHomeSlide(index) {
    homeIndex = index;
    updateHomeSlider();
    restartHomeTimer();
}

function restartHomeTimer() {
    if (homeTimer) clearInterval(homeTimer);
    homeTimer = setInterval(nextHomeSlide, 4500);
}

updateHomeSlider();
restartHomeTimer();
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script src="./script.js"></script>
<?php include './components/alert.php'; ?>

</body>
</html>
