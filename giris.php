<?php
session_start();
require_once "config/config.php";

if (isset($_POST["giris"])) {

    $email = $_POST["email"];
    $sifre = $_POST["sifre"];

    $sorgu = $baglanti->prepare(
        "SELECT * FROM kullanicilar WHERE email = ?"
    );

    $sorgu->execute([$email]);

    $kullanici = $sorgu->fetch(PDO::FETCH_ASSOC);

    if ($kullanici && password_verify($sifre, $kullanici["sifre"])) {

        $_SESSION["kullanici_id"] = $kullanici["id"];
        $_SESSION["ad_soyad"] = $kullanici["ad_soyad"];
    
        header("Location: index.php");
        exit;
    }else {
        echo "E-posta veya şifre hatalı!";
    }
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>KariyerTakip - Giriş</title>
    <link rel="stylesheet" href="/kariyertakip/assets/css/style.css?v=7">
</head>
<body>

<h2>KariyerTakip - Kullanıcı Girişi</h2>

<form method = "POST">
    <label>E-posta:</label><br>
    <input type ="email" name="email" required><br><br>

    <label>Şifre:</label><br>
    <input type="password" name="sifre" required><br><br>
    <button type="submit" name="giris">Giriş yap</button>
</form> 
</body>
</html>