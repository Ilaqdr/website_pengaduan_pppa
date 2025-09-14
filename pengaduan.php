<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan - P3A</title>
    <link rel="icon" href="dist/image/logo.png">
    <link rel="stylesheet" href="./dist/css/pengaduan.css">
    <style>
        .error-message {
            color: red;
            font-size: 0.85em;
            display: block;
            margin-top: 4px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav>
        <div class="nav-brand">
            <img src="dist/image/logo.png" alt="Logo P3A" class="header-logo">
            <div class="header-text">
                <h2>SISTEM INFORMASI PENGADUAN P3A</h2>
                <p>Pemberdayaan Perempuan dan Perlindungan Anak</p>
            </div>
        </div>
        <ul>
            <li><a href="index.php">Beranda</a></li>
            <li><a href="pengaduan.php" class="active">Pengaduan</a></li>
            <li><a href="diska.php">Pengajuan Diska</a></li>
            <li><a href="kontak.php">Kontak</a></li>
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

    <!-- Form Pengaduan Kasus -->
    <div class="form-wrapper">
        <form class="form-pengaduan">
            <h2>Formulir Pengaduan Kasus</h2>

            <fieldset>
                <legend>Identitas Pelapor</legend>
                <label>Nama:</label>
                <input type="text" name="pelapor_nama" required>
                <span class="error-message"></span>

                <label>NIK:</label>
                <input type="text" name="pelapor_nik" required>
                <span class="error-message"></span>

                <label>Alamat:</label>
                <textarea name="pelapor_alamat" required></textarea>
                <span class="error-message"></span>

                <label>Pekerjaan:</label>
                <input type="text" name="pelapor_pekerjaan" required>
                <span class="error-message"></span>

                <label>Hubungan dengan Korban:</label>
                <input type="text" name="pelapor_hubungan" required>
                <span class="error-message"></span>

                <label>No. Telp:</label>
                <input type="text" name="pelapor_telp" required>
                <span class="error-message"></span>
            </fieldset>

            <fieldset>
                <legend>Identitas Korban</legend>
                <label>Nama:</label>
                <input type="text" name="korban_nama" required>
                <span class="error-message"></span>

                <label>Tempat, Tanggal Lahir:</label>
                <input type="text" name="korban_ttl" required>
                <span class="error-message"></span>

                <label>Alamat:</label>
                <textarea name="korban_alamat" required></textarea>
                <span class="error-message"></span>

                <label>Pendidikan:</label>
                <input type="text" name="korban_pendidikan" required>
                <span class="error-message"></span>
            </fieldset>

            <fieldset>
                <legend>Identitas Terlapor</legend>
                <label>Nama:</label>
                <input type="text" name="terlapor_nama" required>
                <span class="error-message"></span>

                <label>Tempat, Tanggal Lahir:</label>
                <input type="text" name="terlapor_ttl" required>
                <span class="error-message"></span>

                <label>Alamat:</label>
                <textarea name="terlapor_alamat" required></textarea>
                <span class="error-message"></span>

                <label>No. Telp:</label>
                <input type="text" name="terlapor_telp" required>
                <span class="error-message"></span>
            </fieldset>

            <fieldset>
                <legend>Kronologi Kasus</legend>
                <label>Siapa (Pelaku, Korban, Usia):</label>
                <textarea name="kronologi_siapa" required></textarea>
                <span class="error-message"></span>

                <label>Apa yang Terjadi:</label>
                <textarea name="kronologi_apa" required></textarea>
                <span class="error-message"></span>

                <label>Kenapa Terjadi:</label>
                <textarea name="kronologi_kenapa" required></textarea>
                <span class="error-message"></span>
            </fieldset>

            <fieldset>
                <legend>Detail Kronologi Kejadian</legend>
                <label>Di mana Kejadiannya / Saksi:</label>
                <textarea name="kronologi_dimana" required></textarea>
                <span class="error-message"></span>

                <label>Kapan Kejadiannya (hari/tgl/jam):</label>
                <textarea name="kronologi_kapan" required></textarea>
                <span class="error-message"></span>

                <label>Bagaimana Kejadiannya:</label>
                <textarea name="kronologi_bagaimana" required></textarea>
                <span class="error-message"></span>
            </fieldset>
            <div class="form-lanjut-wrapper">
<button id="lanjutBtn" class="klien-btn" type="button" disabled onclick="lanjutPengisian(event)">Lanjut Pengisian</button>
            </div>
            
        </form>
        
    </div>

    <!-- Footer -->
    <footer>
        <p>© 2023 P3A - Pemberdayaan Perempuan dan Perlindungan Anak</p>
        <p>Email: info@p3a.go.id | Hotline: 082229407545</p>
    </footer>

    <!-- Validasi Form -->
    <script>
        const form = document.querySelector('.form-pengaduan');
        const lanjutBtn = document.getElementById('lanjutBtn');

        function cekFormulir() {
            let isValid = true;
            const inputs = form.querySelectorAll('input, textarea');

            inputs.forEach(input => {
                const errorSpan = input.nextElementSibling;
                if (!input.value.trim()) {
                    isValid = false;
                    if (errorSpan && errorSpan.classList.contains('error-message')) {
                        errorSpan.textContent = 'Field ini wajib diisi';
                    }
                } else {
                    if (errorSpan && errorSpan.classList.contains('error-message')) {
                        errorSpan.textContent = '';
                    }
                }
            });

            lanjutBtn.disabled = !isValid;
        }

        form.addEventListener('input', cekFormulir);

       function lanjutPengisian(event) {
    event.preventDefault();
    if (!lanjutBtn.disabled) {
        // Tampilkan modal
        document.getElementById('thankYouModal').style.display = 'flex';
    }
}

    </script>

    <div id="thankYouModal" class="modal" style="display: none;">
    <div class="modal-content">
        <h3>Terima kasih telah mengisi Formulir Pengaduan Kasus</h3>
        <p>Lanjut ke sesi selanjutnya dengan memilih salah satu di bawah ini:</p>
        <div class="modal-buttons">
            <button onclick="window.location.href='form_klien_perempuan.php?jenis=kekerasan_perempuan'">Kekerasan Perempuan</button>
            <button onclick="window.location.href='form_klien_perempuan.php?jenis=kekerasan_anak'">Kekerasan Anak</button>
        </div>
    </div>
</div>
</body>
</html>
