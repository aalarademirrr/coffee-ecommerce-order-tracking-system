<?php
include './components/connect.php';
include './components/shop_helpers.php';

start_shop_session();

$warning_msg = [];
$success_msg = [];

if (isset($_POST['submit'])) {
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $pass = $_POST['pass'] ?? '';

    $select_user = $conn->prepare("SELECT * FROM users WHERE email = ? AND password = ? AND user_type = ?");
    $select_user->execute([$email, $pass, 'admin']);
    $row = $select_user->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['user_name'] = $row['name'];
        $_SESSION['user_email'] = $row['email'];
        $_SESSION['user_type'] = $row['user_type'];

        header('location: /kahveci/index.php');
        exit();
    }

    $warning_msg[] = 'Admin hesabı bulunamadı.';
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Admin Girişi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="main-container">
        <section class="form-container">
            <form action="" method="post">
                <h3>Admin Girişi</h3>
                <div class="input-field">
                    <p>Admin email</p>
                    <input type="email" name="email" required placeholder="Admin email" class="box">
                </div>
                <div class="input-field">
                    <p>Şifre</p>
                    <input type="password" name="pass" required placeholder="Şifrenizi girin" class="box">
                </div>
                <input type="submit" name="submit" value="Admin Girişi Yap" class="btn">
                <p><a href="login.php">Normal kullanıcı girişine dön</a></p>
            </form>
        </section>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <?php include './components/alert.php'; ?>
</body>
</html>
