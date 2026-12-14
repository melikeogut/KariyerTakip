
<?php
session_start();
require_once "config/config.php";

if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}

$id = $_GET["id"] ?? 0;
$kullanici_id = $_SESSION["kullanici_id"];

$mesaj = "";
$basarili = false;

if ($id > 0) {

    $sorgu = $baglanti->prepare(
        "DELETE FROM basvurular WHERE id = ? AND kullanici_id = ?"
    );

    $sorgu->execute([$id, $kullanici_id]);

    if ($sorgu->rowCount() > 0) {
        $mesaj = "Başvuru başarıyla silindi!";
        $basarili = true;
    } else {
        $mesaj = "Başvuru bulunamadı.";
    }

} else {
    $mesaj = "Geçersiz başvuru numarası.";
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Başvuru Sil - KariyerTakip</title>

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

    <!-- SAYFA -->
    <div class="sayfa">

        <!-- SOL MENÜ -->
        <div class="menu">

            <a href="index.php">⌂ Ana Sayfa</a>

            <a href="basvuru_ekle.php">＋ Başvuru Ekle</a>

            <a href="basvurularim.php">▤ Başvurularım</a>

            <a href="cikis.php">⇥ Çıkış Yap</a>

        </div>

        <!-- İÇERİK -->
        <div class="icerik cikis-icerik">

            <div class="cikis-simge">
                <?php echo $basarili ? "✓" : "!"; ?>
            </div>

            <h1>
                <?php echo $basarili ? "Başvuru Silindi!" : "İşlem Tamamlanamadı"; ?>
            </h1>

                      <a href="basvurularim.php" class="giris-butonu">
                Başvurularıma Dön
            </a>

        </div>

    </div>

</body>
</html>
