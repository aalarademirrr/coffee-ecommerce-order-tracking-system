<?php
include '../components/connect.php';
include '../components/shop_helpers.php';
include __DIR__ . '/db.php';

start_shop_session();

if (!isset($_SESSION['user_id']) || ($_SESSION['user_type'] ?? '') !== 'admin') {
    header('location: ../admin_login.php');
    exit();
}

$uploadDir = __DIR__ . '/uploads/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

function upload_image(array $file, string $dir): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif'];

    if (!in_array($extension, $allowedExtensions, true)) {
        return null;
    }

    $name = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($file['name']));
    $path = $dir . $name;

    if (move_uploaded_file($file['tmp_name'], $path)) {
        return $name;
    }

    return null;
}

if (isset($_POST['key'], $_FILES['img'])) {
    $key = trim((string) $_POST['key']);
    $img = upload_image($_FILES['img'], $uploadDir);

    if ($img !== null) {
        $stmt = $db->prepare('UPDATE site_images SET image_path = ? WHERE img_key = ?');
        $stmt->bind_param('ss', $img, $key);
        $stmt->execute();
        echo 'Resim güncellendi';
        exit();
    }

    echo 'Resim yüklenemedi';
    exit();
}

if (isset($_POST['delete_key'])) {
    $key = trim((string) $_POST['delete_key']);

    $stmt = $db->prepare('UPDATE site_images SET image_path = NULL WHERE img_key = ?');
    $stmt->bind_param('s', $key);
    $stmt->execute();

    echo 'Resim başarıyla gizlendi';
    exit();
}

echo 'Geçersiz işlem';
