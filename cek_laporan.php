<?php
session_start();
include 'connect.php';

$hasil = null;
$kodeDicari = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kodeDicari = trim($_POST['kode_laporan']);

    // Coba cari di tabel kli_anak
    $sql = "SELECT *, 'anak' AS sumber FROM kli_anak WHERE no_reg = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $kodeDicari);
    $stmt->execute();
    $result = $stmt->get_result();
    $hasil = $result->fetch_assoc();

    // Jika tidak ditemukan, coba cari di tabel kli_perempuan
    if (!$hasil) {
        $sql = "SELECT *, 'perempuan' AS sumber FROM kli_perempuan WHERE no_reg = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $kodeDicari);
        $stmt->execute();
        $result = $stmt->get_result();
        $hasil = $result->fetch_assoc();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Layanan Pengaduan P3A - Perlindungan Perempuan dan Anak</title>
    <link rel="icon" href="./dist/image/logo.png">
    <link rel="stylesheet" href="./dist/css/home.css">
    <link rel="stylesheet" href="./dist/css/pengaduan.css">
    <link rel="stylesheet" href="./dist/css/kontak.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
<nav class="d-flex justify-content-between align-items-center p-3 bg-primary">
    <div class="nav-brand d-flex align-items-center">
        <img src="dist/image/logo.png" alt="Logo P3A" class="header-logo me-2">
        <div class="header-text">
            <h2 class="m-0" style="font-size: 1.25rem;">SISTEM INFORMASI PENGADUAN P3A</h2>
            <p class="m-0" style="font-size: 0.875rem;">Pemberdayaan Perempuan dan Perlindungan Anak</p>
        </div>
    </div>
    <ul class="nav">
        <li class="nav-item"><a class="nav-link text-white" href="index.php">Beranda</a></li>
        <li class="nav-item dropdown text-white">
            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
                Pengaduan
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="form_klien_anak.php">Kekerasan Anak</a></li>
                <li><a class="dropdown-item" href="form_klien_perempuan.php">Kekerasan Perempuan</a></li>
            </ul>
        </li>
        <li class="nav-item"><a class="nav-link text-white" href="diska.php">Pengajuan Diska</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="kontak.php">Kontak</a></li>
    </ul>
</nav>

<!-- Konten Utama -->
<div class="container">
    <h2>Status Laporan</h2>
    <form method="POST">
        <input type="text" name="kode_laporan" placeholder="Masukkan Kode Laporan" required value="<?= htmlspecialchars($kodeDicari) ?>">
        <button type="submit">Cari</button>
    </form>

    <?php if ($hasil): ?>
        <hr>
        <h3>Detail Laporan</h3>
        <table>
            <tr><th>Kode Laporan</th><td><?= htmlspecialchars($hasil['no_reg']) ?></td></tr>
            <tr><th>Nama Korban</th><td><?= htmlspecialchars($hasil['nama_lengkap_korban']) ?></td></tr>
            <tr><th>Tanggal Lapor</th><td><?= htmlspecialchars($hasil['tanggal']) ?></td></tr>
            <tr><th>Status Laporan</th><td>
                
                
    <?php
        $status = strtolower($hasil['status']);
        $badgeClass = 'secondary';
        if ($status === 'proses') {
            $badgeClass = 'warning';
        } elseif ($status === 'terima' || $status === 'setuju') {
            $badgeClass = 'success';
        } elseif ($status === 'tolak' || $status === 'ditolak') {
            $badgeClass = 'danger';
        }
    ?>
    <span class="badge bg-<?= $badgeClass ?>">
        <?= htmlspecialchars(ucfirst($status)) ?>
    </span>
    <?php if ($status !== 'setuju' && $status !== 'terima'): ?>
        <br><small style="color: gray;">(Cetak hanya tersedia jika status laporan disetujui)</small>
    <?php endif; ?>
</td></tr>

        </table>
    

        <?php if (strtolower($hasil['status']) === 'terima'): ?>
            <form method="GET" action="<?= $hasil['sumber'] === 'anak' ? 'cetak_laporan_anak.php' : 'cetak_laporan_perempuan.php' ?>" target="_blank">
                <input type="hidden" name="no_reg" value="<?= htmlspecialchars($hasil['no_reg']) ?>">
                <button type="submit" class="print-btn">Cetak</button>
            </form>
        <?php endif; ?>

    <?php elseif ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
        <p class="not-found">Kode laporan tidak ditemukan.</p>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="footer-modern text-white pt-5 pb-4">
  <div class="container">
    <div class="row">
      <div class="col-md-3 mb-4 text-start">
        <h5>TENTANG KAMI</h5>
        <p>DP3AKB Bojonegoro berkomitmen untuk perlindungan perempuan dan anak melalui layanan pengaduan dan pendampingan.</p>
      </div>
      <div class="col-md-3 mb-4 text-start">
        <h5>MENU</h5>
        <ul class="list-unstyled">
          <li><a href="index.php">Beranda</a></li>
          <li class="dropdown dropend">
            <a href="#" class="dropdown-toggle text-white text-decoration-none" data-bs-toggle="dropdown">Pengaduan</a>
            <ul class="dropdown-menu dropdown-bg bg-dark border-0">
              <li><a class="dropdown-item text-white" href="form_klien_anak.php">Kekerasan Anak</a></li>
              <li><a class="dropdown-item text-white" href="form_klien_perempuan.php">Kekerasan Perempuan</a></li>
            </ul>
          </li>
          <li><a href="diska.php">Pengajuan Diska</a></li>
          <li><a href="kontak.php">Kontak</a></li>
          <li><a href="login.php">Admin</a></li>
        </ul>
      </div>
      <div class="col-md-3 mb-4 text-end">
        <h5>ALAMAT KANTOR</h5>
        <p class="mb-1">Kantor Induk : Jl. Patimura No.01, Sumbang, Kec. Bojonegoro, Kabupaten Bojonegoro Jawa Timur 62112</p>
        <p class="mb-1">Kantor Pengaduan : Jl. Mas Tumapel No.1a, Bojonegoro, Kepatihan Kec. Bojonegoro, Kabupaten Bojonegoro Jawa Timur 62112</p>
      </div>
      <div class="col-md-3 mb-4 text-end">
        <h5>JAM OPERASIONAL</h5>
        <p>Senin - Kamis: 08.00 - 16.00 WIB<br>Jumat: 08.00 - 16.00 WIB</p>
      </div>
    </div>
    <div class="my-4"></div>
    <hr class="bg-light" />

    <!-- Bootstrap CSS dan Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <div class="text-center mb-3">
      <a href="https://wa.me/6282229407545" target="_blank" class="social-icon" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
      <a href="https://dp3akb.bojonegorokab.go.id" target="_blank" class="social-icon" title="Website"><i class="bi bi-globe2"></i></a>
      <a href="https://www.instagram.com/dinasp3akb_bjn/" target="_blank" class="social-icon" title="Instagram"><i class="bi bi-instagram"></i></a>
    </div>
    <hr class="bg-light" />
    <div class="d-flex justify-content-between flex-wrap small">
      <div class="text-start">&copy; 2025 P3A - Pemberdayaan Perempuan dan Perlindungan Anak</div>
      <div class="text-end">Support by: <a href="https://ti.unugiri.ac.id/" class="text-white text-decoration-none" target="_blank">Teknik Informatika UNU Sunan Giri Bojonegoro</a></div>
    </div>
  </div>
</footer>

<!-- Script & Style -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
    input[type="text"] {
        padding: 8px;
        width: 80%;
        margin-right: 10px;
    }
    button, .print-btn {
        padding: 8px 16px;
        background-color: #1976d2;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }
    .print-btn {
        background-color: #2e7d32;
        margin-top: 20px;
    }
    table {
        width: 100%;
        margin-top: 20px;
    }
    th, td {
        text-align: left;
        padding: 6px 0;
    }
    .not-found {
        color: red;
    }
    .footer-modern {
        background-color: #2c3e50;
    }
    .footer-modern h5 {
        font-weight: bold;
        margin-bottom: 1rem;
    }
    .footer-modern p,
    .footer-modern a {
        color: #ffffffcc;
        font-size: 14px;
    }
    .footer-modern a:hover {
        color: #0d6efd;
        text-decoration: none;
    }
    .social-icon {
        display: inline-block;
        margin: 0 8px;
        font-size: 20px;
        color: white;
        width: 40px;
        height: 40px;
        line-height: 40px;
        border-radius: 50%;
        background-color: #0d6efd;
        text-align: center;
        transition: 0.3s;
    }
    .social-icon:hover {
        background-color: white;
        color: #0d6efd;
    }
    .dropdown-bg {
        background-color: #2c3e50;
    }
    .dropdown-item:hover {
        background-color: #0d6efd;
        color: white;
    }
    @media (max-width: 768px) {
        .footer-modern {
            text-align: center;
        }
        .footer-modern .text-start,
        .footer-modern .text-end {
            text-align: center !important;
        }
        .footer-modern .d-flex {
            flex-direction: column;
            align-items: center;
        }
    }
</style>
</body>
</html>
