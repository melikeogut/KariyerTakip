
<?php
session_start();
require_once "config/config.php";

if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}

$id = $_GET["id"] ?? 0;
$kullanici_id = $_SESSION["kullanici_id"];

$sorgu = $baglanti->prepare(
    "SELECT * FROM basvurular WHERE id = ? AND kullanici_id = ?"
);
$sorgu->execute([$id, $kullanici_id]);
$basvuru = $sorgu->fetch(PDO::FETCH_ASSOC);

if (!$basvuru) {
    die("Başvuru bulunamadı.");
}

$basarili = false;

if (isset($_POST["guncelle"])) {
    $durum = $_POST["durum"];

    $guncelle = $baglanti->prepare(
        "UPDATE basvurular SET durum = ? WHERE id = ? AND kullanici_id = ?"
    );
    $guncelle->execute([$durum, $id, $kullanici_id]);

    $basvuru["durum"] = $durum;
    $basarili = true;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Başvuru Güncelle - Kariyer Takip</title>
    <link rel="stylesheet" href="/kariyertakip/assets/css/style.css?v=7">
</head>
<body>

<div class="ust-kutu">
    <div class="canta">💼</div>
    <div class="baslik">
        <h1>Kariyer Takip</h1>
        <p>İş başvurularını kolayca takip et</p>
    </div>
</div>

<div class="sayfa">

    <div class="menu">
        <a href="index.php">⌂ Ana Sayfa</a>
        <a href="basvuru_ekle.php">＋ Başvuru Ekle</a>
        <a href="basvurularim.php">▤ Başvurularım</a>
        <a href="cikis.php">⇥ Çıkış Yap</a>
    </div>

    <div class="icerik">

        <h2>Başvuru Durumunu Güncelle</h2>

        <form method="POST">

            <label>Yeni Durum:</label><br><br>

            <select name="durum">
                <option value="Başvuruldu" <?php if ($basvuru["durum"] == "Başvuruldu") echo "selected"; ?>>Başvuruldu</option>
                <option value="Değerlendiriliyor" <?php if ($basvuru["durum"] == "Değerlendiriliyor") echo "selected"; ?>>Değerlendiriliyor</option>
                <option value="Mülakat" <?php if ($basvuru["durum"] == "Mülakat") echo "selected"; ?>>Mülakat</option>
                <option value="Kabul edildi" <?php if ($basvuru["durum"] == "Kabul edildi") echo "selected"; ?>>Kabul edildi</option>
                <option value="Reddedildi" <?php if ($basvuru["durum"] == "Reddedildi") echo "selected"; ?>>Reddedildi</option>
            </select>

            <br><br>

            <button type="submit" name="guncelle">Güncelle</button>

        </form>

        <?php if ($basarili): ?>
            <div class="guncelle-mesaji">
                ✓ Başvuru durumu güncellendi!
            </div>

            <a href="basvurularim.php" class="giris-butonu">
                Başvurularıma Dön
            </a>
        <?php endif; ?>

    </div>

</div>

</body>
</html>
