<?php
session_start();

if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KariyerTakip</title>
    <link rel="stylesheet" href="/kariyertakip/assets/css/style.css?v=4">
</head>

<body>

    <!-- ÜST BAŞLIK -->
    <div class="ust-kutu">
        <div class="canta">💼</div>

        <div class="baslik">
            <h1>Kariyer Takip</h1>
            <p>İş başvurularını kolayca takip et</p>
        </div>
    </div>

    <!-- ANA SAYFA -->
    <div class="sayfa">

        <!-- SOL MENÜ -->
        <div class="menu">

            <a href="index.php">⌂ Ana Sayfa</a>

            <a href="basvuru_ekle.php">＋ Başvuru Ekle</a>

            <a href="basvurularim.php">▤ Başvurularım</a>

            <a href="/kariyertakip/cikis_yap.php">⇥ Çıkış Yap</a>

        </div>

        <!-- İÇERİK ALANI -->
        <div class="icerik">

            <h1>
                Hoş geldin,
                <?= htmlspecialchars($_SESSION["ad_soyad"] ?? "Ziyaretçi") ?>!
            </h1>

            <p>
                Kariyerini ve iş başvurularını kolayca takip et.
            </p>

            <hr>

            <h2>★ KariyerTakip Paneli</h2>

            <p>
                Başvurularını yönetmeye başlayabilirsin.
            </p>

        </div>

    </div>

</body>
</html>
