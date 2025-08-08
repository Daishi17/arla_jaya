<?php $this->load->view('arla/landing/header'); ?>
<img src="<?= base_url('assets/logo.png') ?>" alt="Background Logo" class="background-logo">

<!-- Background Three.js -->
<!-- <canvas id="vanta-bg"></canvas> -->

<?php $this->load->view('arla/landing/navbar'); ?>

<!-- Subtab -->
<div class="border-top border-bottom bg-white py-2">
    <div class="container-fluid px-4 nav-subtabs d-flex gap-4 align-items-center">
        <a href="<?= base_url('arla') ?>" class="d-flex align-items-center gap-1"><i class="bi bi-house-door"></i> Home</a>
        <a href="<?= base_url('arla/tentang_kami') ?>" class="d-flex align-items-center gap-1"><i class="bi bi-info-circle"></i> Tentang Kami</a>
    </div>
</div>

<!-- Carousel -->
<div class="container mt-4">
    <div class="row g-3">
        <!-- Carousel besar di kiri -->
        <div class="col-md-9">
            <div id="carouselPromo" class="carousel slide rounded overflow-hidden" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php $no = 1;
                    foreach ($banner_slide as $key => $value) { ?>
                        <?php if ($no == 1) { ?>
                            <div class="carousel-item active">
                                <img src="<?= base_url('foto_iklan/') . $value['foto'] ?>" class="d-block w-100 carousel-img" alt="Promo Besar 1">
                            </div>
                        <?php } else { ?>
                            <div class="carousel-item">
                                <img src="<?= base_url('foto_iklan/') . $value['foto'] ?>" class="d-block w-100 carousel-img" alt="Promo Besar 1">
                            </div>
                        <?php  }  ?>

                    <?php  } ?>
                </div>
                <!-- Tombol sebelah kiri -->
                <button class="carousel-control-prev custom-carousel-btn" type="button" data-bs-target="#carouselPromo" data-bs-slide="prev">
                    <i class="bi bi-chevron-left fs-3 text-black"></i>
                </button>

                <!-- Tombol sebelah kanan -->
                <button class="carousel-control-next custom-carousel-btn" type="button" data-bs-target="#carouselPromo" data-bs-slide="next">
                    <i class="bi bi-chevron-right fs-3 text-black"></i>
                </button>

            </div>
        </div>

        <!-- Gambar kecil di kanan -->
        <div class="col-md-3 d-flex flex-column justify-content-between">
            <?php $no = 1;
            foreach ($banner_kanan as $key => $value) { ?>
                <?php if ($no == 1) { ?>
                    <div class="mb-3">
                        <img src="<?= base_url('assets/iconku/slide3.png') ?>" class="img-fluid rounded w-100" alt="Promo Kecil 1">
                    </div>
                <?php } else { ?>
                    <div>
                        <img src="<?= base_url('assets/iconku/slide2.png') ?>" class="img-fluid rounded w-100" alt="Promo Kecil 2">
                    </div>
                <?php  }  ?>
            <?php  } ?>
        </div>
    </div>
    <br>

    <div class="row">
        <br>
        <p>
            <i> Arla Jaya Toner merupakan distributor cartridge, toner dan tinta berpengalaman dengan akses toko offline dan online dengan jangkauan seluruh wilayah Indonesia. Kami melayani jual beli tinta, toner, dan cartridge baru dan bekas.</i>
        </p>
        <!-- HTML -->

    </div>
    <div class="row">

        <div class="promo-section">
            <h3 class="mb-0 fw-bold">Layanan Kami</h3>
            <img src="<?= base_url('assets/iconku/produk.png') ?>" alt="Promo" class="promo-corner">
        </div>
    </div>
    <div class="row">
        <section class="our-services py-5">
            <div class="container">
                <h2 class="text-center fw-bold mb-4">Layanan Kami</h2>
                <div class="swiper layananKamiSwiper">
                    <div class="swiper-wrapper">
                        <?php foreach ($layanan as $key => $value) { ?>
                            <div class="swiper-slide">
                                <div class="card-service card d-flex flex-column h-100 border-0 shadow-sm rounded-4 overflow-hidden fade-in">
                                    <a target="_blank" href="<?= base_url('arla/detail_layanan/') . $value['id_layanan'] ?>">
                                        <img src="<?= base_url('foto_iklan/' . $value['foto']) ?>" alt="Layanan <?= $value['deskripsi'] ?>" class="img-fluid w-100" style="height: 220px; object-fit: cover;">
                                    </a>
                                    <div class="p-3 text-center mt-auto">
                                        <h6 class="fw-semibold text-dark mb-0"><?= $value['deskripsi'] ?></h6>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>

                    <!-- Navigasi -->
                    <div class="swiper-button-next custom-swiper-button"></div>
                    <div class="swiper-button-prev custom-swiper-button"></div>

                    <!-- Pagination -->
                    <br>
                    <br>
                    <div class="swiper-pagination custom-swiper-pagination mt-5"></div>
                </div>

            </div>
        </section>
    </div>
    <br>
    <div class="row">
        <div class="promo-section">
            <h3 class="mb-0 fw-bold">Produk Kami</h3>
            <img src="<?= base_url('assets/iconku/shop.png') ?>" alt="Promo" class="promo-corner">
        </div>
    </div>
    <div class="row">
        <!-- HTML -->
        <div class="official-store-container text-center my-5">
            <div class="official-store-list d-flex justify-content-center gap-4 flex-wrap">
                <div class="store-item text-center">
                    <img src="<?= base_url('assets/iconku/toshiba.png') ?>" alt="Lazada" class="store-logo">
                </div>
                <div class="store-item text-center">
                    <img src="<?= base_url('assets/iconku/Panasonic.png') ?>" alt="Tokopedia" class="store-logo">
                </div>
                <div class="store-item text-center">
                    <img src="<?= base_url('assets/iconku/hp.png') ?>" alt="Shopee" class="store-logo">
                </div>
                <div class="store-item text-center">
                    <img src="<?= base_url('assets/iconku/fuji.png') ?>" alt="Lazada" class="store-logo">
                </div>
                <div class="store-item text-center">
                    <img src="<?= base_url('assets/iconku/brother.png') ?>" alt="Lazada" class="store-logo">
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="promo-section">
            <h3 class="mb-0 fw-bold">Kepuasan Pelanggan</h3>
            <img src="<?= base_url('assets/iconku/produk.png') ?>" alt="Promo" class="promo-corner">
        </div>
    </div>
    <br>
    <div class="row">
        <div class="testimonial-section">
            <div class="testimonial-slider">
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p>Harga jual cartridge dan toner bekasnya sangat tinggi, sangat menguntungkan.</p>
                    <div class="user-info">
                        <img src="https://i.pravatar.cc/50?img=1" alt="Andi">
                        <div class="user-details">
                            <div class="user-name">Hari Pramono
                            </div>
                            <div class="user-address">Bekasi, Indonesia</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p>Produk dan Pelayanan sangat baik, kedepannya akan berlangganan Arla Jaya!</p>
                    <div class="user-info">
                        <img src="https://i.pravatar.cc/50?img=2" alt="Maya">
                        <div class="user-details">
                            <div class="user-name">Firman</div>
                            <div class="user-address">Jakarta Selatan, Indonesia</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="stars">★★★★☆</div>
                    <p>Harga yang ditawarkan Arla Jaya sangat bersaing, Excellent !!! <br>
                    </p>
                    <br>
                    <div class="user-info">
                        <img src="https://i.pravatar.cc/50?img=3" alt="Budi">
                        <div class="user-details">
                            <div class="user-name">Mario</div>
                            <div class="user-address">Cilegon, Indonesia</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="stars">★★★★★</div>
                    <p>Harga jual cartridge dan toner bekasnya sangat tinggi, sangat menguntungkan.</p>
                    <div class="user-info">
                        <img src="https://i.pravatar.cc/50?img=1" alt="Andi">
                        <div class="user-details">
                            <div class="user-name">Hari Pramono
                            </div>
                            <div class="user-address">Bekasi, Indonesia</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


</div>
<!-- Tombol WhatsApp Melayang -->
<button class="wa-floating-btn" data-bs-toggle="modal" data-bs-target="#waModal">
    <img src="<?= base_url('assets/iconku/wa.png') ?>" alt="WhatsApp" width="80">
</button>

<!-- Modal Chat WhatsApp -->

<?php $this->load->view('arla/landing/footer'); ?>