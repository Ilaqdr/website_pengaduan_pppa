<?php
ob_start(); // Mulai output buffering

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'connect.php';
?>

<!-- HTML dimulai di sini -->
<link rel="stylesheet" href="../dist/css/admin.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
    <h2>Dashboard Admin</h2>
    <div class="row mt-3">
        <div class="col-md-6">
            <div class="card border-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Data Klien Anak</h5>
                    <p class="card-text">Kelola laporan kekerasan terhadap anak.</p>
                    <a href="admin.php?page=data-anak" class="btn btn-primary">Kelola Anak</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-danger mb-3">
                <div class="card-body">
                    <h5 class="card-title">Data Klien Perempuan</h5>
                    <p class="card-text">Kelola laporan kekerasan terhadap perempuan.</p>
                    <a href="admin.php?page=data-perempuan" class="btn btn-danger">Kelola Perempuan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
ob_end_flush(); // Akhiri output buffering
?>
