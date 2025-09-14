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
    <!-- Bootstrap 5 CSS -->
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

    <!-- Konten Utama -->
    <div class="container">
        <div class="page-header">
            <h2>Hubungi Kami</h2>
        </div>

        <!-- Kontak Darurat -->
        <div class="emergency-contact">
            <h4><i class="fas fa-exclamation-triangle"></i> KONTAK DARURAT</h4>
            <p>Jika Anda atau seseorang yang Anda kenal dalam situasi darurat, segera hubungi:</p>
            <p><strong>Hotline P3A:</strong> 082229407545</p>
        </div>

            <!-- Informasi Kontak -->
            <div class="contact-info">
                <h3>Kontak Kami</h3>
                
                <div class="info-item">
                    <i class="fas fa-phone-alt"></i>
                    <div class="info-content">
                        <h4>Telepon</h4>
                        <p>082229407545</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div class="info-content">
                        <h4>Email</h4>
                        <p>dp3akb@bojonegorokab.go.id</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div class="info-content">
                        <h4>Alamat Kantor</h4>
                         <p class="mb-1">Kantor Induk :Jl. Patimura No.01, Sumbang, Kec. Bojonegoro, Kabupaten Bojonegoro, Jawa Timur 62115</p>
        <p class="mb-1">Kantor Pengaduan PPPA :Jl. Mas Tumapel No.1a, Bojonegoro, Kepatihan</p>
                        <p>Kec. Bojonegoro, Kabupaten Bojonegoro, Jawa Timur 62112</p>
                    </div>
                </div>

                <div class="office-hours">
                    <h4>Jam Operasional</h4>
                    <table>
                        <tr>
                            <th>Hari</th>
                            <th>Jam</th>
                        </tr>
                        <tr>
                            <td>Senin - Kamis</td>
                            <td>08.00 - 16.00 WIB</td>
                        </tr>
                        <tr>
                            <td>Jumat</td>
                            <td>08.00 - 16.00 WIB</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Peta Lokasi -->
        <div class="map-container">
            <h3>Lokasi Kantor Kami</h3>
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15835.155495846753!2d111.86318694812883!3d-7.150393632954835!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e77812017edb6fd%3A0xce4a95ca09de2cb0!2sPusat%20Pelayanan%20Perempuan%20dan%20Anak%20(P3A)%20Kab.%20Bojonegoro!5e0!3m2!1sid!2sid!4v1747203457998!5m2!1sid!2sid" 
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
                </iframe>

        </div>
    </div>

    <!-- Footer -->

    <script>
        // Validasi Form
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.');
            this.reset();
        });
    </script>
     <!-- Bootstrap 5 JS (wajib agar dropdown berfungsi) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Bootstrap CSS dan Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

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