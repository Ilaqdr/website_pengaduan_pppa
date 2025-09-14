<?php
session_start();
include 'connect.php'; // koneksi ke database

// Ambil data dari form login
$username = $_POST['username'];
$password = $_POST['password'];

// Cek apakah username ada di database
$stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Verifikasi password
    if (password_verify($password, $user['password'])) {
        // Set session
        $_SESSION['login']    = true;
        $_SESSION['nama']  = $user['nama'];         // jika tabel punya kolom id
        $_SESSION['username'] = $user['username'];    // jika ada level/admin/user

        header("Location: admin.php");
        exit();
    } else {
        echo "Password salah.";
    }
} else {
    echo "Username tidak ditemukan.";
}

$stmt->close();
$conn->close();
?>
