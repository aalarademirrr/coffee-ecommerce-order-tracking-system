<?php
include "db.php";

$res = $db->query("SELECT * FROM site_images ORDER BY id ASC");
$images = [];

while ($row = $res->fetch_assoc()) {
    $images[] = $row['image_path'];
}

$slider1 = htmlspecialchars($images[0] ?? '', ENT_QUOTES, 'UTF-8');
$slider2 = htmlspecialchars($images[1] ?? '', ENT_QUOTES, 'UTF-8');
?>

<style>
<?php if ($slider1 !== ''): ?>
.slider1 {
    background-image: url("uploads/<?= $slider1 ?>");
}
<?php endif; ?>

<?php if ($slider2 !== ''): ?>
.slider2 {
    background-image: url("uploads/<?= $slider2 ?>");
}
<?php endif; ?>
</style>
