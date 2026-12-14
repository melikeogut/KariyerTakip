
<?php
session_start();
require_once "config/config.php";

if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}

$mesaj = "";

if (isset($_POST["kaydet"])) {

    $sirket = $_POST["sirket_adi"];
    $pozisyon = $_POST["pozisyon"];
    $tarih = $_POST["basvuru_tarihi"];
    $aciklama = $_POST["aciklama"];

    $kullanici_id = $_SESSION["kullanici_id"];

    $sorgu = $baglanti->prepare(
        "INSERT INTO basvurular
        (kullanici_id, sirket_adi, pozisyon, basvuru_tarihi, aciklama)
        VALUES (?, ?, ?, ?, ?)"
    );

    $sorgu->execute([
        $kullanici_id,
        $sirket,
        $pozisyon,
        $tarih,
        $aciklama
    ]);

    $mesaj = "Başvuru başarıyla kaydedildi!";
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Başvuru Ekle - KariyerTakip</title>

    <link rel="stylesheet" href="/kariyertakip/assets/css/style.css?v=7">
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
        <div class="menu menu-ekle">

            <a href="index.php">⌂ Ana Sayfa</a>

            <a href="basvuru_ekle.php">＋ Başvuru Ekle</a>

            <a href="basvurularim.php">▤ Başvurularım</a>

            <a href="cikis.php">⇥ Çıkış Yap</a>

        </div>

        <!-- İÇERİK -->
        <div class="icerik">

            <h1 style="margin-top: -10px;">
                Yeni Başvuru Ekle
            </h1>

            <hr>

            <form method="POST">

                <label>Şirket Adı:</label><br>
                <input type="text" name="sirket_adi" required>

                <br><br>

                <label>Pozisyon:</label><br>
                <input type="text" name="pozisyon" required>

                <br><br>

                <label>Başvuru Tarihi:</label><br>
                <input type="date" name="basvuru_tarihi" required>

                <br><br>

                <label>Açıklama:</label><br>
                <textarea name="aciklama"></textarea>

                <br><br>

                <button type="submit" name="kaydet" class="kaydet-butonu">
                      Başvuruyu Kaydet
                </button>
            </form>

            <!-- BAŞARI MESAJI -->
            <?php if ($mesaj != "") { ?>

                <div class="basari-mesaji">
                    ✓ <?php echo htmlspecialchars($mesaj); ?>
                </div>

            <?php } ?>

        </div>
    </div>

</body>
</html>
