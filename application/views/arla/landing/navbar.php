<!-- Top Bar -->
<div class="top-navbar-arla">
    <div class="container-fluid d-flex justify-content-end align-items-center gap-4 px-4">
        <a href="<?= base_url('arla/cara_pemesanan_kami') ?>" class="arla-nav-link"><i class="bi bi-book me-1"></i> Cara Pemesanan</a>
        <a href="<?= base_url('arla/kontak_kami') ?>" class="arla-nav-link"><i class="bi bi-telephone-fill me-1"></i> Kontak Kami</a>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="#">
            <img src="<?= base_url('assets/logo.png') ?>" alt="Arla Logo" width="100" />
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-3">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-dark" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-list me-1"></i> Layanan Kami
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base_url('arla/kategori_layanan/1') ?>"><i class="bi bi-droplet me-2"></i> Tinta Printer</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('arla/kategori_layanan/2') ?>"><i class="bi bi-disc me-2"></i> Toner Cartridge</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('arla/kategori_layanan/3') ?>"><i class="bi bi-printer me-2"></i> Printer</a></li>
                    </ul>
                </li>
            </ul>
            <!-- Search -->
            <form class="d-flex flex-grow-1 me-3 align-items-center" role="search">
                <div class="input-group w-100">
                    <a href="#" class="btn btn-outline-warning ms-2"><i class="bi bi-search text-muted"></i></a>
                    <input class="form-control custom-search border-start-0" type="search" placeholder="Cari Produk, Tinta Printer, Toner Cartridge, Printer" />
                </div>
            </form>
            <!-- Login/Register -->
            <div class="d-flex align-items-center gap-2">
                <!-- <a href="#" class="btn btn-outline-primary"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</a>
                    <a href="#" class="btn btn-warning"><i class="bi bi-person-plus me-1"></i> Daftar</a> -->
            </div>
        </div>
    </div>
</nav>