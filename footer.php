<?php

	if (isset($_POST['sub-btn'])) {
		$email=$_POST['subemail'];
		$email=filter_var($email, FILTER_SANITIZE_EMAIL);

		$select_subscribers=$conn->prepare("SELECT * FROM `subscribers` WHERE user_id=?");
		$select_subscribers->execute([$user_id]);

		if ($select_subscribers->rowCount()> 0) {
			$warning_msg[]= 'Zaten Üyesiniz';
		}else{
			$insert_subscribes=$conn->prepare("INSERT INTO `subscribers` (user_id,email) VALUES(?,?)");
			$insert_subscribes->execute([$user_id,$email]);
			$success_msg[]='Abone olduğunuz için teşekkür ederiz';
		}
		
	}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Alt Bilgi</title>
</head>
<body>
	<div class="top-footer">
		<h2><i class="bx bx-envelope"></i>Haber Bültenine Kaydolun</h2>
		<form action="" method="post">
			<div class="input-field">
				<input type="email" name="subemail" required placeholder="Mail Adresinizi Girin" maxlength="50" oninput="this.value =this.value.replace(/\s/g, '')">
				<button type="submit" name="sub-btn" class="btn">Üye Ol</button>
			</div>
		</form>
	</div>

	<footer>
		<div class="overlay"></div>
			<div class="footer-content">
				<div class="inner-footer">
					<div class="card">
						<h3>Hakkımızda</h3>
						<ul>
							<li><a href="about.php">Hakkımızda</a></li>
							<li><a href="home.php">Ana Sayfa</a></li>
							<li><a href="contact.php">Toplumla İlgili Konular</a></li>
							<li><a href="about.php">Basın</a></li>
							<li><a href="about.php">Blog</a></li>
							<li><a href="about.php">Video Galerisi</a></li>
						</ul>
					</div>
					<div class="card">
						<h3>Hizmetler</h3>
						<ul>
							<li><a href="orders.php">Sipariş</a></li>
							<li><a href="contact.php">Yardım Merkezi</a></li>
							<li><a href="contact.php">Nakliye</a></li>
							<li><a href="about.php">Bizimle İlgili Olarak</a></li>
							<li><a href="profile.php">Hesap Bilgileri</a></li>
							<li><a href="profile.php">Hesabım</a></li>
						</ul>
					</div>
					<div class="card">
						<h3>Konumlar</h3>
						<ul>
							<li><a href="https://maps.google.com/?q=Istanbul" target="_blank">İstanbul</a></li>
							<li><a href="https://maps.google.com/?q=Kastamonu" target="_blank">Kastamonu</a></li>
							<li><a href="https://maps.google.com/?q=Sivas" target="_blank">Sivas</a></li>
						</ul>
					</div>
					<div class="card">
						<h3>Bize Ulaşın</h3>
						<p>Güncellemeler ve özel indirimler için bizi sosyal medyada takip edin</p>
						<div class="social-link">
							<a href="#"><i class="bx bxl-instagram"></i></a>
							<a href="#"><i class="bx bxl-twitter"></i></a>
							<a href="#"><i class="bx bxl-facebook"></i></a>
							<a href="#"><i class="bx bxl-whatsapp"></i></a>
						</div>
					</div>
					<div class="bottom-footer">
						<p>&copy; 2026 Kofi. Tüm Hakları Saklıdır.</p>
					</div>
			</div>
		</div>
	</footer>
</body>
</html>