<?php require_once "config/config.php";
if (isset($_POST["kayit"])) {

    $ad_soyad = $_POST["ad_soyad"];
    $email = $_POST["email"];
    $sifre = password_hash($_POST["sifre"], PASSWORD_DEFAULT);

    try {
        $sorgu = $baglanti->prepare(
            "INSERT INTO kullanicilar (ad_soyad, email, sifre)
             VALUES (?, ?, ?)"
        );

        $sorgu->execute([$ad_soyad, $email, $sifre]);

        echo "Kayıt başarılı!";

    } catch (PDOException $e) {
        echo "Kayıt sırasında hata oluştu: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Kaydı</title>
</head>
<body>

<h2>KariyerTakip - Kullanıcı Kaydı</h2>

<form method="POST">
    <label>Ad Soyad:</label><br>
    <input type="text" name="ad_soyad" required><br><br>

    <label>E-posta:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Şifre:</label><br>
    <input type="password" name="sifre" required><br><br>

    <button type="submit" name="kayit">Kayıt Ol</button>
</form>

</body>
</html>