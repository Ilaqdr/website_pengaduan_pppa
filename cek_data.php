<?php
include "inc/koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Cek email
  if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $stmt = $koneksi->prepare("SELECT id FROM tb_user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    echo ($stmt->num_rows > 0) ? "email_exists" : "available";
    exit;
  }

  // Cek no_hp
  if (isset($_POST['no_hp'])) {
    $no_hp_input = $_POST['no_hp'];
    $no_hp = '+62' . ltrim($no_hp_input, '0');

    $stmt = $koneksi->prepare("SELECT id FROM tb_user WHERE no_hp = ?");
    $stmt->bind_param("s", $no_hp);
    $stmt->execute();
    $stmt->store_result();
    echo ($stmt->num_rows > 0) ? "nohp_exists" : "available";
    exit;
  }
}
?>
