<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Fruitables - Vegetable</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?= base_url('assets/template/') ?>lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/template/') ?>lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?= base_url('assets/template/') ?>css/bootstrap.min.css" rel="stylesheet">

    <!-- template Stylesheet -->
    <link href="<?= base_url('assets/template/') ?>css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar start -->
    <div class="container-fluid fixed-top">
        <div class="container topbar bg-primary d-none d-lg-block">
            <div class="d-flex justify-content-between">
                <div class="top-info ps-2">
                    <small class="me-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i> <a href="#" class="text-white">Jakarta</a></small>
                    <small class="me-3"><i class="fas fa-envelope me-2 text-secondary"></i><a href="#" class="text-white">widya0000@gmail.com</a></small>
                </div>
            </div>
        </div>
        <div class="container px-0">
            <nav class="navbar navbar-light bg-white navbar-expand-xl shadow-sm py-3" style="border-radius: 40px;">
                <a href="<?= base_url('widya') ?>" class="navbar-brand d-flex align-items-center">
                    <h1 class="text-primary h4 mb-0">Fruitables</h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-primary"></span>
                </button>
                <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <?php if ($this->session->userdata('role') == 1) { ?>
                            <li class="nav-item">
                                <a href="<?= base_url('widya') ?>" class="nav-link active">Home</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('widya/produk') ?>" class="nav-link"> Kelola Produk</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('widya/transaksi_masuk') ?>" class="nav-link">Pesanan Masuk</a>
                            </li>
                        <?php   } else { ?>
                            <li class="nav-item">
                                <a href="<?= base_url('widya') ?>" class="nav-link active">Home</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('widya/riwayat') ?>" class="nav-link">Riwayat</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('widya/cart') ?>" class="nav-link">Keranjang</a>
                            </li>
                        <?php  } ?>

                    </ul>
                    <div class="d-flex align-items-center">
                        <!-- Keranjang -->
                        <?php if ($this->session->userdata('role') == 1) { ?>
                        <?php   } else { ?>
                            <a href="<?= base_url('widya/cart') ?>" class="btn btn-outline-primary position-relative me-3">
                                <i class="fa fa-shopping-bag fa-lg"></i>
                                <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    0
                                </span>
                            </a>
                        <?php  } ?>
                        <!-- Profil Dropdown -->
                        <div class="dropdown">

                            <a href="#" class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user me-2"></i>
                                <?= $this->session->userdata('username'); ?>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="<?= base_url('auth/logout') ?>"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
        </div>

    </div>

    <!-- Navbar End -->