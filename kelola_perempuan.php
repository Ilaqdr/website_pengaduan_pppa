<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include 'connect.php';

$sql = "SELECT * FROM kli_perempuan ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Laporan Perempuan - Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #2c3e50;
            padding: 15px 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .container {
            padding: 30px;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .logout-button {
            background-color: #e74c3c;
            color: white;
            padding: 8px 14px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
        }

        .logout-button:hover {
            background-color: #c0392b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #3498db;
            color: white;
            text-align: left;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .button {
            padding: 6px 12px;
            background-color: #2ecc71;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-right: 5px;
        }

        .button:hover {
            background-color: #27ae60;
        }

        .button.delete {
            background-color:rgb(227, 159, 51);
        }

        .button.delete:hover {
            background-color:rgb(221, 234, 47);
        }

        .button.detail {
            background-color: #3498db;
        }
        .button.detail:hover {
            background-color: #2980b9;
        }

        .button.setujui {
            background-color: #2ecc71;
        }
        .button.setujui:hover {
            background-color: #27ae60;
        }


        .actions {
            display: flex;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #888;
        }
    </style>
</head>
<body>
    <!-- <div class="navbar">
        <div><strong>Admin Panel</strong> - Kelola Laporan perempuan</div>
        <a href="logout.php" class="logout-button">Logout</a>
    </div> -->

    <div class="container">
        <h2>Data Laporan Perempuan</h2>

        <table>
            <thead>
                <tr>
                    <th>NO. Reg</th>
                    <th>Tanggal Laporan</th>
                    <th>Nama korban</th>
                    <th>Jenis Kelamin</th>
                    <th>Kronologi</th>
                    <th>Alamat Korban</th>
                    <th>Dimana Kejadiannya</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['no_reg']) ?></td>
                            <td><?= htmlspecialchars($row['tanggal']) ?></td>
                            <td><?= htmlspecialchars($row['nama_lengkap_korban']) ?></td>
                            <td><?= htmlspecialchars($row['jenis_kelamin_korban']) ?></td>
                            <td><?= htmlspecialchars($row['kronologi_apa']) ?></td>
                            <td><?= htmlspecialchars($row['alamat_korban']) ?></td>
                            <td><?= htmlspecialchars($row['kronologi_dimana']) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td class="actions">
                                <a class="button detail" target="_blank" href="cetak_laporan_perempuan.php?no_reg=<?= $row['no_reg'] ?>">Detail</a>
                                <a class="button setujui" href="setuju_perempuan.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menyetujui?')">Setujui</a>
                                <a class="button delete" href="tolak_perempuan.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menolak?')">Tolak</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="no-data">Tidak ada data laporan perempuan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
