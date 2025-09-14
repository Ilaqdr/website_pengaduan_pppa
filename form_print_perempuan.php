<?php
session_start();
include 'connect.php';

// Ambil semua input dari form
$no_reg         = $_POST['no_reg'];
$hari           = $_POST['hari'];
$tanggal        = $_POST['tanggal'];
$tempat         = $_POST['tempat'];
$waktu          = $_POST['waktu'];
$sumber_lapor   = $_POST['sumber_lapor'];
$rujukan_dari   = $_POST['rujukan_dari'];

$nama_lengkap_korban   = $_POST['nama_lengkap_korban'];
$nama_panggilan_korban = $_POST['nama_panggilan_korban'];
$ttl_korban            = $_POST['ttl_korban'];
$nik_korban            = $_POST['nik_korban'];
$umur_korban           = $_POST['umur_korban'];
$jenis_kelamin_korban  = $_POST['jenis_kelamin_korban'];
$agama_korban          = $_POST['agama_korban'];
$status_korban          = $_POST['status_korban'];
$pendidikan_korban     = $_POST['pendidikan_korban'];
$suku_korban           = $_POST['suku_korban'];
$bahasa_korban         = $_POST['bahasa_korban'];
$no_korban             = $_POST['no_korban'];
$alamat_korban         = $_POST['alamat_korban'];

$nama_ayah             = $_POST['nama_ayah'];
$nama_ibu              = $_POST['nama_ibu'];
$status_ayah           = $_POST['status_ayah'];
$status_ibu            = $_POST['status_ibu'];
$nik_ayah              = $_POST['nik_ayah'];
$nik_ibu               = $_POST['nik_ibu'];
$usia_ayah             = $_POST['usia_ayah'];
$usia_ibu              = $_POST['usia_ibu'];
$agama_ayah            = $_POST['agama_ayah'];
$agama_ibu             = $_POST['agama_ibu'];
$pekerjaan_ayah        = $_POST['pekerjaan_ayah'];
$pekerjaan_ibu         = $_POST['pekerjaan_ibu'];
$no_ayah               = $_POST['no_ayah'];
$no_ibu                = $_POST['no_ibu'];
$alamat_ayah           = $_POST['alamat_ayah'];
$alamat_ibu            = $_POST['alamat_ibu'];

$nama_pelaku             = $_POST['nama_pelaku'];
$nama_panggilan_pelaku   = $_POST['nama_panggilan_pelaku'];
$ttl_pelaku              = $_POST['ttl_pelaku'];
$pusia_pelaku            = $_POST['usia_pelaku'];
$hubungan_pelaku         = $_POST['hubungan_pelaku'];
$hubpe                   = $_POST['hubpe'];
$pekerjaan_pelaku        = $_POST['pekerjaan_pelaku'];
$waktu_kekerasan_pelaku  = $_POST['waktu_kekerasan_pelaku'];
$tempat_kekerasan_pelaku = $_POST['tempat_kekerasan_pelaku'];
$jenis_kelamin_pelaku    = $_POST['jenis_kelamin_pelaku'];
$agama_pelaku            = $_POST['agama_pelaku'];
$suku_pelaku             = $_POST['suku_pelaku'];
$no_pelaku               = $_POST['no_pelaku'];
$alamat_pelaku           = $_POST['alamat_pelaku'];

$nama_pelapor            = $_POST['nama_pelapor'];
$nama_panggilan_pelapor  = $_POST['nama_panggilan_pelapor'];
$ttl_pelapor             = $_POST['ttl_pelapor'];
$pekerjaan_pelapor       = $_POST['pekerjaan_pelapor'];
$hubungan_pelapor        = $_POST['hubungan_pelapor'];
$hubp                    = $_POST['hubp'];
$jenis_kelamin_pelapor   = $_POST['jenis_kelamin_pelapor'];
$usia_pelapor            = $_POST['usia_pelapor'];
$no_pelapor              = $_POST['no_pelapor'];
$alamat_pelapor          = $_POST['alamat_pelapor'];

$kdrt_keterangan        = $_POST['kdrt_keterangan'];
$non_kdrt_keterangan    = $_POST['non_kdrt_keterangan'];
$lainnya_keterangan     = $_POST['lainnya_keterangan'];

$kronologi_siapa        = $_POST['kronologi_siapa'];
$kronologi_apa          = $_POST['kronologi_apa'];
$kronologi_kenapa       = $_POST['kronologi_kenapa'];
$kronologi_dimana       = $_POST['kronologi_dimana'];
$kronologi_kapan        = $_POST['kronologi_kapan'];
$kronologi_bagaimana    = $_POST['kronologi_bagaimana'];

// Buat query SQL
$sql = "INSERT INTO kli_perempuan (
    no_reg, hari, tanggal, waktu, tempat, sumber_lapor, rujukan_dari,
    nama_lengkap_korban, nama_panggilan_korban, ttl_korban, nik_korban, umur_korban, jenis_kelamin_korban, agama_korban, status_korban, pendidikan_korban, suku_korban, bahasa_korban, no_korban, alamat_korban,
    nama_ayah, nama_ibu, status_ayah, status_ibu, nik_ayah, nik_ibu, usia_ayah, usia_ibu, agama_ayah, agama_ibu, pekerjaan_ayah, pekerjaan_ibu, no_ayah, no_ibu, alamat_ayah, alamat_ibu,
    nama_pelaku, nama_panggilan_pelaku, ttl_pelaku, usia_pelaku, hubungan_pelaku, hubpe, pekerjaan_pelaku, waktu_kekerasan_pelaku, tempat_kekerasan_pelaku,  jenis_kelamin_pelaku, agama_pelaku, suku_pelaku, 
    no_pelaku, alamat_pelaku, nama_pelapor, nama_panggilan_pelapor, ttl_pelapor, pekerjaan_pelapor, hubungan_pelapor, hubp, jenis_kelamin_pelapor, usia_pelapor, no_pelapor, alamat_pelapor,
    kdrt_keterangan, non_kdrt_keterangan, lainnya_keterangan,
    kronologi_siapa, kronologi_apa, kronologi_kenapa, kronologi_dimana, kronologi_kapan, kronologi_bagaimana
) VALUES (
   '$no_reg', '$hari', '$tanggal', '$waktu', '$tempat', '$sumber_lapor', '$rujukan_dari',
    '$nama_lengkap_korban', '$nama_panggilan_korban', '$ttl_korban', '$nik_korban', '$umur_korban', '$jenis_kelamin_korban', '$agama_korban', '$status_korban', '$pendidikan_korban', '$suku_korban', '$bahasa_korban', '$no_korban', '$alamat_korban',
    '$nama_ayah', '$nama_ibu', '$status_ayah', '$status_ibu','$nik_ayah', '$nik_ibu', '$usia_ayah', '$usia_ibu', '$agama_ayah', '$agama_ibu', '$pekerjaan_ayah', '$pekerjaan_ibu', '$no_ayah', '$no_ibu', '$alamat_ayah', '$alamat_ibu',
    '$nama_pelaku', '$nama_panggilan_pelaku', '$ttl_pelaku', '$usia_pelaku', '$hubungan_pelaku', '$hubpe', '$pekerjaan_pelaku', '$waktu_kekerasan_pelaku', '$tempat_kekerasan_pelaku',  '$jenis_kelamin_pelaku', '$agama_pelaku', '$suku_pelaku', 
    '$no_pelaku', '$alamat_pelaku', '$nama_pelapor', '$nama_panggilan_pelapor', '$ttl_pelapor', '$pekerjaan_pelapor', '$hubungan_pelapor', '$hubp', '$jenis_kelamin_pelapor', '$usia_pelapor', '$no_pelapor', '$alamat_pelapor',
    '$kdrt_keterangan', '$non_kdrt_keterangan', '$lainnya_keterangan',
    '$kronologi_siapa', '$kronologi_apa', '$kronologi_kenapa', '$kronologi_dimana', '$kronologi_kapan', '$kronologi_bagaimana'
)";


if ($conn->query($sql) === TRUE) {
    $_SESSION['kode_laporan'] = $no_reg;
    header("Location: sukses.php");
} else {
    //echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>