<?php
include './components/connect.php';
session_start();

$shot = $_POST['shot'] ?? '1';
$milk = $_POST['milk'] ?? 'normal';
$flavor = $_POST['flavor'] ?? 'Vanilya';
$sugar = $_POST['sugar'] ?? 'Şekersiz';
$temp = $_POST['temp'] ?? 'Sıcak';

$result = '';

if(isset($_POST['build_coffee'])){

    if ($shot == '3' && $temp == 'Sıcak' && $sugar == 'Şekersiz') {
        $result = "☕ Size önerimiz: Espresso";
    }

    elseif ($temp == 'Soğuk' && $flavor == 'Karamel') {
        $result = "☕ Size önerimiz: Caramel Macchiato";
    }

    elseif ($flavor == 'Çikolata' && $milk == 'normal') {
        $result = "☕ Size önerimiz: Mocha";
    }

    elseif ($milk == 'oat') {
        $result = "☕ Size önerimiz: Flat White";
    }

    elseif ($milk == 'almond') {
        $result = "☕ Size önerimiz: Vanilla Latte";
    }

    elseif ($milk == 'lactosefree') {
        $result = "☕ Size önerimiz: Cappuccino";
    }

    elseif ($shot == '2' && $temp == 'Sıcak') {
        $result = "☕ Size önerimiz: Latte";
    }

    elseif ($temp == 'Soğuk' && $flavor == 'Vanilya') {
        $result = "☕ Size önerimiz: Cold Brew";
    }

    elseif ($sugar == 'Çok Şekerli') {
        $result = "☕ Size önerimiz: White Chocolate Mocha";
    }

    else {
        $result = "☕ Size önerimiz: Americano";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kendi Kahveni Oluştur</title>
<link rel="stylesheet" href="./style.css">

<style>
.builder{
    max-width:700px;
    margin:120px auto;
    background:#fff;
    padding:30px;
    border-radius:20px;
    box-shadow:0 0 20px rgba(0,0,0,.1);
}

.builder h1{
    text-align:center;
    margin-bottom:25px;
    color:#2f241d;
}

.builder select{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border-radius:10px;
    border:1px solid #ddd;
    font-size:16px;
}

.result{
    margin-top:20px;
    padding:20px;
    background:#f4e8d8;
    border-radius:15px;
    text-align:center;
    font-size:20px;
    font-weight:600;
}

.builder .btn{
    width:100%;
}
</style>
</head>
<body>

<?php include './components/header.php'; ?>

<div class="builder">
    <h1>Kendi Kahveni Oluştur ☕</h1>

    <form method="post">

        <select name="shot">
            <option value="1" <?= $shot == '1' ? 'selected' : ''; ?>>1 Espresso Shot</option>
            <option value="2" <?= $shot == '2' ? 'selected' : ''; ?>>2 Espresso Shot</option>
            <option value="3" <?= $shot == '3' ? 'selected' : ''; ?>>3 Espresso Shot</option>
        </select>

        <select name="milk">
            <option value="normal" <?= $milk == 'normal' ? 'selected' : ''; ?>>Normal Süt</option>
            <option value="almond" <?= $milk == 'almond' ? 'selected' : ''; ?>>Badem Sütü</option>
            <option value="oat" <?= $milk == 'oat' ? 'selected' : ''; ?>>Yulaf Sütü</option>
            <option value="lactosefree" <?= $milk == 'lactosefree' ? 'selected' : ''; ?>>Laktozsuz Süt</option>
        </select>

        <select name="flavor">
            <option value="Vanilya" <?= $flavor == 'Vanilya' ? 'selected' : ''; ?>>Vanilya</option>
            <option value="Karamel" <?= $flavor == 'Karamel' ? 'selected' : ''; ?>>Karamel</option>
            <option value="Fındık" <?= $flavor == 'Fındık' ? 'selected' : ''; ?>>Fındık</option>
            <option value="Çikolata" <?= $flavor == 'Çikolata' ? 'selected' : ''; ?>>Çikolata</option>
        </select>

        <select name="sugar">
            <option value="Şekersiz" <?= $sugar == 'Şekersiz' ? 'selected' : ''; ?>>Şekersiz</option>
            <option value="Az Şekerli" <?= $sugar == 'Az Şekerli' ? 'selected' : ''; ?>>Az Şekerli</option>
            <option value="Orta" <?= $sugar == 'Orta' ? 'selected' : ''; ?>>Orta</option>
            <option value="Çok Şekerli" <?= $sugar == 'Çok Şekerli' ? 'selected' : ''; ?>>Çok Şekerli</option>
        </select>

        <select name="temp">
            <option value="Sıcak" <?= $temp == 'Sıcak' ? 'selected' : ''; ?>>Sıcak</option>
            <option value="Soğuk" <?= $temp == 'Soğuk' ? 'selected' : ''; ?>>Soğuk</option>
        </select>

        <button type="submit" name="build_coffee" class="btn">Kahvemi Öner</button>
    </form>

    <?php if($result != ''){ ?>
        <div class="result">
            <?= $result; ?>
        </div>
    <?php } ?>
</div>

<?php include './components/footer.php'; ?>

</body>
</html>