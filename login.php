<?php
include "connect.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  // Buat query setelah username diambil
  $query = "SELECT * FROM tb_user WHERE username = '$username'";
  $result = mysqli_query($conn, $query);

  if ($result && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);

    // Verifikasi password terenkripsi
    if (password_verify($password, $data['password'])) {
      $_SESSION['id_user'] = $data['id_user'];
      $_SESSION['username'] = $data['nama'];
      $_SESSION['level'] = $data['level'];
      $_SESSION['login'] = "login";

      // Redirect sesuai level user
      if ($data['level'] === 'admin') {
        header("Location: admin.php");
      } else {
        header("Location: index.php");
      }
      exit();
    } else {
      echo "<script>alert('Password salah!');</script>";
    }
  } else {
    echo "<script>alert('Username tidak ditemukan!');</script>";
  }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login || Page</title>
  <link rel="icon" href="dist/image/logo.png" type="image" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" />
  <link rel="stylesheet" href="dist/css/bootstrap-login-form.min.css" />
</head>
<body>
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
      color: #3b71ca;
    }
  </style>

  <section class="vh-100">
    <div class="container-fluid h-custom">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-md-9 col-lg-6 col-xl-5">
          <img src="dist/image/login.png" class="img-fluid" alt="Sample image" />
        </div>
        <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
          <form method="POST" action="">
            <div class="divider d-flex align-items-center my-4">
              <p class="text-center fw-bold mx-3 mb-0">Silahkan Login</p>
            </div>

            <div class="form-outline mb-4">
              <input
                type="text"
                id="form3Example3"
                name="username"
                class="form-control form-control-lg"
                placeholder="Masukkan Username..."
                required
              />
              <label class="form-label" for="form3Example3">Username</label>
            </div>

            <div class="form-outline mb-3 position-relative">
              <input
                type="password"
                id="form3Example4"
                name="password"
                class="form-control form-control-lg"
                placeholder="Masukkan Password..."
                required
              />
              <label class="form-label" for="form3Example4">Password</label>
              <i
                class="ri-eye-off-line position-absolute"
                id="togglePassword"
                style="top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"
              ></i>
            </div>

            <div class="d-flex justify-content-between align-items-center">
              <a href="#!" class="text-body">Lupa Password?</a>
            </div>

            <div class="text-center text-lg-start mt-4 pt-2">
              <button
                type="submit"
                class="btn btn-primary btn-lg w-100"
                style="padding-left: 2.5rem; padding-right: 2.5rem;"
              >
                Login
              </button>
              <p class="small fw-bold mt-2 pt-1 mb-0">
                Tidak Jadi Login!!!
                <a href="index.php" class="link-primary">Kembali</a>
              </p>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div
      class="d-flex flex-column flex-md-row text-center text-md-start justify-content-between py-4 px-4 px-xl-5 bg-primary"
    >
      <div class="text-white mb-3 mb-md-0">Copyright © 2025. All rights reserved.</div>
      <div class="text-white me-4 mb-md-0">Kelompok Magang Unugiri</div>
    </div>
  </section>

  <script>
    const passwordInput = document.getElementById("form3Example4");
    const toggleIcon = document.getElementById("togglePassword");

    toggleIcon.addEventListener("click", function () {
      const isPassword = passwordInput.type === "password";
      passwordInput.type = isPassword ? "text" : "password";
      this.className = isPassword
        ? "ri-eye-line position-absolute"
        : "ri-eye-off-line position-absolute";
    });

    function updateLabel(input) {
      if (input.value.trim() !== "") {
        input.classList.add("active");
      } else {
        input.classList.remove("active");
      }
    }

    document.querySelectorAll(".form-outline input").forEach((input) => {
      updateLabel(input);
      input.addEventListener("input", () => updateLabel(input));
    });
  </script>
</body>
</html>
