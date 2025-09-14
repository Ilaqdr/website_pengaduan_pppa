<!DOCTYPE html>
<html lang="id-ID">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Layanan Pengaduan P3A - Perlindungan Perempuan dan Anak</title>
    <link rel="icon" href="./dist/image/logo.png">
    <link rel="stylesheet" href="./dist/css/home.css">
    <link rel="stylesheet" href="./dist/css/pengaduan.css">
    <link rel="stylesheet" href="./dist/css/data_orangtua.css">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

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
     <!-- Kelengkapan Berkas -->
    <div class="berkas-wrapper">
        <div class="berkas-container">
            <h2><strong>KELENGKAPAN BERKAS PERSYARATAN PENGADUAN KASUS</strong></h2>
            <p class="sub-title">DINAS PEMBERDAYAAN PEREMPUAN, PERLINDUNGAN ANAK DAN KELUARGA BERENCANA<br>KABUPATEN BOJONEGORO</p>
            <ol class="berkas-list">
                <li>Fotokopi KTP (Pengadu dan Teradu)</li>
                <li>Fotokopi KK (Pengadu dan Teradu)</li>
                <li>Fotokopi Akta Kelahiran (Pengadu dan Teradu)</li>
                <li>Fotokopi Surat Nikah (Pengadu dan Teradu)</li>
                <li>Fotokopi Akta Cerai (Pengadu dan Teradu)</li>
                <li>Fotokopi Surat Keterangan Kematian (Pengadu dan Teradu)</li>
                <li>Materai sebanyak 3 lembar</li>
            </ol>
        </div>
    </div>

    <div class="form-container">
        <form action="form_print_perempuan.php" class="form-container" method="post">
            <h2>DATA KLIEN PEREMPUAN</h2>

            <!-- Bagian I: Ringkasan Pelaporan dan Registrasi -->
            <fieldset>
                <legend>I. Ringkasan Pelaporan dan Registrasi</legend>

                <div class="form-group">
                    <label>No. Registrasi / KTP:</label>
                    <input type="text" name="no_reg" placeholder="NIK...">
                </div>
                <div class="form-group">
                    <label>Hari :</label>
                    <div class="inline-group">
                        <!-- Dropdown Hari -->
                        <select name="hari" class="form-control" required>
                            <option value="">Pilih Hari</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                        <!-- Input Tanggal -->
                        <label>Tanggal :</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Tempat:</label>
                    <input type="text" name="tempat" placeholder="P3A Kabupaten Bojonegoro">
                </div>

                <div class="form-group">
                    <label>Waktu Lapor:</label>
                    <input type="time" id="waktu" name="waktu" step="1">
                </div>

                <div class="form-group">
                    <label for="sumber">Sumber:</label>
                    <select id="sumber_lapor" name="sumber_lapor" class="form-control">
                        <option value="">-- Pilih Sumber --</option>
                        <option value="Pengaduan Langsung">Pengaduan Langsung</option>
                        <option value="Website">Website</option>
                        <option value="Penjangkauan">Penjangkauan</option>
                        <option value="Rujukan">Rujukan</option>
                    </select>

                    <div id="rujukan-dari-group" style="margin-top: 10px; display: none;">
                        <label for="rujukan_dari">Rujukan dari:</label>
                        <input type="text" name="rujukan_dari" id="rujukan_dari" class="form-control" placeholder="Rujukan...">
                    </div>
                </div>
            </fieldset>

            <!-- Bagian II: Identitas Korban -->
            <fieldset>
                <legend>II. Identitas</legend>
                <h4>A. Data Korban</h4>

                <div class="form-group">
                    <label>Nama Lengkap:</label>
                    <input type="text" name="nama_lengkap_korban" placeholder="Nama Korban">
                </div>
                <div class="form-group">
                    <label>Nama Panggilan:</label>
                    <input type="text" name="nama_panggilan_korban" placeholder="Nama Panggilan">
                </div>
                <div class="form-group">
                    <label>Tempat, Tanggal Lahir:</label>
                    <input type="date" name="ttl_korban">
                </div>
                <div class="form-group">
                    <label>NIK</label>
                    <input type="text" name="nik_korban" placeholder="NIK">
                </div>
                <div class="form-group">
                    <label>Umur:</label>
                    <input type="text" name="umur_korban" placeholder="Umur">
                </div>
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin:</label>
                    <select id="jenis_kelamin" name="jenis_kelamin_korban" class="form-control">
                        <option value="">-- Jenis Kelamin --</option>
                        <option value="Laki-Laki">Laki-Laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Agama</label>
                    <input type="text" name="agama_korban" placeholder="Agama">
                </div>
                <div class="form-group">
                    <label for="status">Status:</label>
                    <select id="status" name="status_korban" class="form-control">
                        <option value="">-- Status  --</option>
                        <option value="lajang">Lajang</option>
                        <option value="kawin">Kawin</option>
                        <option value="janda">Janda</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="pendidikan">Pendidikan:</label>
                    <select id="pendidikan" name="pendidikan_korban" class="form-control">
                        <option value="">-- Status Pendidikan --</option>
                        <option value="sd">SD</option>
                        <option value="smp">SMP</option>
                        <option value="sma">SMA</option>
                        <option value="s1">S1</option>
                        <option value="s2">S2</option>
                        <option value="tidak bersekolah">Tidak Bersekolah</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Suku:</label>
                    <input type="text" name="suku_korban" placeholder="Suku">
                </div>
                <div class="form-group">
                    <label>Bahasa:</label>
                    <input type="text" name="bahasa_korban" placeholder="Bahasa">
                </div>
                <div class="form-group">
                    <label>No. HP / Telp:</label>
                    <input type="text" name="no_korban" placeholder="Nomer Aktif">
                </div>
                <div class="form-group">
                    <label>Alamat Lengkap:</label>
                    <textarea type="text" name="alamat_korban" class="textarea-luas" placeholder="Alamat Lengkap"></textarea>
                </div>
            </fieldset>

            <!-- Bagian B: Data Orang Tua -->
           <fieldset class="data-orangtua-fieldset">
                <legend>B. Data Orang Tua</legend>
                <table>
                    <tr>
                        <th></th>
                        <th>Ayah <br><small>(Kandung / Tiri / Angkat)</small></th>
                        <th>Ibu <br><small>(Kandung / Tiri / Angkat)</small></th>
                    </tr>
                    <tr>
                        <td>Nama :</td>
                        <td><input type="text" name="nama_ayah" class="data-orangtua-input" placeholder="Nama Ayah"></td>
                        <td><input type="text" name="nama_ibu" class="data-orangtua-input" placeholder="Nama Ibu"></td>
                    </tr>
                    <tr>
                        <td>Status :</td>
                        <td>
                            <select name="status_ayah" class="data-orangtua-input">
                                <option value="">-- Pilih Status --</option>
                                <option value="Kandung">Kandung</option>
                                <option value="Tiri">Tiri</option>
                                <option value="Angkat">Angkat</option>
                            </select>
                        </td>
                        <td>
                            <select name="status_ibu" class="data-orangtua-input">
                                <option value="">-- Pilih Status --</option>
                                <option value="Kandung">Kandung</option>
                                <option value="Tiri">Tiri</option>
                                <option value="Angkat">Angkat</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>NIK :</td>
                        <td><input type="text" name="nik_ayah" class="data-orangtua-input" placeholder="NIK Ayah"></td>
                        <td><input type="text" name="nik_ibu" class="data-orangtua-input" placeholder="NIK Ibu"></td>
                    </tr>
                    <tr>
                        <td>Usia :</td>
                        <td><input type="text" name="usia_ayah" class="data-orangtua-input" placeholder="Usia Ayah"></td>
                        <td><input type="text" name="usia_ibu" class="data-orangtua-input" placeholder="Usia Ibu"></td>
                    </tr>
                    <tr>
                        <td>Agama :</td>
                        <td><input type="text" name="agama_ayah" class="data-orangtua-input" placeholder="Agama Ayah"></td>
                        <td><input type="text" name="agama_ibu" class="data-orangtua-input" placeholder="Agama Ibu"></td>
                    </tr>
                    <tr>
                        <td>Pekerjaan :</td>
                        <td><input type="text" name="pekerjaan_ayah" class="data-orangtua-input" placeholder="Pekerjaan Ayah"></td>
                        <td><input type="text" name="pekerjaan_ibu" class="data-orangtua-input" placeholder="Pekerjaan Ibu"></td>
                    </tr>
                    <tr>
                        <td>No. Telp / HP :</td>
                        <td><input type="text" name="no_ayah" class="data-orangtua-input" placeholder="Nomer Aktif Ayah"></td>
                        <td><input type="text" name="no_ibu" class="data-orangtua-input" placeholder="Nomer Aktif Ibu"></td>
                    </tr>
                    <tr>
                        <td>Alamat :</td>
                        <td><input type="text" name="alamat_ayah" class="data-orangtua-input" placeholder="Alamat"></td>
                        <td><input type="text" name="alamat_ibu" class="data-orangtua-input" placeholder="Alamat"></td>
                    </tr>
                </table>
            </fieldset>




            <!-- Bagian C: Data Pelaku -->
            <fieldset>
                <legend>C. Data Pelaku</legend>
                <div class="form-group">
                    <label>Nama:</label>
                    <input type="text" name="nama_pelaku" placeholder="Nama Pelaku">
                </div>
                <div class="form-group"> 
                    <label>Nama Panggilan:</label>
                    <input type="text" name="nama_panggilan_pelaku" placeholder="Nama Panggilan">
                </div>
                <div class="form-group">
                    <label>Tempat, Tanggal Lahir:</label>
                    <input type="date" name="ttl_pelaku">
                </div>
                <div class="form-group">
                    <label>Usia:</label>
                    <input type="text" name="usia_pelaku" placeholder="Usia Pelaku">
                </div>
                <div class="form-group">
                    <label for="hub">Hubungan Dengan Korban:</label>
                    <select id="hub" name="hubungan_pelaku" class="form-control" onchange="toggleHubunganPelaku()">
                        <option value="">-- Pilih Hubungan --</option>
                        <option value="Istri">Istri</option>
                        <option value="Saudara">Saudara</option>
                        <option value="Teman">Teman</option>
                        <option value="hubpe">Lainnya</option>
                    </select>
                    <div id="hub-dari-group" style="margin-top: 10px; display: none;">
                        <label for="hubpe">Lainnya :</label>
                        <input type="text" name="hubpe" id="hubpe" class="form-control" placeholder="Lainnya...">
                    </div>
                </div>
                <div class="form-group">
                    <label>Pekerjaan:</label>
                    <input type="text" name="pekerjaan_pelaku" placeholder="Pekerjaan Pelaku">
                </div>
                <div class="form-group">
                    <label>Waktu Kekerasan:</label>
                    <input type="text" id="waktu" name="waktu_kekerasan_pelaku" placeholder="klik...">
                </div>
                <div class="form-group">
                    <label>Tempat Kekerasan:</label>
                    <input type="text" name="tempat_kekerasan_pelaku"  placeholder="Tempat Kekerasan">
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin:</label>
                    <select name="jenis_kelamin_pelaku">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="laki-laki">Laki-laki</option>
                        <option value="perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Agama:</label>
                    <input type="text" name="agama_pelaku" placeholder="Agama Pelaku">
                </div>
                <div class="form-group">
                    <label>Suku Bangsa:</label>
                    <input type="text" name="suku_pelaku" placeholder="Suku Pelaku">
                </div>
                <div class="form-group">
                    <label>No. HP / Telp:</label>
                    <input type="text" name="no_pelaku"  placeholder="Nomer Aktif Pelaku">
                </div>
                <div class="form-group">
                    <label>Alamat Lengkap:</label>
                    <input type="text" name="alamat_pelaku" placeholder="Alamat Lengkap">
                </div>
            </fieldset>

            <!-- Bagian D: Data Pelapor -->
            <fieldset>
                <legend>D. Data Pelapor</legend>
                <div class="form-group">
                    <label>Nama Lengkap:</label>
                    <input type="text" name="nama_pelapor" placeholder="Nama Pelapor">
                </div>
                <div class="form-group">
                    <label>Nama Panggilan:</label>
                    <input type="text" name="nama_panggilan_pelapor" placeholder="Nama Panggilan">
                </div>
                <div class="form-group">
                    <label>Tanggal, Tanggal Lahir:</label>
                    <input type="date" name="ttl_pelapor">
                </div>
                <div class="form-group">
                    <label>Pekerjaan / Profesi:</label>
                    <input type="text" name="pekerjaan_pelapor" placeholder="Pekerjaan Pelapor">
                </div>
                <div class="form-group">
                    <label for="hubp">Hubungan Dengan Korban:</label>
                    <select id="hubp" name="hubungan_pelapor" class="form-control" onchange="toggleHubunganPelapor()">
                        <option value="">-- Pilih Hubungan --</option>
                        <option value="Istri">Istri</option>
                        <option value="Saudara">Saudara</option>
                        <option value="Teman">Teman</option>
                        <option value="hubp">Lainnya</option>
                    </select>

                    <div id="hubp-dari-group" style="margin-top: 10px; display: none;">
                        <label for="hubp">Lainnya :</label>
                        <input type="text" name="hubp" id="hubp" class="form-control" placeholder="Lainnya...">
                    </div>
</div>
                <div class="form-group">
                    <label>Jenis Kelamin:</label>
                    <select name="jenis_kelamin_pelapor">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="laki-laki">Laki-laki</option>
                        <option value="perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Usia:</label>
                    <input type="text" name="usia_pelapor" placeholder="Usia Pelapor">
                </div>
                <div class="form-group">
                    <label>No. Telp / HP:</label>
                    <input type="text" name="no_pelapor" placeholder="Nomer Aktif Pelapor">
                </div>
                <div class="form-group">
                    <label>Alamat Lengkap:</label>
                    <input type="text" name="alamat_pelapor" placeholder="Alamat Lengkap Pelapor">
                </div>
            </fieldset>

            <!-- Bagian III: Ringkasan Keluhan -->
            <fieldset>
                <legend>III. Ringkasan Keluhan</legend>
                <div class="form-group">
                    <label>a. KDRT (fisik, psikis, seksual, penelantaran):</label>
                    <textarea name="kdrt_keterangan" class="textarea-luas" placeholder="Keterangan &#10; (Jika Tidak KDRT isi dengan -) "></textarea>

                </div>
                <div class="form-group">
                    <label>b. NON KDRT (fisik, psikis, seksual):</label>
                    <textarea name="non_kdrt_keterangan" class="textarea-luas" placeholder="Keterangan &#10; (Jika Tidak Non KDRT isi dengan -)"></textarea>
                </div>
                <div class="form-group">
                    <label>c. Lainnya:</label>
                    <textarea name="lainnya_keterangan" class="textarea-luas" placeholder="Keterangan &#10; (Jika Tidak diisi tolong isi dengan -)"></textarea>
                </div>
            </fieldset>

            <!-- Bagian IV: Kronologis Kasus / Assessment -->
            <fieldset>
                <legend>IV. Kronologis Kasus / Assessment</legend>
                <h4>Wawancara Awal</h4>

                <div class="form-group">
                    <label>Siapa (Pelaku, Korban, Usia):</label>
                    <textarea name="kronologi_siapa" class="textarea-luas" placeholder="Pelapor :&#10;Korban :&#10;Usia :"></textarea>
                </div>

                <div class="form-group">
                    <label>Apa yang Terjadi:</label>
                    <textarea name="kronologi_apa" class="textarea-luas" placeholder="Terjadi Kasus Apa ? &#10; Contoh : Kekerasan Perempuan/KDRT dilakukan oleh Suami Korban"></textarea>
                </div>

                <div class="form-group">
                    <label>Kenapa Terjadi:</label>
                    <textarea name="kronologi_kenapa" class="textarea-luas" placeholder="Kenapa Kekerasan itu Bisa Terjadi?"></textarea>
                </div>

                <div class="form-group">
                    <label>Dimana Kejadiannya / Saksi:</label>
                    <textarea name="kronologi_dimana" class="textarea-luas" placeholder="Dimana Kejadiannya?"></textarea>
                </div>

                <div class="form-group">
                    <label>Kapan Kejadiannya (hari/tgl/thn):</label>
                    <textarea name="kronologi_kapan" class="textarea-luas" placeholder="Hari :&#10;Tanggal,Bulan,Tahun :"></textarea>
                </div>

                <div class="form-group">
                    <label>Bagaimana Kejadiannya:</label>
                    <textarea name="kronologi_bagaimana" class="textarea-luas" placeholder="Ceritakan Kronologinya"></textarea>
                </div>
            </fieldset>
            <button type="submit" class="submit-btn">Ajukan Pengaduan</button>
        </form>
    </div>
     <!-- Bootstrap 5 JS (wajib agar dropdown berfungsi) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleRujukanInput() {
    var sumber = document.getElementById("sumber").value;
    var rujukanGroup = document.getElementById("rujukan-dari-group");
    if (sumber === "Rujukan") {
        rujukanGroup.style.display = "block";
    } else {
        rujukanGroup.style.display = "none";
    }
}
function toggleHubunganPelaku() {
    var hub = document.getElementById("hub").value;
    var hubGroup = document.getElementById("hub-dari-group");
    if (hub === "hub") {
        hubGroup.style.display = "block";
    } else {
        hubGroup.style.display = "none";
    }
}

function toggleHubunganPelapor() {
    var hubp = document.getElementById("hubp").value;
    var hubpGroup = document.getElementById("hubp-dari-group");
    if (hubp === "hubp") {
        hubpGroup.style.display = "block";
    } else {
        hubpGroup.style.display = "none";
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
flatpickr("#waktu", {
    enableTime: true,
    noCalendar: true,
    dateFormat: "H:i", // Format 24 jam: Jam:Menit
    time_24hr: true
});
</script>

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