<?php
include './components/connect.php';
include './components/shop_helpers.php';

start_shop_session();

$warning_msg = [];

if (isset($_POST['submit'])) {
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $pass = $_POST['pass'] ?? '';

    $select_user = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $select_user->execute([$email, $pass]);
    $row = $select_user->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['user_name'] = $row['name'];
        $_SESSION['user_email'] = $row['email'];
        $_SESSION['user_type'] = $row['user_type'];

        if (($row['user_type'] ?? 'user') === 'admin') {
            header('location: /kahveci/index.php');
        } else {
            header('location: home.php');
        }
        exit();
    }

    $warning_msg[] = 'Hatalı giriş bilgileri.';
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Giriş Yap</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="main-container">
        <section class="form-container">
            <form action="" method="post">
                <h3>Giriş Yap</h3>

                <div class="input-field">
                    <p>E-posta adresiniz <span>*</span></p>
                    <input type="email" name="email" required placeholder="E-posta adresinizi girin" class="box">
                </div>

                <div class="input-field">
                    <p>Şifreniz <span>*</span></p>
                    <input type="password" name="pass" required placeholder="Şifrenizi girin" class="box">
                </div>

                <input type="submit" name="submit" value="Giriş Yap" class="btn">
                <p>Hesabınız yok mu? <a href="register.php">Kaydolun</a></p>
                <p><a href="admin_login.php">Admin girişi</a></p>
            </form>
        </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <?php include './components/alert.php'; ?>
</body>
</html>
