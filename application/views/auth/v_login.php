<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>ARLA JAYA TONER - Login & Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #e4fbe5;
      overflow-y: auto;
      /* ✅ Bisa discroll ke bawah */
      overflow-x: hidden;
      /* ✅ Hindari scroll ke samping */
    }


    /* Background Buah Bergerak */
    .floating-bg {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      overflow: hidden;
    }

    .fruit {
      position: absolute;
      width: 40px;
      opacity: 0.7;
      animation: float 20s linear infinite;
    }

    .fruit:nth-child(odd) {
      animation-duration: 25s;
    }

    @keyframes float {
      0% {
        transform: translateY(100vh) rotate(0deg);
        opacity: 0;
      }

      50% {
        opacity: 0.7;
      }

      100% {
        transform: translateY(-120vh) rotate(360deg);
        opacity: 0;
      }
    }

    .auth-wrapper {
      position: relative;
      z-index: 2;
      max-width: 460px;
      margin: 60px auto;
      background: white;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .auth-wrapper h2 {
      text-align: center;
      color: #4caf50;
      margin-bottom: 20px;
    }

    .form-password-toggle {
      position: relative;
    }

    .form-password-toggle .toggle-password {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #999;
    }

    .form-control:focus {
      border-color: #4caf50;
      box-shadow: none;
    }

    .btn-green {
      background: #4caf50;
      color: white;
    }

    .btn-green:hover {
      background: #3e9e41;
    }

    .captcha-box {
      background: #eafbea;
      padding: 10px 15px;
      border-radius: 10px;
      font-weight: bold;
      text-align: center;
      margin-bottom: 10px;
      letter-spacing: 3px;
      font-size: 18px;
    }
  </style>
</head>

<body>

  <!-- Background Buah -->
  <div class="floating-bg">
    <img src="https://cdn-icons-png.flaticon.com/512/590/590685.png" class="fruit" style="left: 10%; animation-delay: 0s;">
    <img src="https://cdn-icons-png.flaticon.com/512/590/590684.png" class="fruit" style="left: 30%; animation-delay: 4s;">
    <img src="https://cdn-icons-png.flaticon.com/512/590/590683.png" class="fruit" style="left: 50%; animation-delay: 8s;">
    <img src="https://cdn-icons-png.flaticon.com/512/590/590680.png" class="fruit" style="left: 70%; animation-delay: 2s;">
    <img src="https://cdn-icons-png.flaticon.com/512/590/590682.png" class="fruit" style="left: 85%; animation-delay: 6s;">
  </div>

  <!-- Form Login & Register -->
  <!-- Login Tab -->
  <?php if ($this->session->flashdata('notif')) echo $this->session->flashdata('notif'); ?>
  <?php if ($this->session->flashdata('error')) echo $this->session->flashdata('error'); ?>
  <?php if ($this->session->flashdata('success')) echo $this->session->flashdata('success'); ?>
  <div class="auth-wrapper">
    <h2>ARLA JAYA TONER</h2>
    <ul class="nav nav-tabs mb-3" id="authTab" role="tablist">
      <li class="nav-item w-50 text-center" role="presentation">
        <button class="nav-link active w-100" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button">Login</button>
      </li>
    </ul>

    <div class="tab-content" id="authTabContent">

      <div class="tab-pane fade show active" id="login" role="tabpanel">
        <form method="POST" action="<?= base_url('auth') ?>">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" placeholder="Masukkan" name="username" required>
          </div>
          <div class="mb-3 form-password-toggle">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" id="loginPassword" placeholder="Masukkan" name="password" required>
            <i class="bi bi-eye-slash toggle-password mt-3" onclick="togglePassword('loginPassword', this)"></i>
          </div>
          <center>
            <div class="form-group">
              <?= $widget ?>
              <?= $script ?>
            </div>
          </center>
          <br>
          <button type="submit" class="btn btn-green w-100">Login</button>
        </form>
      </div>

      <!-- Register Tab -->
      <div class="tab-pane fade" id="register" role="tabpanel">
        <form method="POST" action="<?= base_url('auth/registrasi') ?>">
          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input name="nama_pegawai" type="text" class="form-control" placeholder="Nama lengkap">
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="email@example.com">
          </div>
          <div class="mb-3">
            <label class="form-label">No Telepon</label>
            <input type="telepone" name="telepone" class="form-control" placeholder="0812xxxxxxxx">
          </div>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Username">
          </div>
          <div class="mb-3 form-password-toggle">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="registerPassword" placeholder="Password">
            <i class="bi bi-eye-slas h toggle-password mt-4" onclick="togglePassword('registerPassword', this)"></i>
          </div>
          <button type="submit" class="btn btn-green w-100">Daftar</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Script Toggle Password & Captcha -->
  <script>
    function togglePassword(fieldId, icon) {
      const input = document.getElementById(fieldId);
      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
      } else {
        input.type = "password";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
      }
    }
  </script>
</body>

</html>