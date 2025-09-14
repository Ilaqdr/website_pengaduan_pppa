<?php
// Mulai session jika dibutuhkan untuk menampilkan data dari session sebelumnya
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Berhasil Dikirim</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f7ff;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 100px auto;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 30px;
            text-align: center;
        }
        h1 {
            color: #2e7d32;
        }
        p {
            font-size: 16px;
            color: #333;
        }
        .btn {
            margin-top: 20px;
            display: inline-block;
            padding: 10px 20px;
            background-color: #1976d2;
            color: #fff;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #115293;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Terima Kasih!</h1>
        <p>Laporan Anda telah berhasil dikirim.</p>
        <p>Petugas kami akan segera menindaklanjuti laporan ini.</p>

        <?php if (isset($_SESSION['kode_laporan'])): ?>
            <p><strong>Kode Laporan Anda:</strong> <?php echo htmlspecialchars($_SESSION['kode_laporan']); ?></p>
        <?php endif; ?>

        <a href="cek_laporan.php" class="btn">Periksa Status Laporan Anda</a>
    </div>
</body>
</html>
