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
            /* background: linear-gradient(90deg, #7b0000, #d50000); */
            background: linear-gradient(90deg, #ed5f3f 0%, #f19b59 100%);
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
            height: 100%;
        }

        .card-service:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .card-service h5 {
            min-height: 48px;
            /* atau sesuai tinggi rata-rata teks 1–2 baris */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .swiper-pagination.custom-swiper-pagination {
            margin-top: 500px;
            /* Bisa sesuaikan: 16–32px */
        }

        .card-service img {
            transition: 0.3s;
        }

        .card-service:hover img {
            filter: none;
        }

        .swiper-slide {
            height: auto;
            display: flex;
        }
    </style>
    <style>
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Gaya panah */
        .custom-swiper-button {
            color: #0d6efd;
            background-color: #ffffff;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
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