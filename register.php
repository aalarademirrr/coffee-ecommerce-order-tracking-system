<?php
    include './components/connect.php'; // Veritabanı bağlantı dosyasını içeri alır.
    session_start(); // Oturum (hafıza) sistemini başlatır.

    if (isset($_POST['submit'])) { // "Kaydol" butonuna basıldıysa...

        // Benzersiz 20 haneli bir kullanıcı ID'si oluşturur
        $id = substr(str_shuffle('0123456789abcdefghijklmnopqrstuvwxyz'), 0, 20);

        // Formdan gelen verileri alır ve güvenli hale getirir
        $name = htmlspecialchars($_POST['name']); // İsmi alır, HTML kodlarını temizler.
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL); // Email'i kontrol eder ve temizler.
        $pass = $_POST['pass']; // Şifreyi alır.
        $cpass = $_POST['cpass']; // Şifre tekrarını alır.

        // Bu email adresi daha önce kullanılmış mı diye kontrol eder
        $select_user = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
        $select_user->execute([$email]);

        if ($select_user->rowCount() > 0) { // Eğer bu email varsa...
            echo '<script>alert("Bu email zaten kayıtlı!");</script>'; // Uyarı verir.
        } else {
            if ($pass != $cpass) { // Şifreler birbiriyle eşleşmiyorsa...
                echo '<script>alert("Şifreler uyuşmuyor!");</script>'; // Uyarı verir.
            } else {
                // Her şey tamamsa kullanıcıyı veritabanına ekler
                $insert_user = $conn->prepare("INSERT INTO `users` (user_id, name, email, password) VALUES (?, ?, ?, ?)");
                $insert_user->execute([$id, $name, $email, $pass]);

                // Kayıt başarılıysa bilgileri hafızaya alır (Otomatik Giriş)
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;

                header('location:home.php'); // Kullanıcıyı ana sayfaya gönderir.
                exit(); // Alt kodların çalışmasını durdurur.
            }
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kaydol</title>
    <link rel="stylesheet" type="text/css" href="./style.css"> </head>
<body>
    <div class="main-container">       
        <section class="form-container">
           <form action="" method="post"> 
                 <img src="./img/download.png" alt="">

                <h1>Şimdi Kaydol</h1>
                <div class="input-field">

                    <p>Adınız</p>
                    <input type="text" name="name" required placeholder="Adınızı Girin"> </div>
                <div class="input-field">
                    <p>Emailiniz</p>
                    <input type="email" name="email" required placeholder="Emailinizi Girin"> </div>
                <div class="input-field">
                    <p>Şifreniz</p>
                    <input type="password" name="pass" required placeholder="Şifrenizi Girin"> </div>
                <div class="input-field">
                    <p>Şifre Tekrar</p>
                    <input type="password" name="cpass" required placeholder="Şifrenizi Tekrar Girin"> </div>
                <input type="submit" name="submit" value="Kaydol" class="btn"> <p>Zaten hesabınız var mı? <a href="login.php">Giriş Yap</a></p> </form>
        </section>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
      <?php include './components/alert.php'; ?>
</body>
</html>
