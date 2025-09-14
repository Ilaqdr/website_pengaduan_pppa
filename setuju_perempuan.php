<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

include 'connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $tanggal = date('Y-m-d');

    // Update status dan tanggal disetujui
    $sql = "UPDATE kli_perempuan SET status='terima' WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: admin.php?page=data-perempuan");
        exit();
    } else {
        echo "Gagal menyetujui laporan: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "ID laporan tidak ditemukan.";
}
?>
