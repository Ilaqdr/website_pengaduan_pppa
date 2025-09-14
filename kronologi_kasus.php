<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kronologi Kasus</title>
    <link rel="stylesheet" href="kronologi.css">
</head>
<body>

<div class="container">
    <h3 class="rahasia">RAHASIA</h3>
    <h2 class="judul">KRONOLOGI KASUS</h2>

    <div class="section">
        <h4>IDENTITAS PELAPOR</h4>
        <p>Nama : <?= $_POST['pelapor_nama'] ?? '' ?></p>
        <p>NIK : <?= $_POST['nik'] ?? '' ?></p>
        <p>Alamat : <?= $_POST['pelaku_alamat'] ?? '' ?></p>
        <p>Pekerjaan : <?= $_POST['pelapor_pekerjaan'] ?? '' ?></p>
        <p>Hubungan dengan korban : <?= $_POST['pelapor_hubungan'] ?? '' ?></p>
        <p>No. Telp : <?= $_POST['pelapor_hp'] ?? '' ?></p>
    </div>

    <div class="section">
        <h4>IDENTITAS KORBAN</h4>
        <p>Nama : <?= $_POST['nama_lengkap'] ?? '' ?></p>
        <p>Tempat, Tanggal Lahir : <?= $_POST['ttl'] ?? '' ?></p>
        <p>Alamat : <?= $_POST['alamat_lengkap'] ?? '' ?></p>
        <p>Pendidikan : <?= $_POST['pendidikan'] ?? '' ?></p>
    </div>

    <div class="section">
        <h4>IDENTITAS TERLAPOR</h4>
        <p>Nama : <?= $_POST['pelaku_nama'] ?? '' ?></p>
        <p>Tempat, Tanggal Lahir : <?= $_POST['pelaku_ttl'] ?? '' ?></p>
        <p>Alamat : <?= $_POST['pelaku_alamat'] ?? '' ?></p>
        <p>No. Telp : <?= $_POST['pelaku_hp'] ?? '' ?></p>
    </div>

    <div class="section">
        <h4>KRONOLOGI KASUS :</h4>
        <div class="box">
            <p><strong>- Siapa (Pelaku, Korban, Usia)</strong> :</p>
            <p><?= nl2br($_POST['kronologi_siapa'] ?? '') ?></p>

            <p><strong>- Apa yang Terjadi</strong> :</p>
            <p><?= nl2br($_POST['kronologi_apa'] ?? '') ?></p>

            <p><strong>- Kenapa Terjadi</strong> :</p>
            <p><?= nl2br($_POST['kronologi_kenapa'] ?? '') ?></p>
        </div>
    </div>
</div>

</body>
</html>
