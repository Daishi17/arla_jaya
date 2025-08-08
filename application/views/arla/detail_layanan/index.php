<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ARLA JAYA TONER</title>
    <link rel="icon" href="https://i0.wp.com/www.arlajayatoner.com/wp-content/uploads/2021/06/cropped-fav-arla.png?fit=192%2C192&#038;ssl=1" sizes="192x192" />
    <link rel="apple-touch-icon" href="https://i0.wp.com/www.arlajayatoner.com/wp-content/uploads/2021/06/cropped-fav-arla.png?fit=180%2C180&#038;ssl=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <!-- Di <head> -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />


    <style>
        .modal-content {
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: linear-gradient(90deg, #7b0000, #d50000);
        }

        #modalImage {
            border: 1px solid #ddd;
            padding: 10px;
            background-color: #fff;
            max-height: 300px;
        }

        .bg-gradient-primary {
            background: linear-gradient(90deg, #7b0000, #d50000);
            /* biru soft */
        }

        #productDetailModal .modal-content {
            transition: transform 0.3s ease;
        }

        #productDetailModal .modal-content:hover {
            transform: scale(1.005);
        }

        #wa-button img {
            transition: transform 0.3s ease;
        }

        #wa-button img:hover {
            transform: scale(1.1);
        }

        .wa-floating-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1050;
            background-color: transparent;
            border: none;
            cursor: pointer;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .wa-floating-btn:hover {
            transform: scale(1.1) rotate(10deg);
        }

        /* Modal tambahan jika ingin warna dan radius lebih halus */
        .modal-content {
            border-radius: 20px;
            overflow: hidden;
        }

        .modal-header {
            border-bottom: none;
        }

        .brand {
            font-weight: bold;
            color: #000;
            margin-bottom: 5px;
        }

        .title {
            font-size: 14px;
            color: #000;
            margin-bottom: 5px;
        }

        .price {
            font-size: 16px;
            color: #000;
            font-weight: bold;
        }

        body {
            font-family: 'Poppins', sans-serif;
        }

        /* Top Navbar */
        .top-navbar-arla {
            background: linear-gradient(90deg, #7b0000, #d50000);
            animation: slideBg 15s linear infinite;
            color: white;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 6px 0;
        }

        .arla-nav-link {
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .arla-nav-link i {
            color: #ffc107;
        }

        .arla-nav-link:hover {
            color: #ffc107;
            transform: translateY(-1px);
        }

        @keyframes slideBg {
            0% {
                background-position: 0% 50%;
            }

            100% {
                background-position: 100% 50%;
            }
        }

        /* Navbar Utama */
        .navbar .btn-outline-primary {
            border-color: #d50000;
            color: #d50000;
        }

        .navbar .btn-outline-primary:hover {
            background-color: #d50000;
            color: white;
        }

        .navbar .btn-primary {
            background-color: #d50000;
            border: none;
        }

        .navbar .btn-primary:hover {
            background-color: #a60000;
        }

        /* Rounded Search Bar */
        .form-control.custom-search {
            border-radius: 50px;
            max-width: 50%;
            padding-left: 1rem;
            font-size: 0.9rem;
        }

        .input-group-text {
            border-radius: 50px 0 0 50px;
        }

        /* Subtab Links */
        .nav-subtabs a {
            color: #333;
            font-weight: 500;
            text-decoration: none;
            transition: 0.3s;
        }

        .nav-subtabs a:hover {
            color: #d50000;
        }

        /* Carousel */
        .carousel-item {
            height: 420px;
            color: white;
        }

        .slide-blue {
            background: linear-gradient(to right, #007BFF, #00BFFF);
        }

        .slide-purple {
            background: #6f42c1;
        }

        .slide-dark {
            background: #1a1a1a;
        }

        .promo-content {
            padding: 2rem;
        }

        .promo-title {
            font-size: 2rem;
            font-weight: bold;
        }

        .diskon-box {
            background: white;
            color: black;
            border-radius: 50px;
            padding: 0.5rem;
            margin: 0.3rem 0;
            display: inline-block;
            font-size: 0.9rem;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            filter: invert(1);
        }



        .btn {
            border-radius: 50px;
        }
    </style>
    <style>
        #carouselPromo {
            border-radius: 20px;
            overflow: hidden;
        }

        #carouselPromo img {
            border-radius: 20px;
        }

        .carousel-img {
            height: 500px;
            /* Sesuaikan tinggi di sini */
            object-fit: cover;
            /* Crop gambar agar proporsional */
            border-radius: 0.5rem;
        }

        .carousel-inner,
        .carousel-item {
            height: 350px;
            /* Sesuaikan tinggi sama seperti gambar */
        }

        .custom-carousel-btn {
            width: 45px;
            height: 45px;
            background-color: rgba(255, 255, 255, 0.92);
            border: none;
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s ease;
        }

        .custom-carousel-btn:hover {
            background-color: rgba(255, 255, 255, 0.92);
            color: black;
        }

        .carousel-control-prev {
            left: 10px;
        }

        .carousel-control-next {
            right: 10px;
        }
    </style>

    <style>
        /* CSS */
        .official-store-container {
            max-width: 100%;
            margin: 20px;
            font-family: sans-serif;
            position: relative;
        }

        .official-store-container h3 {
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .official-store-list {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            padding-bottom: 10px;
        }

        .store-item {
            min-width: 120px;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 10px;
            text-align: center;
            background-color: #fff;
            box-shadow: 0 0 4px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }

        .store-item:hover {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .store-item img {
            width: 100%;
            height: 60px;
            object-fit: contain;
            margin-bottom: 8px;
        }

        .store-item p {
            font-size: 0.9rem;
            margin: 0;
        }

        .lihat-semua {
            position: absolute;
            right: 0;
            top: 0;
            font-size: 0.85rem;
            color: #007bff;
            text-decoration: none;
        }

        .store-logo {
            width: 80px;
            height: auto;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .store-logo:hover {
            transform: scale(1.1);
        }
    </style>
    <style>
        .info-arla-container {
            max-width: 100%;
            margin: 50px auto;
            background: linear-gradient(to right, #ffffff, #f9f9f9);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            font-family: 'Segoe UI', sans-serif;
            color: #333;
        }

        .info-arla-container h2 {
            font-size: 32px;
            color: #007BFF;
        }

        .info-arla-container p {
            font-size: 18px;
        }

        .info-arla-container ul {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        .info-arla-container ul li {
            font-size: 16px;
            margin: 8px 0;
            padding-left: 25px;
            position: relative;
            text-align: left;
        }

        .info-arla-container ul li::before {
            content: "✔";
            color: #28a745;
            position: absolute;
            left: 0;
            top: 0;
        }

        .info-arla-highlight {
            font-weight: bold;
            color: #dc3545;
        }
    </style>

    <style>
        .section-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .product-section {
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        .promo-banner {
            width: 200px;
            padding: 20px;
            background: linear-gradient(135deg, #7b0000, #d50000, #f6971cff);
            border-radius: 20px;
            text-align: center;
            font-weight: bold;
            font-size: 1rem;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .promo-banner img {
            max-width: 100%;
            margin-top: 10px;
        }

        .product-list {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            padding-bottom: 10px;
        }

        .product-card {
            background-color: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.27);
            width: 160px;
            flex-shrink: 0;
            padding: 16px;
            position: relative;
        }

        .product-card .bi-heart {
            position: absolute;
            top: 12px;
            right: 12px;
            font-size: 1.2rem;
            color: #aaa;
        }

        .product-card img {
            width: 100%;
            height: 120px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        .product-card .brand {
            font-size: 0.75rem;
            color: #888;
        }

        .product-card .title {
            font-size: 0.85rem;
            font-weight: 600;
            height: 40px;
            overflow: hidden;
        }

        .product-card .price {
            color: #000;
            font-weight: bold;
            margin-top: 6px;
        }

        .lihat-semua {
            text-align: right;
            margin-top: -30px;
            margin-bottom: 10px;
        }

        .lihat-semua a {
            font-size: 0.85rem;
            color: #444;
            text-decoration: none;
        }

        .lihat-semua a:hover {
            text-decoration: underline;
        }

        /* Scrollbar */
        .product-list::-webkit-scrollbar {
            height: 6px;
        }

        .product-list::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 3px;
        }

        .watermark-logo {
            position: absolute;
            top: -30px;
            right: 0px;
            width: 40px;
            height: auto;
            opacity: 0.4;
            pointer-events: none;
        }

        .promo-header {
            display: flex;
            align-items: center;
            gap: 10px;
            /* jarak antara icon dan teks */
            justify-content: center;
            /* untuk memusatkan ke tengah halaman */
        }

        .promo-header img.promo-icon {
            width: 150px;
            height: 150px;
            object-fit: contain;
        }
    </style>

    <style>
        .promo-section {
            position: relative;
            background: linear-gradient(90deg, #ed5f3f 0%, #f19b59 100%);
            padding: 30px;
            border-radius: 10px;
            overflow: hidden;
            color: white;
        }

        /* Untuk teks agar tidak tertimpa gambar */
        .promo-section h3 {
            position: relative;
            z-index: 2;
            margin: 0;
        }

        /* Gambar watermark di pojok kanan */
        .promo-corner {
            position: absolute;
            top: 5px;
            right: 10px;
            width: 120px;
            /* Ganti sesuai ukuran yang pas */
            height: auto;
            opacity: 1;
            pointer-events: none;
        }


        @media (max-width: 768px) {
            .promo-section {
                flex-direction: column;
                text-align: center;
            }

            .promo-icon {
                margin-top: 15px;
            }
        }
    </style>

    <style>
        .testimonial-section {
            padding: 1rem;
            background-color: #f9f9f9;
            border-radius: 12px;
            overflow-x: auto;
        }

        .testimonial-slider {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            padding-bottom: 10px;
        }

        .testimonial-slider::-webkit-scrollbar {
            height: 8px;
        }

        .testimonial-slider::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }

        .testimonial-card {
            flex: 0 0 250px;
            background: white;
            padding: 1rem;
            border-radius: 10px;
            /* box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1); */
            scroll-snap-align: start;
            transition: transform 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-4px);
        }

        .stars {
            color: #fbbf24;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .user {
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 1rem;
            color: #555;
        }

        .testimonial-section {
            padding: 2rem 0;
            background-color: #f8f9fa;
            overflow-x: auto;
            white-space: nowrap;
        }

        .testimonial-slider {
            display: flex;
            gap: 1rem;
            padding: 1rem;
        }

        .testimonial-card {
            display: inline-block;
            width: 300px;
            background-color: white;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            text-align: left;
            white-space: normal;
            flex-shrink: 0;
            position: relative;
        }

        .testimonial-card img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
            margin-right: 0.75rem;
        }

        .testimonial-card .user-info {
            display: flex;
            align-items: center;
            margin-top: 1rem;
        }

        .testimonial-card .user-details {
            display: flex;
            flex-direction: column;
        }

        .testimonial-card .user-name {
            font-weight: bold;
            font-size: 0.95rem;
        }

        .testimonial-card .user-address {
            font-size: 0.85rem;
            color: #666;
        }

        .testimonial-card .stars {
            color: gold;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }
    </style>

    <style>
        .card-service {
            background: #fff;
            border-radius: 1rem;
            transition: 0.3s;
        }

        .card-service:hover {
            transform: translateY(-5px);
        }

        .card-service img {
            transition: 0.3s;
        }

        .card-service:hover img {
            filter: none;
        }

        .swiper-slide {
            padding: 10px;
        }
    </style>
    <style>
        /* Gaya panah */
        .custom-swiper-button {
            background-color: rgba(0, 0, 0, 0.6);
            color: #fff;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: background 0.3s;
            z-index: 10;
        }

        .custom-swiper-button:hover {
            background-color: #f68b1e;
            color: white;
        }

        /* Agar tombol berada di tengah secara vertikal */
        .swiper-button-next,
        .swiper-button-prev {
            top: 45%;
        }

        /* Pagination bulat */
        .custom-swiper-pagination .swiper-pagination-bullet {
            background-color: #ccc;
            opacity: 1;
            width: 10px;
            height: 10px;
            margin: 0 5px;
            transition: 0.3s;
        }

        .custom-swiper-pagination .swiper-pagination-bullet-active {
            background-color: #f68b1e;
            width: 14px;
            height: 14px;
        }

        #vanta-bg {
            position: fixed;
            top: 0;
            left: 0;
            z-index: -2;
        }

        .content {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            color: white;
            text-align: center;
            background: rgba(233, 4, 4, 1);
            /* Optional overlay */
        }

        .logo {
            width: 300px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 3rem;
            margin: 0;
        }

        p {
            font-size: 1.2rem;
            max-width: 600px;
        }

        .background-logo {
            position: fixed;
            top: 50%;
            left: 50%;
            width: 600px;
            /* ubah sesuai kebutuhan */
            transform: translate(-50%, -50%);
            opacity: 0.40;
            /* supaya transparan */
            z-index: -1;
            pointer-events: none;
            /* agar tidak mengganggu klik */
        }
    </style>
</head>

<body>
    <img src="<?= base_url('assets/iconku/arla.png') ?>" alt="Background Logo" class="background-logo">

    <!-- Background Three.js -->
    <!-- <canvas id="vanta-bg"></canvas> -->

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
                <img src="<?= base_url('assets/iconku/arla.png') ?>" alt="Arla Logo" width="160" />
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

    <!-- Subtab -->
    <div class="border-top border-bottom bg-white py-2">
        <div class="container-fluid px-4 nav-subtabs d-flex gap-4 align-items-center">
            <a href="<?= base_url('arla') ?>" class="d-flex align-items-center gap-1"><i class="bi bi-house-door"></i> Home</a>
            <a href="<?= base_url('arla/tentang_kami') ?>" class="d-flex align-items-center gap-1"><i class="bi bi-info-circle"></i> Tentang Kami</a>
        </div>
    </div>

    <!-- Carousel -->
    <div class="container mt-4">
        <div class="row">
            <div class="promo-section">
                <h3 class="mb-0 fw-bold">Layanan <?= $layanan2['deskripsi'] ?></h3>
                <img src="<?= base_url('assets/iconku/produk.png') ?>" alt="Promo" class="promo-corner">
            </div>
        </div>
        <br>
        <div class="row">
            <div class="card shadow-sm p-4 mb-4">
                <div class="card-body">
                    <h3 class="card-title fw-bold mb-2"><?= $layanan2['deskripsi'] ?></h3>
                    <p class="card-subtitle text-muted mb-3">
                        Posted on
                        <?php
                        $tanggal = $layanan2['time_data'];
                        echo date('F j, Y', strtotime($tanggal));
                        ?>
                        by <strong>Arla</strong>
                    </p>
                    <p class="card-text"><?= $layanan2['sub_deskripsi'] ?></p>
                </div>
            </div>

        </div>
        <br>
        <div class="d-flex align-items-center gap-2 mt-3">
            <span class="fw-semibold me-2">Share this:</span>

            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>"
                target="_blank" class="btn btn-sm btn-primary">
                <i class="fab fa-facebook-f"></i>
            </a>

            <a href="https://twitter.com/intent/tweet?url=<?= urlencode(current_url()) ?>"
                target="_blank" class="btn btn-sm btn-info text-white">
                <i class="fab fa-twitter"></i>
            </a>

            <a href="https://wa.me/?text=<?= urlencode(current_url()) ?>"
                target="_blank" class="btn btn-sm btn-success">
                <i class="fab fa-whatsapp"></i>
            </a>
        </div>

        <hr>
        <div class="row">
            <section class="our-services py-5">
                <div class="container">
                    <div class="swiper layananKamiSwiper">
                        <div class="swiper-wrapper">
                            <?php foreach ($layanan as $key => $value) { ?>
                                <div class="swiper-slide">
                                    <div class="card-service text-center shadow-lg p-4 rounded bg-white">
                                        <a target="_blank" href="<?= base_url('arla/detail_layanan/') . $value['id_layanan'] ?>">
                                            <img src="<?= base_url('foto_iklan/' . $value['foto']) ?>" alt="Pengiriman" class="img-fluid mb-3" style="max-width: 100%; height: auto;">
                                        </a>
                                        <h5><?= $value['deskripsi'] ?></h5>
                                    </div>
                                </div>
                            <?php  } ?>
                        </div>
                        <!-- Navigasi panah -->
                        <div class="swiper-button-next custom-swiper-button"><i class="fa fa-chevron-right"></i></div>
                        <div class="swiper-button-prev custom-swiper-button"><i class="fa fa-chevron-left"></i></div>

                        <!-- Pagination bulatan -->
                        <div class="swiper-pagination custom-swiper-pagination mt-4"></div>

                    </div>
                </div>
            </section>
        </div>

        <br>
        <div class="card shadow-lg border-0">
            <div class="card-body">
                <div style="background: linear-gradient(90deg, #ed5f3f 0%, #f19b59 100%);" class="card-header">
                    <h3 class="text-white card-title mb-4">
                        Leave a Reply
                    </h3>
                </div>
                <form action="<?= base_url('arla/kirim_komentar') ?>" method="post" class="shadow-sm p-4 rounded bg-light">
                    <input type="hidden" name="id_layanan" value="<?= $layanan2['id_layanan'] ?>">
                    <div class="row">
                        <!-- Comment -->
                        <div class="col-12 mb-3">
                            <label for="comment" class="form-label">
                                <i class="bi bi-pencil-square me-1 text-secondary"></i>Comment *
                            </label>
                            <textarea class="form-control" id="comment" name="comment" rows="5" required></textarea>
                        </div>

                        <!-- Name -->
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">
                                <i class="bi bi-person-fill me-1 text-secondary"></i>Name *
                            </label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope-fill me-1 text-secondary"></i>Email *
                            </label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <!-- Website -->
                        <div class="col-12 mb-4">
                            <label for="website" class="form-label">
                                <i class="bi bi-globe me-1 text-secondary"></i>Website
                            </label>
                            <input type="url" class="form-control" id="website" name="website">
                        </div>

                        <!-- Submit -->
                        <div class="col-12">
                            <button type="submit" style="background: linear-gradient(90deg, #ed5f3f 0%, #f19b59 100%);" class="btn w-100">
                                <i class="bi bi-send-fill me-1"></i>Post Comment
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <br>
        <style>
            .card-text {
                font-size: 0.95rem;
                color: #555;
            }

            .carousel-control-prev,
            .carousel-control-next {
                top: 50%;
                transform: translateY(-50%);
                width: 40px;
                height: 40px;
                background-color: rgba(0, 0, 0, 0.2);
                border-radius: 50%;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            }

            .carousel-control-prev-icon,
            .carousel-control-next-icon {
                filter: invert(1);
            }
        </style>

        <div class="row">
            <div class="promo-section">
                <h3 class="mb-0 fw-bold">Komentar Layanan</h3>
                <img src="<?= base_url('assets/iconku/produk.png') ?>" alt="Promo" class="promo-corner">
            </div>
        </div>
        <br>
        <div id="carouselKomentar" class="carousel slide" style="margin-top: -100px;" data-bs-ride="carousel">
            <div class="carousel-inner">

                <?php foreach ($this->Widya_model->getKomentar($layanan2['id_layanan']) as $i => $k): ?>
                    <div class="carousel-item <?= $i == 0 ? 'active' : '' ?>">
                        <div class="card shadow-sm border-0 mx-auto" style="max-width: 600px;margin-top:100px">
                            <div class="card-body d-flex">
                                <!-- Avatar Static -->
                                <img src="<?= base_url('foto_iklan/three-friends.gif') ?>" alt="User" class="rounded-circle me-3" width="60" height="60">

                                <div>
                                    <h5 class="card-title mb-1"><?= htmlspecialchars($k->name) ?></h5>
                                    <p class="card-text small"><?= nl2br(htmlspecialchars($k->comment)) ?></p>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar me-1"></i><?= date("F d, Y", strtotime($k->created_at)) ?>
                                        · <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($k->email) ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>

            <!-- Control Tombol -->
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselKomentar" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselKomentar" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>
    <!-- Tombol WhatsApp Melayang -->
    <button class="wa-floating-btn" data-bs-toggle="modal" data-bs-target="#waModal">
        <img src="<?= base_url('assets/iconku/wa.png') ?>" alt="WhatsApp" width="80">
    </button>

    <!-- Modal Chat WhatsApp -->

    <footer style="background: linear-gradient(90deg, #ed5f3f 0%, #f19b59 100%); color: #fff; padding: 50px 20px; position: relative;">
        <div style="max-width: 1200px; margin: auto; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 30px;">

            <!-- Logo dan deskripsi -->
            <div style="flex: 1 1 300px;">
                <img src="<?= base_url('assets/iconku/arla.png') ?>" alt="Arla Logo" width="160" />
                <p style="margin-top: 15px; font-size: 15px; line-height: 1.6;">
                    Arla Jaya Toner merupakan distributor cartridge, toner dan tinta berpengalaman dengan akses toko offline dan online dengan jangkauan seluruh wilayah Indonesia. Kami melayani jual beli tinta, toner, dan cartridge baru dan bekas. Selain itu, kami juga menerima cartridge, toner dan tinta baru dan bekas dengan jumlah/partai besar dengan layanan pick up terbaik ke lokasi.
                </p>
            </div>

            <!-- Kontak -->
            <div style="flex: 1 1 250px;">
                <h4 style="margin-bottom: 15px;font-size: 15px; color: #ffffffff;">Kontak Kami</h4>
                <p style="font-size: 15px;"><i class="fa fa-map-marker-alt"></i> Komplek Karang Tengah Permai Blok Salam No.7</p>
                <p style="font-size: 15px;"><i class="fa fa-phone"></i> 0812 9844 4406, 0819 1554 8066</p>
                <p style="font-size: 15px;"><i class="fa fa-envelope"></i> info@arlajayatoner.com</p>
            </div>

            <!-- Maps -->
            <div style="flex: 1 1 350px;">
                <h4 style="margin-bottom: 15px; font-size: 15px;color: #ffffffff;">Lokasi Kami</h4>
                <div style="border: 2px solid #444; border-radius: 10px; overflow: hidden;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2530.9273019738316!2d106.71364781512058!3d-6.219802619177214!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f999b8ae958b%3A0x279d376e7191b707!2sArla%20jaya%20com!5e1!3m2!1sid!2sid!4v1753005340053!5m2!1sid!2sid"
                        width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
        <!-- Modal Detail Produk -->
        <div class="modal fade" id="productDetailModal" tabindex="-1" aria-labelledby="productDetailModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="productDetailModalLabel">Detail Produk</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-5 text-center mb-3 mb-md-0">
                                <img id="modalImage" src="" class="img-fluid rounded-3 shadow-sm mb-3" alt="Gambar Produk">
                                <div class="d-flex justify-content-center gap-2 flex-wrap" id="modalThumbnails"></div>
                            </div>
                            <div class="col-md-7">
                                <h4 id="modalTitle" style="color: #000;"></h4>
                                <p id="modalBrand" style="color: #000;" class="text-muted mb-1"></p>
                                <h5 id="modalPrice" style="color: #000;" class="text-success"></h5>
                                <p id="modalDescription" style="color: #000;">Deskripsi lengkap produk akan ditampilkan di sini.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div class="modal fade" id="waModal" tabindex="-1" aria-labelledby="waModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg border-0 rounded-4">
                    <div class="modal-header bg-success text-white rounded-top-4">
                        <h5 class="modal-title" id="waModalLabel">
                            <i class="fab fa-whatsapp me-2"></i> Chat dengan Admin
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <form id="waForm">
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label for="waName" class="form-label">Nama Anda</label>
                                <input type="text" class="form-control" id="waName" placeholder="Masukkan ex: Echa" required>
                            </div>
                            <div class="mb-3">
                                <label for="waName" class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" id="waName" placeholder="ex: 08978201075" required>
                            </div>
                            <div class="mb-3">
                                <label for="waMessage" class="form-label">Pesan</label>
                                <textarea class="form-control" id="waMessage" rows="3" placeholder="Tulis Pesan Anda..." required></textarea>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-success rounded-pill px-4">
                                    <i class="fab fa-whatsapp me-2"></i> Kirim ke WhatsApp
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="official-store-container text-center my-5">
            <div class="official-store-list d-flex justify-content-center gap-4 flex-wrap">
                <div class="store-item text-center">
                    <img src="<?= base_url('assets/iconku/tokopedia.png') ?>" alt="Tokopedia" class="store-logo">
                    <p class="mt-2">Tokopedia</p>
                </div>
                <div class="store-item text-center">
                    <img src="<?= base_url('assets/iconku/shopee.jpg') ?>" alt="Shopee" class="store-logo">
                    <p class="mt-2">Shopee</p>
                </div>
                <div class="store-item text-center">
                    <img src="<?= base_url('assets/iconku/lazada.png') ?>" alt="Lazada" class="store-logo">
                    <p class="mt-2">Lazada</p>
                </div>
                <div class="store-item text-center">
                    <img src="<?= base_url('assets/iconku/arla.png') ?>" alt="Lazada" class="store-logo">
                    <p class="mt-2">Arla Jaya Toner</p>
                </div>
            </div>
        </div>
        <!-- Copyright -->
        <div style="text-align: center; margin-top: 30px; border-top: 1px solid #333; padding-top: 20px; font-size: 14px;">
            &copy; <?= date('Y') ?> Arla Jaya Toner. All Rights Reserved.
        </div>
    </footer>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SwiperJS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- Three.js CDN -->
    <!-- VANTA + Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/three@0.152.2/build/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanta@0.5.24/dist/vanta.net.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper('.layananKamiSwiper', {
            slidesPerView: 1,
            spaceBetween: 10,
            loop: true,
            pagination: {
                el: '.custom-swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                992: {
                    slidesPerView: 3,
                }
            }
        });
    </script>
    <!-- Script animasi -->
    <script>
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({
            canvas: document.getElementById("vanta-bg"),
            alpha: true
        });
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(window.devicePixelRatio);

        const geometry = new THREE.TorusKnotGeometry(10, 3, 100, 16);
        const material = new THREE.MeshStandardMaterial({
            color: 0xff0000,
            metalness: 0.6,
            roughness: 0.2
        });
        const torusKnot = new THREE.Mesh(geometry, material);
        scene.add(torusKnot);

        const pointLight = new THREE.PointLight(0xffffff, 1);
        pointLight.position.set(25, 25, 25);
        scene.add(pointLight);

        camera.position.z = 35;

        function animate() {
            requestAnimationFrame(animate);
            torusKnot.rotation.x += 0.01;
            torusKnot.rotation.y += 0.01;
            renderer.render(scene, camera);
        }

        animate();

        // Responsif
        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });
    </script>
    <script>
        document.getElementById('waForm').addEventListener('submit', function(e) {
            e.preventDefault();
            var name = document.getElementById('waName').value.trim();
            var message = document.getElementById('waMessage').value.trim();

            if (name && message) {
                var encodedMessage = encodeURIComponent("Halo Admin, saya " + name + ".\n" + message);
                var phoneNumber = "6281234567890"; // Ganti sesuai nomor admin
                var waLink = "https://wa.me/" + phoneNumber + "?text=" + encodedMessage;
                window.open(waLink, '_blank');
            }
        });
    </script>

    <script>
        function showProductDetail(el) {
            const image = el.getAttribute('data-image');
            const title = el.getAttribute('data-title');
            const brand = el.getAttribute('data-brand');
            const price = el.getAttribute('data-price');
            const description = el.getAttribute('data-description');
            const thumbnails = JSON.parse(el.getAttribute('data-thumbnails') || '[]');

            document.getElementById('modalImage').src = image;
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalBrand').textContent = brand;
            document.getElementById('modalPrice').textContent = price;
            document.getElementById('modalDescription').textContent = description;

            const thumbnailContainer = document.getElementById('modalThumbnails');
            thumbnailContainer.innerHTML = '';

            thumbnails.forEach(src => {
                const img = document.createElement('img');
                img.src = src;
                img.className = 'img-thumbnail me-1';
                img.style.width = '60px';
                img.style.cursor = 'pointer';
                img.onclick = () => {
                    document.getElementById('modalImage').src = src;
                };
                thumbnailContainer.appendChild(img);
            });

            // Tampilkan modal
            const modal = new bootstrap.Modal(document.getElementById('productDetailModal'));
            modal.show();
        }
    </script>





</body>

</html>