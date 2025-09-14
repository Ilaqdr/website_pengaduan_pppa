<?php
include "inc/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $email = mysqli_real_escape_string($koneksi, $_POST['email']);
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];
  $no_hp_input = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
  $no_hp = '+62' . ltrim($no_hp_input, '0');
  $level = 'user';

  // Validasi server-side
  if (!preg_match('/@gmail\.com$/', $email)) {
    echo "<script>alert('Email harus menggunakan domain @gmail.com');</script>";
  } elseif (!preg_match('/^[0-9]{1,13}$/', $no_hp_input)) {
    echo "<script>alert('Nomor HP harus berupa angka dan maksimal 13 digit');</script>";
  } elseif (strlen($password) < 6 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
    echo "<script>alert('Password harus minimal 6 karakter dan mengandung huruf serta angka.');</script>";
  } elseif ($password !== $confirm_password) {
    echo "<script>alert('Konfirmasi password tidak cocok!');</script>";
  } else {
    // Cek email
    $stmt = $koneksi->prepare("SELECT id_user FROM tb_user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
      echo "<script>alert('Email sudah terdaftar!');</script>";
      $stmt->close();
    } else {
      $stmt->close();
      // Cek no_hp
      $stmt = $koneksi->prepare("SELECT id_user FROM tb_user WHERE no_hp = ?");
      $stmt->bind_param("s", $no_hp);
      $stmt->execute();
      $stmt->store_result();
      if ($stmt->num_rows > 0) {
        echo "<script>alert('Nomor HP sudah terdaftar!');</script>";
        $stmt->close();
      } else {
        $stmt->close();
        // Simpan ke database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare("INSERT INTO tb_user (nama, email, password, level, no_hp) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nama, $email, $hashed_password, $level, $no_hp);
        if ($stmt->execute()) {
          echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
        } else {
          echo "<script>alert('Terjadi kesalahan saat registrasi.');</script>";
        }
        $stmt->close();
      }
    }
  }
}
?>

<!-- HTML dari form register tetap -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Register || Page</title>
  <link rel="icon" href="dist/image/logo.png" type="image" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" />
  <link rel="stylesheet" href="dist/css/bootstrap-login-form.min.css" />
  <style>
    .divider:after, .divider:before {
      content: "";
      flex: 1;
      height: 1px;
      background: #eee;
    }
    .h-custom {
      height: calc(100% - 73px);
    }
    @media (max-width: 450px) {
      .h-custom {
        height: 100%;
      }
    }
    .form-outline input.active + .form-label {
      transform: translateY(-1.25rem) scale(0.8);
      color:rgb(202, 59, 59);
    }
    .text-danger {
      font-size: 0.875em;
      color: red;
    }
    input.invalid {
      border-color: red;
    }
  </style>
</head>
<body>
<section class="vh-100">
  <div class="container-fluid h-custom">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-md-9 col-lg-6 col-xl-5">
        <img src="dist/image/register.png" class="img-fluid" alt="Sample image">
      </div>
      <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
        <form method="POST" action="" id="registerForm">
          <div class="divider d-flex align-items-center my-4">
            <p class="text-center fw-bold mx-3 mb-0">Daftar Akun</p>
          </div>

          <div class="form-outline mb-4">
            <input type="text" name="nama" class="form-control form-control-lg" placeholder="Nama..." required />
            <label class="form-label">Nama</label>
          </div>

          <div class="form-outline mb-4">
            <input type="text" id="email" name="email" class="form-control form-control-lg" placeholder="Email..." required />
            <label class="form-label">Email</label>
            <div id="email-message" class="text-danger mt-1"></div>
          </div>

          <div class="form-outline mb-4">
            <label class="form-label">Nomor HP</label>
          <div class="input-group">
              <span class="input-group-text">+62</span>
              <input type="text" id="no_hp" name="no_hp" class="form-control form-control-lg" placeholder="81234567890" required />
            </div>
            <div id="nohp-message" class="text-danger mt-1"></div>
          </div>

          <div class="form-outline mb-2 position-relative">
            <input type="password" id="password" name="password" class="form-control form-control-lg" placeholder="Password..." required />
            <label class="form-label">Password</label>
            <i class="ri-eye-off-line position-absolute" id="togglePassword"
               style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"></i>
          </div>

          <div class="form-outline mb-2 position-relative">
            <input type="password" id="confirm_password" name="confirm_password" class="form-control form-control-lg" placeholder="Konfirmasi Password..." required />
            <label class="form-label">Konfirmasi Password</label>
            <i class="ri-eye-off-line position-absolute" id="toggleConfirmPassword"
               style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"></i>
            <div id="password-message" class="text-danger mt-1"></div>
          </div>

          <div class="text-center text-lg-start mt-4 pt-2">
            <button type="submit" class="btn btn-primary btn-lg w-100" id="submitBtn">Daftar</button>
            <p class="small fw-bold mt-2 pt-1 mb-0">Sudah punya akun? <a href="login.php" class="link-danger">Silakan login</a></p>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<!-- JavaScript -->
<script>
  const password = document.getElementById("password");
  const confirmPassword = document.getElementById("confirm_password");
  const passwordMessage = document.getElementById("password-message");
  const email = document.getElementById("email");
  const emailMessage = document.getElementById("email-message");
  const noHp = document.getElementById("no_hp");
  const nohpMessage = document.getElementById("nohp-message");
  const submitBtn = document.getElementById("submitBtn");

  function checkPasswordMatch() {
    const passVal = password.value;
    const confirmVal = confirmPassword.value;
    const validPattern = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$/;

    if (!validPattern.test(passVal)) {
      passwordMessage.textContent = "Password minimal 6 karakter dan harus mengandung huruf serta angka.";
      password.classList.add("invalid");
      submitBtn.disabled = true;
      return;
    } else {
      password.classList.remove("invalid");
    }

    if (passVal && confirmVal && passVal !== confirmVal) {
      passwordMessage.textContent = "Password tidak cocok.";
      confirmPassword.classList.add("invalid");
    } else {
      passwordMessage.textContent = "";
      confirmPassword.classList.remove("invalid");
    }

    validateForm();
  }

  function validateEmail() {
    if (!email.value.endsWith("@gmail.com")) {
      emailMessage.textContent = "Email harus @gmail.com";
      email.classList.add("invalid");
      validateForm();
      return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "cek_data.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
      if (this.responseText === "email_exists") {
        emailMessage.textContent = "Email sudah digunakan.";
        email.classList.add("invalid");
      } else {
        emailMessage.textContent = "";
        email.classList.remove("invalid");
      }
      validateForm();
    };
    xhr.send("email=" + encodeURIComponent(email.value));
  }

  function validateNoHp() {
    let value = noHp.value.trim();

    if (!/^\d{1,13}$/.test(value)) {
      nohpMessage.textContent = "Nomor HP hanya angka dan maksimal 13 digit (tanpa awalan 0).";
      noHp.classList.add("invalid");
      validateForm();
      return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "cek_data.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
      if (this.responseText === "nohp_exists") {
        nohpMessage.textContent = "Nomor HP sudah digunakan.";
        noHp.classList.add("invalid");
      } else {
        nohpMessage.textContent = "";
        noHp.classList.remove("invalid");
      }
      validateForm();
    };
    xhr.send("no_hp=" + encodeURIComponent(value));
  }

  noHp.addEventListener("input", function () {
    if (this.value.startsWith("0")) {
      this.value = this.value.replace(/^0+/, "");
    }
  });

  function validateForm() {
    if (
      passwordMessage.textContent === "" &&
      emailMessage.textContent === "" &&
      nohpMessage.textContent === ""
    ) {
      submitBtn.disabled = false;
    } else {
      submitBtn.disabled = true;
    }
  }

  email.addEventListener("input", validateEmail);
  noHp.addEventListener("input", validateNoHp);
  confirmPassword.addEventListener("input", checkPasswordMatch);
  password.addEventListener("input", checkPasswordMatch);

  document.getElementById("togglePassword").addEventListener("click", function () {
    const type = password.getAttribute("type") === "password" ? "text" : "password";
    password.setAttribute("type", type);
    this.className = type === "password" ? "ri-eye-off-line position-absolute" : "ri-eye-line position-absolute";
  });

  document.getElementById("toggleConfirmPassword").addEventListener("click", function () {
    const type = confirmPassword.getAttribute("type") === "password" ? "text" : "password";
    confirmPassword.setAttribute("type", type);
    this.className = type === "password" ? "ri-eye-off-line position-absolute" : "ri-eye-line position-absolute";
  });

  function updateLabel(input) {
    if (input.value.trim() !== '') {
      input.classList.add('active');
    } else {
      input.classList.remove('active');
    }
  }

  document.querySelectorAll('.form-outline input').forEach(input => {
    updateLabel(input);
    input.addEventListener('input', () => updateLabel(input));
  });
</script>
</body>
</html>
