<?php
include '../components/connect.php';
include '../components/shop_helpers.php';

start_shop_session();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header('location: ../admin_login.php');
    exit();
}
?>
<style>
    
.alert{
    width: 300px;
    margin: 15px auto;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    font-family: Arial;
    font-weight: bold;
    background: #e6ffed;
    color: #1a7f37;
    border: 1px solid #1a7f37;
}
    
.form-box{
    width: 350px;
    margin: 50px auto;
    padding: 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    font-family: Arial;
}

.form-box select,
.form-box input[type="file"]{
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

.form-box button{
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    border: none;
    color: white;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
}

/* update */
.btn-update{
    background: linear-gradient(135deg, #001a52, #0049cf);
}

/* delete */
.btn-delete{
    background: linear-gradient(135deg, #ffe600, #ffad14);
}
</style>



<div class="form-box">



<!-- ================= GÜNCELLE ================= -->
<form action="save_images.php" method="POST" enctype="multipart/form-data">

    <h3 style="text-align:center;">Resim Güncelle</h3>

    <select name="key">
        <option value="slider1">En Kaliteli Malzemeler</option>
        <option value="slider2">Popüler Ürünler</option>
        <option value="slider3">Saf Yeşil Kahvenin Gücünü Keşfedin</option>
        <option value="slider4">Kahve İnceleme Alanı kısmı 1</option>
        <option value="slider5">Kahve İnceleme Alanı kısmı 2</option>
        <option value="slider6">Kahve İnceleme Alanı kısmı 3</option>
        <option value="slider7">Kahve İnceleme Alanı kısmı 4</option>
        <option value="slider8">Kahve İnceleme Alanı kısmı 5</option>
        <option value="slider9">Kahve İnceleme Alanı kısmı 6</option>
        <option value="slider10">Kahve İnceleme Alanının Altındaki Sol Resim</option>
        <option value="slider11">Kahve İnceleme Alanının Altındaki Sağ Resim</option>
        <option value="slider12">Kahve 1</option>
        <option value="slider13">Kahve 2</option>
        <option value="slider14">Kahve 3</option>
        <option value="slider15">Kahve 4</option>
        <option value="slider16">Boş</option>
        <option value="slider17">Boş</option>
        <option value="slider18">Boş</option>
        <option value="slider19">Boş</option>
    </select>

    <input type="file" name="img" required>

    <button type="submit" class="btn-update" style="color: black">Kaydet</button>
</form>

<hr>



<!-- ================= SİLME ================= -->
<form action="save_images.php" method="POST">

    <h3 style="text-align:center;">Resim Sil</h3>

    <select name="delete_key">
        <option value="slider1">En Kaliteli Malzemeler</option>
        <option value="slider2">Popüler Ürünler</option>
        <option value="slider3">Saf Yeşil Kahvenin Gücünü Keşfedin</option>
        <option value="slider4">Kahve İnceleme Alanı kısmı 1</option>
        <option value="slider5">Kahve İnceleme Alanı kısmı 2</option>
        <option value="slider6">Kahve İnceleme Alanı kısmı 3</option>
        <option value="slider7">Kahve İnceleme Alanı kısmı 4</option>
        <option value="slider8">Kahve İnceleme Alanı kısmı 5</option>
        <option value="slider9">Kahve İnceleme Alanı kısmı 6</option>
        <option value="slider10">Kahve İnceleme Alanının Altındaki Sol Resim</option>
        <option value="slider11">Kahve İnceleme Alanının Altındaki Sağ Resim</option>
        <option value="slider12">Kahve 1</option>
        <option value="slider13">Kahve 2</option>
        <option value="slider14">Kahve 3</option>
        <option value="slider15">Kahve 4</option>
        <option value="slider16">Boş</option>
        <option value="slider17">Boş</option>
        <option value="slider18">Boş</option>
        <option value="slider19">Boş</option>
    </select>

    <button type="submit" class="btn-delete" style="color: black">Sil</button>
    
</form>

<a href="../home.php"
   style="
       position: fixed;
       background: linear-gradient(135deg, rgb(89, 255, 111), #a0ff34);
       color: black;
       padding: 12px 126px;
       border-radius: 12px;
       text-decoration: none;
       font-size: 14px;
       font-weight: bold;
       box-shadow: 0 4px 12px rgba(0,0,0,0.3);
   ">
   ← Home'a Dön
</a>

</div>

