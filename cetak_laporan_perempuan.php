<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;

include 'connect.php';
$kodeDicari = $_GET['no_reg'];

$sql = "SELECT * FROM kli_perempuan WHERE no_reg = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $kodeDicari);
$stmt->execute();
$result = $stmt->get_result();
$hasil = $result->fetch_assoc();

ob_start();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Cetak Klien Perempuan</title>
  <style>
    body { font-family: sans-serif; font-size: 12px; }
    .section-title { font-weight: bold; margin-top: 20px; text-decoration: underline; }
    table { width: 100%; border-collapse: collapse; }
    td { padding: 5px; vertical-align: top; }
    .sub-title { font-weight: bold; margin-top: 10px; }
  </style>
</head>
<body>

<h3 style="text-align: center;">DATA KLIEN PEREMPUAN</h3>
<p style="text-align: center;">
  PEMERINTAH KABUPATEN BOJONEGORO<br>
  DINAS PEMBERDAYAAN PEREMPUAN, PERLINDUNGAN ANAK DAN KELUARGA BERENCANA<br>
  JL. Patimura No. 01, Telp. (0353) 892019, Fax. (0353) 889515<br>
  Email: dp3akb@bojonegorokab.go.id
</p>

<div class="section-title">I. Ringkasan Pelaporan dan Registrasi</div>
<table>
  <tr><td>No. Registrasi</td><td>: <?= $hasil['no_reg'] ?></td></tr>
  <tr><td>Hari & Tanggal</td><td>: <?= $hasil['tanggal'] ?></td></tr>
  <tr><td>Tempat</td><td>: <?= $hasil['tempat'] ?></td></tr>
  <tr><td>Sumber</td><td>: <?= $hasil['sumber_lapor'] ?></td></tr>
  <tr><td>Rujukan dari</td><td>: <?= $hasil['rujukan_dari'] ?></td></tr>
</table>

<div class="section-title">II. Identitas</div>
<div class="sub-title">A. Data Korban</div>
<table>
  <tr><td>Nama Lengkap</td><td>: <?= $hasil['nama_lengkap_korban'] ?></td></tr>
  <tr><td>Nama Panggilan</td><td>: <?= $hasil['nama_panggilan_korban'] ?></td></tr>
  <tr><td>Tempat, Tanggal Lahir</td><td>: <?= $hasil['ttl_korban'] ?></td></tr>
  <tr><td>NIK</td><td>: <?= $hasil['nik_korban'] ?></td></tr>
  <tr><td>Umur</td><td>: <?= $hasil['umur_korban'] ?> </td></tr>
  <tr><td>Jenis Kelamin</td><td>: <?= $hasil['jenis_kelamin_korban'] ?></td></tr>
  <tr><td>Agama</td><td>: <?= $hasil['agama_korban'] ?></td></tr>
  <tr><td>Status</td><td>: <?= $hasil['status_korban'] ?></td></tr>
  <tr><td>Pendidikan</td><td>: <?= $hasil['pendidikan_korban'] ?></td></tr>
  <tr><td>Suku</td><td>: <?= $hasil['suku_korban'] ?></td></tr>
  <tr><td>Bahasa</td><td>: <?= $hasil['bahasa_korban'] ?></td></tr>
  <tr><td>No. HP</td><td>: <?= $hasil['no_korban'] ?></td></tr>
  <tr><td>Alamat Lengkap</td><td>: <?= $hasil['alamat_korban'] ?></td></tr>
</table>

<div class="sub-title">B. Data Orang Tua</div>
<table>
  <tr><td></td><td><strong>Ayah</strong></td><td><strong>Ibu</strong></td></tr>
  <tr><td>Nama</td><td>: <?= $hasil['nama_ayah'] ?></td><td>: <?= $hasil['nama_ibu'] ?></td></tr>
  <tr><td>Status</td><td>: <?= $hasil['status_ayah'] ?></td><td>: <?= $hasil['status_ibu'] ?></td></tr>
  <tr><td>NIK</td><td>: <?= $hasil['nik_ayah'] ?></td><td>: <?= $hasil['nik_ibu'] ?></td></tr>
  <tr><td>Usia</td><td>: <?= $hasil['usia_ayah'] ?></td><td>: <?= $hasil['usia_ibu'] ?></td></tr>
  <tr><td>Agama</td><td>: <?= $hasil['agama_ayah'] ?></td><td>: <?= $hasil['agama_ibu'] ?></td></tr>
  <tr><td>Pekerjaan</td><td>: <?= $hasil['pekerjaan_ayah'] ?></td><td>: <?= $hasil['pekerjaan_ibu'] ?></td></tr>
  <tr><td>NO HP</td><td>: <?= $hasil['no_ayah'] ?></td><td>: <?= $hasil['no_ibu'] ?></td></tr>
  <tr><td>Alamat orang tua</td><td>: <?= $hasil['alamat_ayah'] ?></td><td>: <?= $hasil['alamat_ibu'] ?></td></tr>

</table>

<div class="sub-title">C. Data Pelaku</div>
<table>
  <tr><td>Nama</td><td>: <?= $hasil['nama_pelaku'] ?></td></tr>
  <tr><td>Nama Panggilan</td><td>: <?= $hasil['nama_panggilan_pelaku'] ?></td></tr>
  <tr><td>Tempat, Tanggal Lahir</td><td>: <?= $hasil['ttl_pelaku'] ?></td></tr>
  <tr><td>Usia</td><td>: <?= $hasil['usia_pelaku'] ?></td></tr>
  <tr><td>Hubungan dengan Korban</td><td>: <?= $hasil['hubungan_pelaku'] ?></td></tr>
  <tr><td>Pekerjaan</td><td>: <?= $hasil['pekerjaan_pelaku'] ?></td></tr>
  <tr><td>Waktu Kekerasan</td><td>: <?= $hasil['waktu_kekerasan_pelaku'] ?></td></tr>
  <tr><td>Tempat Kekerasan</td><td>: <?= $hasil['tempat_kekerasan_pelaku'] ?></td></tr>
   <tr><td>Jenis Kelamin</td><td>: <?= $hasil['jenis_kelamin_pelaku'] ?></td></tr>
  <tr><td>Agama</td><td>: <?= $hasil['agama_pelaku'] ?></td></tr>
  <tr><td>Suku Bangsa</td><td>: <?= $hasil['suku_pelaku'] ?></td></tr>
  <tr><td>No. HP</td><td>: <?= $hasil['no_pelaku'] ?></td></tr>
  <tr><td>Alamat</td><td>: <?= $hasil['alamat_pelaku'] ?></td></tr>
</table>

<div class="sub-title">D. Data Pelapor</div>
<table>
  <tr><td>Nama Lengkap</td><td>: <?= $hasil['nama_pelapor'] ?></td></tr>
  <tr><td>Nama Panggilan</td><td>: <?= $hasil['nama_panggilan_pelapor'] ?></td></tr>
  <tr><td>Tempat, Tanggal Lahir</td><td>: <?= $hasil['ttl_pelapor'] ?></td></tr>
  <tr><td>Pekerjaan</td><td>: <?= $hasil['pekerjaan_pelapor'] ?></td></tr>
  <tr><td>Hubungan dengan Korban</td><td>: <?= $hasil['hubungan_pelapor'] ?></td></tr>
  <tr><td>Jenis Kelamin</td><td>: <?= $hasil['jenis_kelamin_pelapor'] ?></td></tr>
  <tr><td>Usia</td><td>: <?= $hasil['usia_pelapor'] ?></td></tr>
  <tr><td>No. HP</td><td>: <?= $hasil['no_pelapor'] ?></td></tr>
  <tr><td>Alamat</td><td>: <?= $hasil['alamat_pelapor'] ?></td></tr>
</table>

<div class="section-title">III. Ringkasan Keluhan</div>
<table>
  <tr><td>KDRT</td><td>: <?= $hasil['kdrt_keterangan'] ?></td></tr>
  <tr><td>Non-KDRT</td><td>: <?= $hasil['non_kdrt_keterangan'] ?></td></tr>
  <tr><td>Lainnya</td><td>: <?= $hasil['lainnya_keterangan'] ?></td></tr>
</table>

<div class="section-title">IV. Kronologi Kasus / Assessment</div>
<table>
  <tr><td>Siapa</td><td>: <?= $hasil['kronologi_siapa'] ?></td></tr>
  <tr><td>Apa yang Terjadi</td><td>: <?= $hasil['kronologi_apa'] ?></td></tr>
  <tr><td>Di mana Kejadiannya / Saksi</td><td>: <?= $hasil['kronologi_dimana'] ?></td></tr>
  <tr><td>Kenapa Terjadi</td><td>: <?= $hasil['kronologi_kenapa'] ?></td></tr>
  <tr><td>Kapan Kejadiannya</td><td>: <?= $hasil['kronologi_kapan'] ?></td></tr>
  <tr><td>Bagaimana Kejadiannya</td><td>: <?= $hasil['kronologi_bagaimana'] ?></td></tr>
</table>

<br><br><br>
<p style="text-align: right;">Bojonegoro, <?= date('d-m-Y') ?></p>
<p style="text-align: right;">Petugas Assessment</p>
<br><br><br>
<p style="text-align: right;">__________________________</p>

</body>
</html>

<?php
$html = ob_get_clean();
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('Form-Klien-Perempuan.pdf', ["Attachment" => false]);
?>
