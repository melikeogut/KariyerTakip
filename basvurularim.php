
<?php
session_start();
require_once "config/config.php";

if (!isset($_SESSION["kullanici_id"])) {
    header("Location: giris.php");
    exit;
}

$sorgu = $baglanti->prepare(
    "SELECT * FROM basvurular WHERE kullanici_id = ?"
);

$sorgu->execute([$_SESSION["kullanici_id"]]);

$basvurular = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Başvurularım - KariyerTakip</title>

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

    <!-- SAYFA DÜZENİ -->
    <div class="sayfa">

        <!-- SOL MENÜ -->
        <div class="menu menu-basvurular">

            <a href="index.php">⌂ Ana Sayfa</a>

            <a href="basvuru_ekle.php">＋ Başvuru Ekle</a>

            <a href="basvurularim.php">▤ Başvurularım</a>

            <a href="cikis.php">⇥ Çıkış Yap</a>

        </div>

        <!-- İÇERİK -->
        <div class="icerik">

            <h1>Başvurularım</h1>

            <hr>

            <table border="1" cellpadding="10" cellspacing="0" width="100%">

                <tr>
                    <th>Şirket</th>
                    <th>Pozisyon</th>
                    <th>Başvuru Tarihi</th>
                    <th>Durum</th>
                    <th>Açıklama</th>
                    <th>İşlem</th>
                </tr>

                <?php foreach ($basvurular as $basvuru): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($basvuru["sirket_adi"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($basvuru["pozisyon"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($basvuru["basvuru_tarihi"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($basvuru["durum"] ?? "") ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($basvuru["aciklama"] ?? "") ?>
                    </td>

                    <td>

                        <a href="basvuru_guncelle.php?id=<?= $basvuru['id'] ?>">
                            Durumu Güncelle
                        </a>

                        <br><br>

                        <a href="#"
                           class="sil-butonu"
                           data-url="basvuru_sil.php?id=<?= $basvuru['id'] ?>">
                            Başvuruyu Sil
                        </a>

                    </td>

                </tr>

                <?php endforeach; ?>

                <?php if (count($basvurular) == 0): ?>

                <tr>
                    <td colspan="6">Henüz başvuru eklemediniz.</td>
                </tr>

                <?php endif; ?>

            </table>

            <!-- SİLME ONAY PENCERESİ -->
            <div id="silOnay" class="sil-pencere">

                <div class="sil-kutu">

                    <div class="sil-simge">!</div>

                    <h2>Başvuruyu Sil</h2>

                    <p>Bu başvuruyu silmek istediğinizden emin misiniz?</p>

                    <div class="sil-islemler">

                        <button type="button" id="evetSil">
                            Evet, Sil
                        </button>

                        <button type="button" id="vazgec">
                            Vazgeç
                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- ONAY PENCERESİ JAVASCRIPT -->
    <script>

        let silinecekAdres = "";

        document.querySelectorAll(".sil-butonu").forEach(function(buton) {

            buton.addEventListener("click", function(e) {

                e.preventDefault();

                silinecekAdres = this.dataset.url;

                document.getElementById("silOnay").style.display = "flex";

            });

        });

        document.getElementById("vazgec").addEventListener("click", function() {

            document.getElementById("silOnay").style.display = "none";

        });

        document.getElementById("evetSil").addEventListener("click", function() {

            if (silinecekAdres !== "") {

                window.location.href = silinecekAdres;

            }

        });

    </script>

</body>
</html>
