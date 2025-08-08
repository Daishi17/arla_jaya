<style>
  .main-sidebar {
    color: #B0C4DE;
    border-radius: 35px;
    animation: slideInLeft 0.8s ease-in-out;
    box-shadow: 0 0 15px rgba(0, 33, 71, 0.5);
    opacity: 0.9;
    /* perbaiki opacity 90 ke 0.9 */
    animation-fill-mode: forwards;

    height: 100vh;
    /* Penuh tinggi viewport */
    overflow-y: auto;
    /* Scroll vertical jika konten overflow */
    position: fixed;
    /* Biasanya sidebar fixed agar selalu di posisi kiri */
    top: 0;
    left: 0;
    width: 260px;
    /* Atur lebar sidebar sesuai kebutuhan */
    background-color: white;
    /* Bisa ditambahkan agar background jelas */

    /* Sembunyikan scrollbar untuk Webkit */
    scrollbar-width: none;
    /* Firefox */
    -ms-overflow-style: none;
    z-index: 999;
    /* Internet Explorer 10+ */
  }

  .main-sidebar::-webkit-scrollbar {
    display: none;
    /* Chrome, Safari, Edge */
  }

  @media (max-width: 768px) {
    .main-sidebar {
      position: fixed;
      top: 0;
      left: -300px;
      /* sembunyikan di luar layar */
      width: 260px;
      height: 100vh;
      transition: left 0.3s ease;
      z-index: 9999;
      animation: slideInLeft 0.8s ease-in-out;

    }

    .main-sidebar.active {
      left: 0;
      /* tampilkan sidebar */
    }
  }


  @keyframes slideInLeft {
    0% {
      transform: translateX(-50px);
      opacity: 0;
    }

    100% {
      transform: translateX(0);
      opacity: 1;
    }
  }

  .sidebar-brand img {
    margin-top: 20px;
    width: 200px;
    transition: transform 0.3s ease;
  }

  .sidebar-brand img:hover {
    transform: scale(1.05);
  }

  .sidebar-menu li a:hover img {
    transform: scale(1.1);
    filter: drop-shadow(0 0 3px #FFD700);
  }
</style>

<div class="main-sidebar sidebar-style-2">
  <aside id="sidebar-wrapper">
    <div class="sidebar-brand">
      <h3><a href=""><img src="<?= base_url('assets/iconku/arla.png') ?>" alt="Logo"></a></h3>
    </div>
    <center>
      <br>
      <label class="kanit-light" style="font-size:20px;color: #002147;">ARLA </label>
      <label class="kanit-light" style="font-size:20px;color: #FFD700;">JAYA</label>
      <label class="kanit-light" style="font-size:20px;color: #002147;"> TONER</label>
    </center>
    <div class="user-item">
      <img alt="image" src="<?= base_url('foto_iklan/') . $this->session->userdata('foto') ?>" class="img-fluid" style="width:140px;height:80px;">
      <div class="user-details">
        <div class="user-name"><?= $this->session->userdata('nama_pegawai') ?></div>
      </div>
    </div>
    <hr>
    <ul class="sidebar-menu">

      <li class="menu-header">Master Data</li>
      <li class="nav-item dropdown">
        <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
          <i class="fas fa-database"></i>
          <span>Master Data</span>
        </a>
        <ul class="dropdown-menu">
          <li>
            <a class="nav-link" href="<?= base_url('arla/layanan_kami') ?>">
              <i class="fas fa-concierge-bell"></i> Layanan Kami
            </a>
          </li>
          <li>
            <a class="nav-link" href="<?= base_url('arla/banner') ?>">
              <i class="fas fa-image"></i> Banner
            </a>
          </li>

        </ul>
      <li>
        <a class="nav-link" href="<?= base_url('arla/kepuasan_pelanggan') ?>">
          <i class="fas fa-image"></i> Kepuasan Pelanggan
        </a>
      </li>
      </li>
    </ul>

    <br><br>
  </aside>
</div>