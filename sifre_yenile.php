<?php
require_once "config/config.php";

if (isset($_POST["yenile"])) {
    $email = $_POST["email"];
    $yeni_sifre = password_hash($_POST["sifre"], PASSWORD_DEFAULT);

    $sorgu = $baglanti->prepare(
        "UPDATE kullanicilar SET sifre = ? WHERE email = ?"
    );

    $sorgu->execute([$yeni_sifre, $email]);

    if ($sorgu->rowCount() > 0) {
        echo "Şifren başarıyla yenilendi!";
    } else {
        echo "E-posta bulunamadı veya yeni şifre aynı.";
    }
}
?>

<h2>Şifre Yenile</h2>

<form method="POST">
    <label>E-posta:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Yeni Şifre:</label><br>
    <input type="password" name="sifre" required minlength="6"><br><br>

    <button type="submit" name="yenile">Şifreyi Yenile</button>
</form>