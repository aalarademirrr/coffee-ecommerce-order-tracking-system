<?php

if (!function_exists('start_shop_session')) {
    function start_shop_session(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}

if (!function_exists('get_logged_in_user_id')) {
    function get_logged_in_user_id(): string
    {
        return isset($_SESSION['user_id']) ? (string) $_SESSION['user_id'] : '';
    }
}

if (!function_exists('handle_logout_request')) {
    function handle_logout_request(): void
    {
        if (isset($_POST['logout'])) {
            session_destroy();
            header('location: login.php');
            exit();
        }
    }
}

if (!function_exists('redirect_if_guest')) {
    function redirect_if_guest(string $userId): void
    {
        if ($userId === '') {
            header('location: login.php');
            exit();
        }
    }
}

if (!function_exists('normalize_qty')) {
    function normalize_qty($qty): int
    {
        $qty = filter_var($qty, FILTER_VALIDATE_INT);

        if ($qty === false || $qty < 1) {
            return 1;
        }

        return min($qty, 99);
    }
}

if (!function_exists('table_exists')) {
    function table_exists(PDO $conn, string $tableName): bool
    {
        static $cache = [];

        if (array_key_exists($tableName, $cache)) {
            return $cache[$tableName];
        }

        $stmt = $conn->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$tableName]);
        $cache[$tableName] = (bool) $stmt->fetchColumn();

        return $cache[$tableName];
    }
}

if (!function_exists('column_exists')) {
    function column_exists(PDO $conn, string $tableName, string $columnName): bool
    {
        static $cache = [];
        $key = $tableName . '.' . $columnName;

        if (array_key_exists($key, $cache)) {
            return $cache[$key];
        }

        $stmt = $conn->prepare("SHOW COLUMNS FROM `$tableName` LIKE ?");
        $stmt->execute([$columnName]);
        $cache[$key] = (bool) $stmt->fetchColumn();

        return $cache[$key];
    }
}

if (!function_exists('ensure_shop_extensions')) {
    function ensure_shop_extensions(PDO $conn): void
    {
        try {
            $conn->exec("
                CREATE TABLE IF NOT EXISTS customer_addresses (
                    address_id VARCHAR(20) NOT NULL PRIMARY KEY,
                    user_id VARCHAR(20) NOT NULL,
                    full_name VARCHAR(100) NOT NULL,
                    phone VARCHAR(20) NOT NULL,
                    city VARCHAR(80) NOT NULL,
                    district VARCHAR(80) NOT NULL,
                    address_line VARCHAR(255) NOT NULL,
                    address_type VARCHAR(20) NOT NULL DEFAULT 'home',
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uniq_user_address (user_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ");

            if (!column_exists($conn, 'products', 'stock_qty')) {
                $conn->exec("ALTER TABLE products ADD stock_qty INT NOT NULL DEFAULT 25");
            }

            if (!column_exists($conn, 'products', 'is_featured')) {
                $conn->exec("ALTER TABLE products ADD is_featured TINYINT(1) NOT NULL DEFAULT 0");
            }

            if (!column_exists($conn, 'orders', 'order_group')) {
                $conn->exec("ALTER TABLE orders ADD order_group VARCHAR(30) NOT NULL DEFAULT '' AFTER order_id");
            }
        } catch (PDOException $e) {
            // InfinityFree gibi paylaşımlı hostinglerde otomatik tablo güncelleme engellenebilir.
            // Gerekli tablolar SQL importu ile kurulduğu için sayfaları durdurmuyoruz.
        }
    }
}

if (!function_exists('fetch_product_by_id')) {
    function fetch_product_by_id(PDO $conn, string $productId): ?array
    {
        ensure_shop_extensions($conn);

        $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ? LIMIT 1");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            return null;
        }

        return localize_product_record($product);
    }
}

if (!function_exists('translate_product_name')) {
    function translate_product_name(string $name): string
    {
        $map = [
            'Green Africana ' => 'Yeşil Africana',
            'nutracitta coffee ' => 'Nutracitta Kahvesi',
            'green coffee seed powder' => 'Yeşil Kahve Çekirdeği Tozu',
            'American Black Coffee ' => 'Amerikan Siyah Kahvesi',
            'Coffea Canephora ' => 'Coffea Canephora',
            'premium green coofee beans ' => 'Premium Yeşil Kahve Çekirdekleri',
            'Nicaragua Arabica ' => 'Nikaragua Arabica',
            'mushroom coffee ' => 'Mantarlı Kahve',
            'Coffee chai' => 'Kahveli Chai',
        ];

        return $map[$name] ?? trim($name);
    }
}

if (!function_exists('translate_product_details')) {
    function translate_product_details(string $details): string
    {
        $map = [
            'Green Africana offers eco-conscious coffee, rooted in African heritage. Sustainably farmed, rich in flavor, and crafted with care, it celebrates culture, wellness, and nature while promoting ethical trade, community growth, and authentic African pride.' => 'Yeşil Africana, Afrika mirasından ilham alan doğaya duyarlı bir kahve sunar. Sürdürülebilir şekilde yetiştirilir, zengin aromaya sahiptir ve özenle hazırlanır. Kültür, iyi yaşam ve doğallığı yansıtırken etik ticareti ve topluluk gelişimini destekler.',
            'Nutracitta Coffee is a premium blend that combines rich flavors and health benefits. Sourced from high-altitude farms, it offers a smooth, aromatic experience, promoting wellness and vitality with every sip.' => 'Nutracitta Kahvesi, zengin lezzetleri ve iyi yaşam odaklı yapısıyla öne çıkan premium bir karışımdır. Yüksek rakımlı çiftliklerden gelir; yumuşak içim, hoş aroma ve her yudumda canlılık sunar.',
            'Green coffee seed powder is made from unroasted coffee beans, retaining natural antioxidants and chlorogenic acids. Known for its earthy taste, it supports wellness, boosts energy, and promotes a healthy lifestyle with gentle vitality.' => 'Yeşil kahve çekirdeği tozu, kavrulmamış çekirdeklerden elde edilir ve doğal antioksidanlarla klorojenik asitleri korur. Topraksı tadıyla bilinir; enerjiyi destekler ve daha dengeli bir yaşam tarzına katkı sağlar.',
            'American Black Coffee delivers bold simplicity. Served without milk or sugar, it highlights pure roasted flavors, deep aroma, and smooth finish, offering coffee lovers a classic, energizing experience rooted in tradition and authenticity.' => 'Amerikan Siyah Kahvesi, sade ama güçlü bir kahve deneyimi sunar. Süt ve şeker olmadan servis edilir; kavrulmuş çekirdeğin saf tadını, derin aromasını ve yumuşak bitişini öne çıkarır.',
            'Coffea canephora, commonly known as Robusta, offers a strong, bold flavor with earthy notes. Naturally higher in caffeine, it provides intense energy, a full body, and rich crema, making it ideal for espressos and blends.' => 'Coffea Canephora yani Robusta, topraksı notalara sahip güçlü ve sert bir tada sahiptir. Doğal olarak daha yüksek kafein içerir; yoğun enerji, dolgun gövde ve zengin krema sunar.',
            'Our premium green coffee beans boast a vibrant aroma and rich flavor profile, sourced from the finest farms. They are meticulously selected for quality, ensuring a perfect roast every time. Enjoy freshness!' => 'Premium yeşil kahve çekirdeklerimiz seçkin çiftliklerden gelir ve canlı aroma ile zengin lezzet profili sunar. Kalite için özenle seçilir ve her kavrumda dengeli sonuç vermesi hedeflenir.',
            'Nicaragua 100% Arabica boasts smooth, balanced flavors with notes of chocolate, citrus, and floral sweetness. Grown in volcanic soils, it delivers a rich aroma, bright acidity, and silky body, celebrating pure specialty coffee excellence.' => 'Nikaragua %100 Arabica; çikolata, narenciye ve çiçeksi tatlılık notalarıyla yumuşak ve dengeli bir içim sunar. Volkanik topraklarda yetişir; zengin aroma, canlı asidite ve ipeksi gövde sunar.',
            'Mushroom coffee blends traditional coffee with medicinal mushrooms like lion&#39;s mane and chaga, offering a rich, earthy flavor. It boosts energy, enhances focus, and supports immune health without jitters.' => 'Mantarlı kahve; geleneksel kahveyi lion\'s mane ve chaga gibi fonksiyonel mantarlarla birleştirir. Zengin ve topraksı bir tat sunarken odaklanmayı ve günlük enerjiyi destekler.',
            'Coffee Chai blends rich espresso with spiced chai, uniting bold coffee intensity and aromatic warmth. Infused with cinnamon, cardamom, and cloves, it offers a creamy, energizing drink thatâ€™s both comforting and exotic in flavor.' => 'Kahveli Chai, zengin espressoyu baharatlı chai ile birleştirir. Tarçın, kakule ve karanfil notalarıyla hem sıcak hem aromatik bir deneyim sunar; yumuşak içimli ve enerji veren bir içecektir.',
        ];

        return $map[$details] ?? $details;
    }
}

if (!function_exists('localize_product_record')) {
    function localize_product_record(array $product): array
    {
        if (isset($product['name'])) {
            $product['name'] = translate_product_name((string) $product['name']);
        }

        if (isset($product['product_details'])) {
            $product['product_details'] = translate_product_details((string) $product['product_details']);
        }

        if (isset($product['product_name'])) {
            $product['product_name'] = translate_product_name((string) $product['product_name']);
        }

        return $product;
    }
}

if (!function_exists('translate_product_summary')) {
    function translate_product_summary(string $summary): string
    {
        $names = [
            'Green Africana ' ,
            'nutracitta coffee ' ,
            'green coffee seed powder',
            'American Black Coffee ' ,
            'Coffea Canephora ' ,
            'premium green coofee beans ' ,
            'Nicaragua Arabica ' ,
            'mushroom coffee ' ,
            'Coffee chai',
        ];

        foreach ($names as $name) {
            $summary = str_replace($name, translate_product_name($name), $summary);
        }

        return $summary;
    }
}

if (!function_exists('product_available_qty')) {
    function product_available_qty(array $product): int
    {
        return isset($product['stock_qty']) ? max(0, (int) $product['stock_qty']) : 999;
    }
}

if (!function_exists('save_user_address')) {
    function save_user_address(PDO $conn, string $userId, array $payload): void
    {
        ensure_shop_extensions($conn);

        $existing = get_user_saved_address($conn, $userId);

        if ($existing) {
            $stmt = $conn->prepare("
                UPDATE customer_addresses
                SET full_name = ?, phone = ?, city = ?, district = ?, address_line = ?, address_type = ?
                WHERE user_id = ?
            ");
            $stmt->execute([
                $payload['full_name'],
                $payload['phone'],
                $payload['city'],
                $payload['district'],
                $payload['address_line'],
                $payload['address_type'],
                $userId,
            ]);
            return;
        }

        $stmt = $conn->prepare("
            INSERT INTO customer_addresses(address_id, user_id, full_name, phone, city, district, address_line, address_type)
            VALUES(?,?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            uniqid(),
            $userId,
            $payload['full_name'],
            $payload['phone'],
            $payload['city'],
            $payload['district'],
            $payload['address_line'],
            $payload['address_type'],
        ]);
    }
}

if (!function_exists('get_user_saved_address')) {
    function get_user_saved_address(PDO $conn, string $userId): ?array
    {
        ensure_shop_extensions($conn);

        $stmt = $conn->prepare("SELECT * FROM customer_addresses WHERE user_id = ? LIMIT 1");
        $stmt->execute([$userId]);
        $address = $stmt->fetch(PDO::FETCH_ASSOC);

        return $address ?: null;
    }
}

if (!function_exists('build_full_address')) {
    function build_full_address(array $payload): string
    {
        $parts = [
            trim((string) ($payload['address_line'] ?? '')),
            trim((string) ($payload['district'] ?? '')),
            trim((string) ($payload['city'] ?? '')),
        ];

        $parts = array_filter($parts, static fn($value) => $value !== '');
        return implode(', ', $parts);
    }
}

if (!function_exists('format_payment_status')) {
    function format_payment_status(string $status): string
    {
        $normalized = trim($status);
        $normalized = function_exists('mb_strtolower') ? mb_strtolower($normalized, 'UTF-8') : strtolower($normalized);

        $map = [
            'kapida_odeme_bekleniyor' => 'Kapıda ödeme bekleniyor',
            'kapıda_ödeme_bekleniyor' => 'Kapıda ödeme bekleniyor',
            'odeme_alindi' => 'Ödeme alındı',
            'ödeme_alındı' => 'Ödeme alındı',
            'odeme_alındı' => 'Ödeme alındı',
            'bekleniyor' => 'Bekleniyor',
            'complete' => 'Tamamlandı',
            'iade edildi' => 'İade edildi',
        ];

        return $map[$normalized] ?? str_replace('_', ' ', $status);
    }
}

if (!function_exists('format_payment_method')) {
    function format_payment_method(string $method): string
    {
        $normalized = trim($method);
        $normalized = function_exists('mb_strtolower') ? mb_strtolower($normalized, 'UTF-8') : strtolower($normalized);

        $map = [
            'kapida odeme' => 'Kapıda ödeme',
            'kapıda ödeme' => 'Kapıda ödeme',
            'kart ile odeme' => 'Kart ile ödeme',
            'kart ile ödeme' => 'Kart ile ödeme',
            'cash on delivery' => 'Kapıda ödeme',
        ];

        return $map[$normalized] ?? $method;
    }
}

if (!function_exists('add_product_to_wishlist')) {
    function add_product_to_wishlist(PDO $conn, string $userId, string $productId, array &$successMsg, array &$warningMsg, array &$errorMsg): bool
    {
        redirect_if_guest($userId);

        $product = fetch_product_by_id($conn, $productId);
        if (!$product) {
            $errorMsg[] = 'Ürün bulunamadı.';
            return false;
        }

        $check = $conn->prepare("SELECT 1 FROM wishlist WHERE user_id = ? AND product_id = ?");
        $check->execute([$userId, $productId]);

        if ($check->rowCount() > 0) {
            $warningMsg[] = 'Bu ürün zaten favorilerinizde.';
            return false;
        }

        $insert = $conn->prepare("INSERT INTO wishlist(wishlist_id, user_id, product_id, price) VALUES(?,?,?,?)");
        $insert->execute([uniqid(), $userId, $productId, $product['price']]);
        $successMsg[] = 'Ürün favorilere eklendi.';

        return true;
    }
}

if (!function_exists('add_product_to_cart')) {
    function add_product_to_cart(PDO $conn, string $userId, string $productId, int $qty, array &$successMsg, array &$warningMsg, array &$errorMsg): bool
    {
        redirect_if_guest($userId);
        ensure_shop_extensions($conn);

        $product = fetch_product_by_id($conn, $productId);
        if (!$product) {
            $errorMsg[] = 'Ürün bulunamadı.';
            return false;
        }

        if (($product['status'] ?? 'active') !== 'active') {
            $warningMsg[] = 'Bu ürün şu an siparişe kapalı.';
            return false;
        }

        $stockQty = product_available_qty($product);
        if ($stockQty < 1) {
            $warningMsg[] = 'Bu ürün stokta kalmadı.';
            return false;
        }

        $check = $conn->prepare("SELECT qty FROM cart WHERE user_id = ? AND product_id = ?");
        $check->execute([$userId, $productId]);

        if ($check->rowCount() > 0) {
            $currentQty = (int) $check->fetchColumn();
            $newQty = min(99, $currentQty + $qty, $stockQty);

            $update = $conn->prepare("UPDATE cart SET qty = ? WHERE user_id = ? AND product_id = ?");
            $update->execute([$newQty, $userId, $productId]);
            $successMsg[] = 'Sepetteki ürün adedi güncellendi.';
            return true;
        }

        $insertQty = min($qty, $stockQty);
        $insert = $conn->prepare("INSERT INTO cart(cart_id, user_id, product_id, price, qty) VALUES(?,?,?,?,?)");
        $insert->execute([uniqid(), $userId, $productId, $product['price'], $insertQty]);
        $successMsg[] = 'Ürün sepete eklendi.';

        return true;
    }
}

if (!function_exists('ensure_reviews_table')) {
    function ensure_reviews_table(PDO $conn): void
    {
        $conn->exec("
            CREATE TABLE IF NOT EXISTS product_reviews (
                review_id VARCHAR(20) NOT NULL PRIMARY KEY,
                product_id VARCHAR(20) NOT NULL,
                user_id VARCHAR(20) NOT NULL,
                rating INT(1) NOT NULL,
                comment VARCHAR(600) NOT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");
    }
}

if (!function_exists('user_has_purchased_product')) {
    function user_has_purchased_product(PDO $conn, string $userId, string $productId): bool
    {
        $stmt = $conn->prepare("SELECT 1 FROM orders WHERE user_id = ? AND product_id = ? LIMIT 1");
        $stmt->execute([$userId, $productId]);

        return (bool) $stmt->fetchColumn();
    }
}

if (!function_exists('build_product_story')) {
    function build_product_story(array $product): array
    {
        $details = strtolower((string) ($product['product_details'] ?? ''));
        $name = (string) ($product['name'] ?? 'Kahve');

        $profile = ['Dengeli gövde', 'Temiz bitiş', 'Günlük keyif'];
        $brew = 'Filtre kahve veya V60 ile temiz ve dengeli bir sonuç alabilirsiniz.';
        $audience = $name . ' orta sertlikte ve rahat içimli kahve sevenlere uygundur.';

        if (strpos($details, 'chocolate') !== false || strpos($details, 'sweet') !== false) {
            $profile = ['Çikolatamsı notalar', 'İpeksi gövde', 'Tatlı bitiş'];
            $brew = 'French press ile daha dolgun ve tatlı katmanlar öne çıkar.';
            $audience = $name . ' yumuşak ama zengin tat arayanlara daha çok hitap eder.';
        } elseif (strpos($details, 'citrus') !== false || strpos($details, 'floral') !== false) {
            $profile = ['Narenciye canlılığı', 'Çiçeksi aroma', 'Parlak asidite'];
            $brew = 'Pour over ile aromatik katmanları daha net hissedersiniz.';
            $audience = $name . ' ferah ve canlı kahve sevenler için ideal bir seçimdir.';
        } elseif (strpos($details, 'strong') !== false || strpos($details, 'earthy') !== false) {
            $profile = ['Güçlü gövde', 'Topraksı derinlik', 'Yüksek enerji'];
            $brew = 'Espresso veya moka pot ile daha yoğun bir fincan elde edilir.';
            $audience = $name . ' sert, tok ve uzun bitişli kahve sevenler için daha uygundur.';
        }

        return [
            'profile' => $profile,
            'brew' => $brew,
            'audience' => $audience,
        ];
    }
}
