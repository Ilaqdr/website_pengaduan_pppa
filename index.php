<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Layanan Pengaduan P3A - Perlindungan Perempuan dan Anak</title>
    <link rel="icon" href="./dist/image/logo.png">
    <link rel="stylesheet" href="dist/css/home.css">
    <!-- Bootstrap 5 CSS -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<body>
    <!-- Navbar -->
    <nav class="d-flex justify-content-between align-items-center p-3 bg-primary">
        <div class="nav-brand d-flex align-items-center">
            <img src="dist/image/logo.png" alt="Logo P3A" class="header-logo me-2">
            <div class="header-text">
                <h2 class="m-0" style="font-size: 1.25rem;">SISTEM INFORMASI PENGADUAN PPA</h2>
                <p class="m-0" style="font-size: 0.875rem;">Dinas Pemberdayaan Perempuan, Perlindungan Anak Dan Keluarga Berencana</p>
            </div>
        </div>
        <ul class="nav">
            <li class="nav-item"><a class="nav-link text-white" href="index.php">Beranda</a></li>

            <!-- Dropdown Pengaduan -->
            <li class="nav-item dropdown text-white">
                <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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

    <!-- Hero Section -->
    <section class="hero text-center py-5 bg-primary text-white">
        <h2>Laporkan Sekarang!</h2>
        <p>Kami siap membantu Anda melalui proses pengaduan dan pendampingan.</p>
        <button class="btn btn-light mt-3" data-bs-toggle="modal" data-bs-target="#laporModal">LAPOR SEKARANG</button>
    </section>

    <!-- Fitur Utama -->
    <section class="features d-flex justify-content-around text-center py-5">
        <div class="feature-card">
            <img src="dist/image/konseling.png" alt="Konseling Icon">
            <h3>Konseling</h3>
            <p>Layanan konseling psikologis untuk korban kekerasan.</p>
        </div>
        <div class="feature-card">
            <img src="dist/image/medis.jpg" alt="Medis Icon">
            <h3>Bantuan Medis</h3>
            <p>Rujukan ke rumah sakit mitra untuk pemeriksaan kesehatan.</p>
        </div>
        <div class="feature-card">
            <img src="dist/image/hukum.png" alt="Hukum Icon">
            <h3>Pendampingan Hukum</h3>
            <p>Bantuan hukum dari pengacara berpengalaman.</p>
        </div>
    </section>

    <!-- Lacak Laporan -->
    <section style="text-align: center; padding: 2rem; background-color: #e8f0fe;">
        <h3>Lacak Status Laporan Anda</h3>
        <form action="cek_laporan.php" method="post">
        <input name="kode_laporan" type="text" placeholder="Masukkan ID Laporan" style="padding: 0.5rem; width: 300px; max-width: 100%;">
        <button style="padding: 0.5rem 1rem; background-color: #1a73e8; color: white; border: none; border-radius: 4px;">Cek Status</button>
    </section>

    <!-- Footer
    <footer class="text-center py-4 bg-light mt-5">
        <p>© 2023 P3A - Pemberdayaan Perempuan dan Perlindungan Anak</p>
        <p>Email: info@p3a.go.id | Hotline: 082229407545</p>
    </footer> -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Modal Lapor Sekarang -->
<div class="modal fade" id="laporModal" tabindex="-1" aria-labelledby="laporModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="laporModalLabel">Pilih Jenis Pengaduan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <p>Silakan pilih jenis pengaduan yang ingin Anda laporkan:</p>
        <div class="d-grid gap-2">
          <a href="form_klien_anak.php" class="btn btn-outline-primary">Lapor Kekerasan Anak</a>
          <a href="form_klien_perempuan.php" class="btn btn-outline-danger">Lapor Kekerasan Perempuan</a>
        </div>
      </div>
    </div>
  </div>
</div>

    <!-- Footer -->
<footer class="footer-modern text-white pt-5 pb-4">
  <div class="container">
    <div class="row">
      <!-- Tentang Kami -->
      <div class="col-md-3 mb-4 text-start">
        <h5>TENTANG KAMI</h5>
        <p>DP3AKB Bojonegoro berkomitmen untuk perlindungan perempuan dan anak melalui layanan pengaduan dan pendampingan.</p>
      </div>

      <!-- Navigasi -->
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

      <!-- Alamat -->
      <div class="col-md-3 mb-4 text-end">
        <h5>ALAMAT KANTOR</h5>
        <p class="mb-1">Kantor Induk : Jl. Patimura No.01, Sumbang, Kec. Bojonegoro, Kabupaten Bojonegoro Jawa Timur 62112</p>
        <p class="mb-1">Kantor Pengaduan : Jl. Mas Tumapel No.1a, Bojonegoro, Kepatihan Kec. Bojonegoro, Kabupaten Bojonegoro Jawa Timur 62112</p>
      </div>

      <!-- Jam Operasional -->
      <div class="col-md-3 mb-4 text-end">
        <h5>JAM OPERASIONAL</h5>
        <p class="mb-1">Senin - Kamis: 08.00 - 16.00 WIB</p>
        <p class="mb-0">Jumat: 08.00 - 16.00 WIB</p>
      </div>
    </div>

    <!-- Spacer -->
    <div class="my-4"></div>
    <hr class="bg-light" />
<!-- Bootstrap CSS dan Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Logo Sosial Media Tengah -->
    <div class="text-center mb-3">
      <a href="https://wa.me/6282229407545" target="_blank" class="social-icon" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
      <a href="https://dp3akb.bojonegorokab.go.id" target="_blank" class="social-icon" title="Website"><i class="bi bi-globe2"></i></a>
      <a href="https://www.instagram.com/dinasp3akb_bjn/" target="_blank" class="social-icon" title="Instagram"><i class="bi bi-instagram"></i></a>
    </div>

    <hr class="bg-light" />

    <!-- Copyright dan Support -->
    <div class="d-flex justify-content-between flex-wrap small">
      <div class="text-start">
        &copy; 2025 P3A - Pemberdayaan Perempuan dan Perlindungan Anak
      </div>
      <div class="text-end">
        Support by: <a href="https://ti.unugiri.ac.id/" class="text-white text-decoration-none " target="_blank">Teknik Informatika UNU Sunan Giri Bojonegoro</a>
      </div>
    </div>
  </div>
</footer>

<!-- CSS -->
<style>
  .modal-body .btn {
    font-weight: bold;
    padding: 0.75rem;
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
.dropdown-bg{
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