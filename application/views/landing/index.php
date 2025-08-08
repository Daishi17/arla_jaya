<!doctype html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MUSANTEN &#8211; Musang Teknologi Nusantara</title>
    <link rel='stylesheet' href='https://ostechwp.pixydrops.com/wp-content/plugins/elementor/assets/css/frontend-lite.min.css?ver=3.21.7' media='all' />
    <link rel='stylesheet' id='owl-carousel-css' href='https://ostechwp.pixydrops.com/wp-content/plugins/ostech-addon/assets/vendors/owl-carousel/owl.carousel.min.css?ver=1712146398' media='all' />
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">

    <link rel='stylesheet' id='bootstrap-css' href='https://ostechwp.pixydrops.com/wp-content/themes/ostech/assets/vendors/bootstrap/css/bootstrap.min.css?ver=5.0.0' media='all' />
    <!-- ini forn awesome di ubaha -->
    <link rel='stylesheet' id='fontawesome-css' href='https://ostechwp.pixydrops.com/wp-content/themes/ostech/assets/vendors/fontawesome/css/all.min.css' media='all' />
    <!-- uatam css -->
    <link rel='stylesheet' href='<?= base_url('assets/musang/stylebaru.css') ?>' media='all' />
    <script src="https://ostechwp.pixydrops.com/wp-includes/js/jquery/jquery.min.js?ver=3.7.1" id="jquery-core-js"></script>
    <link rel="icon" href="<?= base_url('assets/iconku/musang.png') ?>" sizes="32x32" />
    <link rel="icon" href="<?= base_url('assets/iconku/musang.png') ?>" sizes="192x192" />
    <link rel="apple-touch-icon" href="<?= base_url('assets/iconku/musang.png') ?>" />
    <meta name="msapplication-TileImage" content="<?= base_url('assets/iconku/musang.png') ?>" />
</head>
<style id='ostech-style-inline-css'>
    :root {}

    .page-header__bg {
        background-image: url(<?= base_url('assets//iconku/bannerslider1.jpeg') ?>);
    }

    .page-header__bg::before {
        background-image: url();
    }

    .preloader .preloader__image {
        background-image: url(<?= base_url('assets/iconku/musanglogo3.png') ?>);
        width: 500px;
        height: 200px;
    }

    .page-header__bg {
        background-image: url(<?= base_url('assets/iconku/slider1.jpg') ?>);
    }
</style>

<style>
    .whatsapp-float {
        position: fixed;
        width: 80px;
        height: 80px;
        bottom: 40px;
        left: 40px;
        background-color: #cf2e2e;
        color: red;
        border-radius: 50px;
        text-align: center;
        font-size: 30px;
        box-shadow: 2px 2px 3px #999;
        z-index: 1000;
    }

    .whatsapp-icon {
        margin-top: 13px;
        width: 50px;
        height: 50px;
    }
</style>

<body class="home page-template page-template-elementor_header_footer page page-id-16 theme-ostech woocommerce-no-js woocommerce-active elementor-default elementor-template-full-width elementor-kit-4 elementor-page elementor-page-16">

    <div id="page" class="site page-wrapper">
        <a href="https://wa.me/+6287871387038" class="whatsapp-float" target="_blank">
            <img src="<?= base_url('assets/iconku/chat.gif') ?>" style="border-radius: 20px;" alt="WhatsApp" class="whatsapp-icon">
        </a>
        <div data-elementor-type="wp-post" data-elementor-id="140" class="elementor elementor-140">
            <div class="elementor-element elementor-element-9f535a1 e-con-full e-flex e-con e-parent" data-id="9f535a1" data-element_type="container">
                <div class="elementor-element elementor-element-bacdd6f elementor-widget elementor-widget-ostech-header" data-id="bacdd6f" data-element_type="widget" data-widget_type="ostech-header.default">
                    <div class="elementor-widget-container">
                        <header class="main-header main-header--one sticky-header sticky-header--normal">
                            <div class="container-fluid">
                                <div class="main-header__inner">
                                    <div class="main-header__logo logo-ostech">
                                        <a href="<?= base_url('landing_musang') ?>/">
                                            <img decoding="async" width="200" height="20" src="<?= base_url('assets/iconku/musang2.png') ?>" alt="Ostech">
                                        </a>
                                    </div>

                                    <nav class="main-header__nav main-menu">
                                        <div class="menu-main-menu-container">
                                            <ul id="menu-main-menu" class="main-menu__list">
                                                <li id="menu-item-28" class="menu-item menu-item-type-post_type menu-item-object-page megamenu-hide menu-item-134"><a href="<?= base_url('landing_musang') ?>" aria-current="page">Home</a>
                                                </li>
                                                <li id="menu-item-45" class="menu-item menu-item-type-post_type menu-item-object-page megamenu-hide menu-item-134"><a href="<?= base_url('landing_musang') ?>/services">Services</a>
                                                </li>
                                                <li id="menu-item-2642" class="menu-item menu-item-type-custom menu-item-object-custom menu-item-has-children megamenu-hide menu-item-2642"><a href="#">Product</a>
                                                    <ul class="sub-menu">
                                                        <?php $no = 1;
                                                        foreach ($product as $key => $value) { ?>
                                                            <li id="menu-item-2174" class="menu-item menu-item-type-post_type menu-item-object-product megamenu-hide menu-item-2174"><a href="<?= base_url('landing_musang/detail_product/') . $value['id_product'] ?>"><?= $value['judul'] ?></a></li>
                                                        <?php } ?>
                                                        <li id="menu-item-2177" class="menu-item menu-item-type-custom menu-item-object-custom megamenu-hide menu-item-2177"><a href="<?= base_url('landing_musang/product') ?>">Our Product</a></li>
                                                    </ul>
                                                </li>
                                                <li id="menu-item-136" class="menu-item menu-item-type-post_type menu-item-object-page megamenu-hide menu-item-134"><a href="<?= base_url('landing_musang/news') ?>">Blog</a>
                                                </li>
                                                <li id="menu-item-134" class="menu-item menu-item-type-post_type menu-item-object-page megamenu-hide menu-item-134"><a href="<?= base_url('landing_musang') ?>/contact/">Contact</a></li>
                                            </ul>
                                        </div>
                                    </nav>
                                    <div class="main-header__right">

                                        <div class="main-header__right__info">
                                            <a href="#" class="search-toggler main-header__right__info__item"><i class="icon-search" aria-hidden="true"></i></a>
                                            <a href="<?= base_url('landing_musang') ?>" class="main-header__right__info__item"><i class="icon-trolley-cart" aria-hidden="true"></i></a>
                                        </div>
                                        <div class="mobile-nav__btn mobile-nav__toggler">
                                            <span></span><span></span><span></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </header>


                        <div class="mobile-nav__wrapper">
                            <div class="mobile-nav__overlay mobile-nav__toggler"></div>
                            <!-- /.mobile-nav__overlay -->
                            <div class="mobile-nav__content">
                                <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

                                <div class="logo-box logo-retina">
                                    <a href="<?= base_url('landing_musang') ?>" aria-label="logo image">
                                        <img decoding="async" width="136" height="45" src="<?= base_url('assets/iconku/musang2.png') ?>" alt="Ostech" />
                                    </a>
                                </div>
                                <!-- /.logo-box -->
                                <div class="mobile-nav__container"></div>
                                <!-- /.mobile-nav__container -->
                                <ul class="mobile-nav__contact list-unstyled ml-0">
                                    <li>
                                        <i class="fa fa-envelope"></i>
                                        <a href="marketing@musangten.com">marketing@musangten.com</a>
                                    </li>
                                </ul><!-- /.mobile-nav__contact -->
                                <div class="mobile-nav__top">
                                    <div class="mobile-nav__social">
                                        <a href="https://facebook.com/" class="fab fa-facebook-f"></a>
                                        <a href="https://twitter.com/" class="fab fa-twitter"></a>
                                        <a href="https://linkedin.com/" class="fab fa-linkedin-in"></a>
                                        <a href="https://instagram.com/" class="fab fa-instagram"></a>
                                    </div><!-- /.mobile-nav__social -->
                                </div><!-- /.mobile-nav__top -->

                            </div>
                            <!-- /.mobile-nav__content -->
                        </div>
                        <!-- back-to-top-start -->
                        <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
                            <span class="scroll-to-top__text">back to top</span>
                            <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- end of the loop -->




        <div data-elementor-type="wp-page" data-elementor-id="16" class="elementor elementor-16">
            <div class="elementor-element elementor-element-5a0479c e-con-full e-flex e-con e-parent" data-id="5a0479c" data-element_type="container">
                <div class="elementor-element elementor-element-8c058a2 elementor-widget elementor-widget-ostech-main-slider" data-id="8c058a2" data-element_type="widget" data-widget_type="ostech-main-slider.default">
                    <div class="elementor-widget-container">

                        <!-- main-slider-start -->
                        <section class="main-slider-one">
                            <div class="main-slider-one__carousel ostech-owl__carousel owl-carousel" data-owl-options='{&quot;loop&quot;:true,&quot;margin&quot;:0,&quot;items&quot;:1,&quot;nav&quot;:false,&quot;dots&quot;:true,&quot;smartSpeed&quot;:700,&quot;autoplay&quot;:true,&quot;autoplayTimeout&quot;:5000,&quot;animateOut&quot;:&quot;fadeOut&quot;,&quot;animateIn&quot;:&quot;fadeIn&quot;,&quot;autoplayHoverPause&quot;:true}'>
                                <!-- Slider Item  -->
                                <?php $no = 1;
                                foreach ($banner_hero as $key => $value) { ?>
                                    <div class="item">
                                        <div class="main-slider-one__item">
                                            <div class="main-slider-one__bg" style="background-image: url(<?= base_url('assets/iconku/bannerslider1.jpeg'); ?>);margin-bottom:-300px;"></div>
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="main-slider-one__content">
                                                            <h2 class="main-slider-one__title">
                                                                <!-- <?= $value['judul'] ?> -->
                                                                <span class="main-slider-one__title__overlay-group">
                                                                    <span class="main-slider-one__title__overlay"></span>
                                                                    <span class="main-slider-one__title__overlay"></span>
                                                                    <span class="main-slider-one__title__overlay"></span>
                                                                    <span class="main-slider-one__title__overlay"></span>
                                                                    <span class="main-slider-one__title__overlay"></span>
                                                                    <span class="main-slider-one__title__overlay"></span>
                                                                </span>
                                                            </h2>
                                                            <!-- <h5 class="main-slider-one__sub-title"><span><?= $value['isi'] ?></span></h5> -->
                                                            <div class="main-slider-one__link">
                                                                <a href="<?= base_url('landing_musang') ?>/product/" class="main-slider-one__link__btn ostech-btn"><span>Contact</span></a><!-- slider-btn -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="main-slider-one__shape main-slider-one__shape--one">
                                                <!-- <img decoding="async" src="<?= base_url('assets/iconku/poster1.png') ?>" alt="slider-shape-1-1" title="slider-shape-1-1"> -->
                                            </div>
                                            <div class="main-slider-one__shape main-slider-one__shape--two" style="margin-bottom: -100px;">
                                                <!-- <img decoding="async" src="<?= base_url('assets/iconku/poster2.png') ?>" alt="slider-shape-1-2" title="slider-shape-1-2"> -->
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                <!-- Slider Item  -->
                            </div>
                        </section>
                        <!-- main-slider-end -->

                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-e3add65 e-con-full e-flex e-con e-parent" data-id="e3add65" data-element_type="container">
                <div class="elementor-element elementor-element-4497b5b elementor-widget elementor-widget-ostech-service" data-id="4497b5b" data-element_type="widget" data-widget_type="ostech-service.default">
                    <div class="elementor-widget-container">
                        <!-- Service section Start -->
                        <section class="service-one">
                            <div class="container">
                                <div class="row gutter-y-40">
                                    <?php $no = 1;
                                    foreach ($product as $key => $value) { ?>
                                        <div class="col-lg-4 col-md-6">
                                            <div class="service-one__item wow fadeInUp" data-wow-delay="500ms">
                                                <div class="service-one__item__icon">
                                                    <i class="fa fa-cogs" aria-hidden="true"></i>
                                                </div>
                                                <div class="service-one__item__thumb">
                                                    <img decoding="async" src="<?= base_url('gambar/') . $value['gambar'] ?>" alt="service-2-1" title="service-2-1">
                                                </div>
                                                <div class="service-one__item__content">
                                                    <h3 class="service-one__item__title">
                                                        <a href="<?= base_url('landing_musang/detail_product/') . $value['id_product'] ?>"><?= $value['judul'] ?></a>
                                                    </h3><!-- /.service-card-two__title -->
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                    <div class="col-lg-4 col-md-6">
                                        <div class="service-one__item wow fadeInUp" data-wow-delay="600ms">
                                            <div class="service-one__item__icon">
                                                <i class="fa fa-cogs" aria-hidden="true"></i>
                                            </div>
                                            <div class="service-one__item__thumb">
                                                <img decoding="async" src="<?= base_url('assets/iconku/') . 'gambar1.jpg' ?>" alt="service-2-2" title="service-2-2">
                                            </div>
                                            <div class="service-one__item__content">
                                                <h3 class="service-one__item__title">
                                                    <a href="<?= base_url('landing_musang/product') ?>">Find Other Product</a>
                                                </h3><!-- /.service-card-two__title -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Service section End -->
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-63ed2c0 e-con-full e-flex e-con e-parent" data-id="63ed2c0" data-element_type="container">
                <div class="elementor-element elementor-element-684c883 elementor-widget elementor-widget-ostech-about" data-id="684c883" data-element_type="widget" data-widget_type="ostech-about.default">
                    <div class="elementor-widget-container">
                        <!-- About section Start -->
                        <section class="about-one">
                            <div class="container">
                                <div class="row gutter-y-30">
                                    <div class="col-lg-6">
                                        <div class="about-one__left wow fadeInLeft" data-wow-delay="500ms">
                                            <div class="about-one__thumb">
                                                <div class="about-one__thumb__item">
                                                    <img decoding="async" src="<?= base_url('gambar/') . $banner_detail[0]['gambar'] ?>" alt="about-1-1" title="about-1-1">
                                                </div>
                                                <div class="about-one__thumb__item about-one__thumb__item--two">
                                                    <img decoding="async" src="<?= base_url('gambar/') . $banner_detail[1]['gambar'] ?>" alt="about-1-2" title="about-1-2">
                                                </div>
                                            </div>
                                            <div class="about-one__shape-two">
                                                <img decoding="async" src="<?= base_url('assets/iconku/postertegak.png') ?>" alt="about-shape-1-2" title="about-shape-1-2">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="about-one__right">
                                            <div class="about-one__top wow fadeInUp" data-wow-delay="500ms">
                                                <div class="sec-title  wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                                                    <div class="d-flex align-items-center justify-content-start">
                                                        <img decoding="async" src="https://ostechwp.pixydrops.com/wp-content/uploads/2024/05/sec-title-s-1.png" alt="sec-title-s-1" title="sec-title-s-1" class="sec-title__img">
                                                        <h6 class="sec-title__tagline">About Us</h6>
                                                    </div>
                                                    <h3 class="sec-title__title"><?= $banner_detail[0]['judul'] ?></h3>


                                                </div>
                                                <p class="about-one__top__text"><?= $banner_detail[1]['judul'] ?></p>
                                            </div>
                                            <div class="about-one__feature">
                                                <div class="about-one__feature__item wow fadeInUp" data-wow-delay="500ms">
                                                    <div class="about-one__feature__inner" style="background-color: white;">
                                                        <div class="about-one__feature__item__icon">
                                                            <div class="about-one__feature__item__icon__item">
                                                                <i class="fa fa-sitemap" aria-hidden="true"></i>
                                                            </div>
                                                        </div>
                                                        <div class="about-one__feature__item__content">
                                                            <h6 class="about-one__feature__item__title">
                                                                <a style="color: gray;" href="<?= base_url('landing_musang') ?>/about/"><?= $banner_detail[2]['judul'] ?></a>
                                                            </h6><!-- /.service-card-two__title -->
                                                        </div>
                                                        <div class="about-one__feature__item__thumb">
                                                            <img decoding="async" src="<?= base_url('assets/iconku/poster2.png') ?>" alt="about-s-1-1" title="about-s-1-1">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- About section End -->

                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-1ecc6bd e-con-full e-flex e-con e-parent" data-id="1ecc6bd" data-element_type="container">
                <div class="elementor-element elementor-element-e1d8512 elementor-widget elementor-widget-ostech-service" data-id="e1d8512" data-element_type="widget" data-widget_type="ostech-service.default">
                    <div class="elementor-widget-container">
                        <!-- Service section Start -->
                        <section class="service-page service-page--page">
                            <div class="service-page__bg" style="background-image: url(https://ostechwp.pixydrops.com/wp-content/uploads/2024/05/service-2-1-1.png);"></div>
                            <div class="container">
                                <div class="sec-title text-center wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='300ms'>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <img decoding="async" src="https://ostechwp.pixydrops.com/wp-content/uploads/2024/05/sec-title-s-1.png" alt="sec-title-s-1" title="sec-title-s-1" class="sec-title__img">
                                        <h6 class="sec-title__tagline">SERVICE</h6>
                                    </div>
                                    <h3 class="sec-title__title">Services We’re Providing to <br> Our Customers</h3>
                                </div>
                                <div class="row gutter-y-30">
                                    <?php $no = 1;
                                    foreach ($banner as $key => $value) { ?>
                                        <div class="col-md-6 col-lg-3">
                                            <div class="service-card-two  wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='500ms'>
                                                <div class="service-card-two__inner">
                                                    <div class="service-card-two__content">
                                                        <h3 class="service-card-two__title">
                                                            <a href="#"> <?= $value['judul'] ?></a>
                                                        </h3><!-- /.service-title -->
                                                        <div class="service-card-two__icon">
                                                            <i class="fa fa-braille" aria-hidden="true"></i>
                                                        </div>
                                                    </div>
                                                    <div class="service-card-two__thumb">
                                                        <img decoding="async" src="<?= base_url('gambar/') . $value['gambar'] ?>" alt="service-1-1" title="service-1-1">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </section>
                        <!-- Service section End -->

                    </div>
                </div>
            </div>

            <div class="elementor-element elementor-element-a2c5dbb e-con-full e-flex e-con e-parent" data-id="a2c5dbb" data-element_type="container">
                <div class="elementor-element elementor-element-07acc3b elementor-widget elementor-widget-ostech-testimonials" data-id="07acc3b" data-element_type="widget" data-widget_type="ostech-testimonials.default">
                    <div class="elementor-widget-container">

                        <!--Testimonial End One -->

                        <!-- Testimonials section Start -->
                        <section class="testimonials-one">
                            <div class="container">
                                <div class="testimonials-one__carousel ostech-owl__carousel owl-theme owl-carousel" data-owl-options='{&quot;loop&quot;:true,&quot;margin&quot;:0,&quot;items&quot;:1,&quot;nav&quot;:true,&quot;dots&quot;:false,&quot;smartSpeed&quot;:700,&quot;autoplay&quot;:true,&quot;autoplayTimeout&quot;:5000,&quot;animateOut&quot;:&quot;&quot;,&quot;animateIn&quot;:&quot;&quot;,&quot;autoplayHoverPause&quot;:true,&quot;center&quot;:true,&quot;URLhashListener&quot;:true,&quot;navText&quot;:[&quot;&lt;span class=\&quot;  icon-arrow-left \&quot;&gt;&lt;\/span&gt;&quot;,&quot;&lt;span class=\&quot;  icon-arrow-right \&quot;&gt;&lt;\/span&gt;&quot;]}'>
                                    <?php foreach ($client as $key => $value) { ?>

                                        <div class="testimonials-one__item" data-hash="item1">
                                            <div class="testimonials-one__item__inner">
                                                <div class="testimonials-one__item__star">
                                                    <i class="icon-star"></i>
                                                    <i class="icon-star"></i>
                                                    <i class="icon-star"></i>
                                                    <i class="icon-star"></i>
                                                    <i class="icon-star"></i>
                                                </div>
                                                <p class="testimonials-one__item__text"><?= $value['isi'] ?></p>
                                                <div class="testimonials-one__item__author">
                                                    <h3 class="testimonials-one__item__name">
                                                        "<?= $value['judul'] ?>" </h3><!-- /.testimonials-card__name -->
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                                <div class="carousel-thumb__two">
                                    <!-- Testimonial Thumb -->
                                    <div class="testimonials-one__carousel-thumb ostech-owl__carousel owl-theme owl-carousel" data-owl-options='{
				"items": 3,
				"margin": 10,
				"smartSpeed": 700,
				"loop":true,
				"autoplay": true,
				"URLhashListener":true,
				"center": true,
				"dots":false,
				"navText": ["<span class=\"icon-arrow-left\"></span>","<span class=\"icon-arrow\"></span>"],
				"responsive": {
					"0": {
						"items": 3
					},
					"500": {
						"items": 3
					}
				}
				}'>
                                        <?php foreach ($client as $key => $value) { ?>
                                            <a href="#item1" class="item" data-hash="item1">
                                                <span class="testimonials-one__meta-thumb"><img style="width: 100px;height:100px" decoding="async" src="<?= base_url('gambar/') . $value['gambar'] ?>" alt="testi-1-1" title="testi-1-1"></span>
                                            </a>
                                        <?php } ?>
                                    </div>
                                    <!-- Testimonial Thumb -->
                                </div><!-- / -->
                            </div>
                        </section>
                        <!-- Testimonials section End -->


                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-cb61dab e-con-full e-flex e-con e-parent" data-id="cb61dab" data-element_type="container">
                <div class="elementor-element elementor-element-7c83ffb elementor-widget elementor-widget-ostech-slidertext" data-id="7c83ffb" data-element_type="widget" data-widget_type="ostech-slidertext.default">
                    <div class="elementor-widget-container">
                        <!-- Sliding section Start -->
                        <div class="text-slider  wow fadeInUp" data-wow-delay="500ms">
                            <div class="text-slider__inner">
                                <div class="text-slider__carousel">
                                    <div class="text-slider__carousel__item">
                                        <?php $no = 1;
                                        foreach ($banner as $key => $value) { ?>
                                            <div class="text-slider__item">
                                                <img decoding="async" src="https://ostechwp.pixydrops.com/wp-content/uploads/2024/05/star.png" alt="star" title="star"> <?= $value['judul'] ?>
                                            </div>
                                        <?php } ?>
                                        <?php $no = 1;
                                        foreach ($banner as $key => $value) { ?>
                                            <div class="text-slider__item">
                                                <img decoding="async" src="https://ostechwp.pixydrops.com/wp-content/uploads/2024/05/star.png" alt="star" title="star"> <?= $value['judul'] ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Sliding section End -->
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-45c5073 e-con-full e-flex e-con e-parent" data-id="45c5073" data-element_type="container">
                <div class="elementor-element elementor-element-0da7738 elementor-widget elementor-widget-ostech-blog" data-id="0da7738" data-element_type="widget" data-widget_type="ostech-blog.default">
                    <div class="elementor-widget-container">
                        <!-- Blog section Start -->
                        <section class="blog-one blog-one--home">
                            <div class="container">
                                <div class="sec-title text-center wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <img decoding="async" src="https://ostechwp.pixydrops.com/wp-content/uploads/2024/05/sec-title-s-1.png" alt="sec-title-s-1" title="sec-title-s-1" class="sec-title__img">
                                        <h6 class="sec-title__tagline">Article</h6>
                                    </div>
                                    <h3 class="sec-title__title">Latest News &amp; Articles from <br> the Blog Posts</h3>
                                </div>
                                <div class="row gutter-y-30">
                                    <?php $no = 1;
                                    foreach ($news as $key => $value) { ?>
                                        <div class="col-md-6 col-lg-4">
                                            <div class="blog-card wow fadeInUp" data-wow-duration='1500ms' data-wow-delay='000ms'>
                                                <div class="blog-card__image">
                                                    <img fetchpriority="high" decoding="async" width="370" height="290" src="<?= base_url('gambar/') . $value['gambar'] ?>" class="attachment-ostech_blog_370X290 size-ostech_blog_370X290 wp-post-image" alt="blog-1-8" /> <img fetchpriority="high" decoding="async" width="370" height="290" src="<?= base_url('gambar/') . $value['gambar'] ?>" class="attachment-ostech_blog_370X290 size-ostech_blog_370X290 wp-post-image" alt="blog-1-8" /> <a target="_blank" href="<?= base_url('gambar/') . $value['gambar'] ?>" class="blog-card__image__link"></a>
                                                    <div class="blog-card__date"><span><?= date('d', strtotime($value['jam'])) ?></span><?= date('M', strtotime($value['jam'])) ?></div>
                                                </div>
                                                <div class="blog-card__content">
                                                    <ul class="list-unstyled blog-card__meta ml-0">
                                                        <li><span class="comments-link"><i class="fa fa-comments" aria-hidden="true"></i> <a href="#">
                                                                    <?php
                                                                    $this->db->select('*');
                                                                    $this->db->from('tbl_komentar_news');
                                                                    $this->db->where('tbl_komentar_news.id_news', $value['id_news']);
                                                                    $query = $this->db->get();
                                                                    $total_komentar =  $query->num_rows();

                                                                    ?> <?= $total_komentar ?> Comments</li>
                                                    </ul>
                                                    <div class="blog-card__content__inner">
                                                        <h3 class="blog-card__title"><a href="<?= base_url('landing_musang/news_detail/') . $value['id_news'] ?>"><?= $value['judul'] ?></a></h3>
                                                        <a href="<?= base_url('landing_musang/news_detail/') . $value['id_news'] ?>" class="blog-card__link">Read More <i aria-hidden="true" class="icon-arrow-left"></i> </a><!-- /.blog-card__link -->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </section>
                        <!-- Blog section End -->


                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-a6a2768 e-con-full e-flex e-con e-parent" data-id="a6a2768" data-element_type="container">
                <div class="elementor-element elementor-element-2613cfa elementor-widget elementor-widget-ostech-features" data-id="2613cfa" data-element_type="widget" data-widget_type="ostech-features.default">
                    <div class="elementor-widget-container">
                        <section class="cta-two">
                            <div class="container">
                                <div class="row gutter-y-30">
                                    <?php $no = 1;
                                    foreach ($product as $key => $value) { ?>
                                        <div class="col-lg-6">
                                            <div class="cta-two__item wow fadeInUp" data-wow-delay="300ms">
                                                <div class="cta-two__item__icon">
                                                    <i class="fa fa-cogs" aria-hidden="true"></i>
                                                </div>
                                                <div class="cta-two__item__content">
                                                    <h3 class="cta-two__item__title text-white">
                                                        <?= $value['judul'] ?> </h3>
                                                    <a href="<?= base_url('landing_musang') ?>/about/" class="cta-two__item__btn ostech-btn">Discover More</a>
                                                </div>
                                                <div class="cta-two__item__shape">
                                                    <img decoding="async" src="https://ostechwp.pixydrops.com/wp-content/uploads/2024/05/cta-shape.png" alt="cta-shape" title="cta-shape">
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div><!-- /.container -->
                        </section><!-- /.cta-one -->


                    </div>
                </div>
            </div>
        </div>



    </div><!-- #page -->

    <div class="footer-wrapper">
        <!-- the loop -->
        <div data-elementor-type="wp-post" data-elementor-id="686" class="elementor elementor-686">
            <div class="elementor-element elementor-element-0fd1ebf e-con-full main-footer e-flex e-con e-parent" data-id="0fd1ebf" data-element_type="container">
                <div class="elementor-element elementor-element-1031e5a e-con-full e-flex e-con e-child" data-id="1031e5a" data-element_type="container">
                    <div class="elementor-element elementor-element-4c56894 elementor-widget elementor-widget-ostech-shape" data-id="4c56894" data-element_type="widget" data-widget_type="ostech-shape.default">
                        <div class="elementor-widget-container">
                            <div class="main-footer__shape">
                                <img decoding="async" src="<?= base_url('assets/iconku/musang2.png') ?>" alt="footer-shape" title="footer-shape">
                            </div>
                            <div class="main-footer__earth">
                                <img decoding="async" src="https://ostechwp.pixydrops.com/wp-content/uploads/2024/05/earth-footer.png" alt="earth-footer" title="earth-footer">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-6cda86a e-con-full e-flex e-con e-child" data-id="6cda86a" data-element_type="container">
                    <div class="elementor-element elementor-element-7de70c6 elementor-widget elementor-widget-footer-top" data-id="7de70c6" data-element_type="widget" data-widget_type="footer-top.default">
                        <div class="elementor-widget-container">
                            <div class="main-footer__top">
                                <div class="container">
                                    <div class="main-footer__top__inner">
                                        <div class="main-footer__top__logo">
                                            <a class="footer__logo ostech-logo" href="https://musangten.com/">
                                                <img loading="lazy" decoding="async" width="120" height="39" src="<?= base_url('assets/iconku/musang2.png') ?>" alt="Ostech">
                                            </a>
                                        </div>
                                        <div class="main-footer__top__social">
                                            <a href="https://facebook.com/">
                                                <i aria-hidden="true" class="fab fa-facebook-f"></i> </a>
                                            <a href="https://twitter.com/">
                                                <i aria-hidden="true" class="fab fa-twitter"></i> </a>
                                            <a href="https://pinterest.com/">
                                                <i aria-hidden="true" class="fab fa-pinterest"></i> </a>
                                            <a href="https://youtube.com/">
                                                <i aria-hidden="true" class="fab fa-youtube"></i> </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-a2d1b0e main-footer__middle e-flex e-con-boxed e-con e-child" data-id="a2d1b0e" data-element_type="container">
                    <div class="e-con-inner">
                        <div class="elementor-element elementor-element-c4bc3ce e-con-full e-flex e-con e-child" data-id="c4bc3ce" data-element_type="container">
                            <div class="elementor-element elementor-element-786878f elementor-widget elementor-widget-footer-about" data-id="786878f" data-element_type="widget" data-widget_type="footer-about.default">
                                <div class="elementor-widget-container">
                                    <!-- /.footer-subscribe-widget -->
                                    <div class="footer-widget footer-widget--about">
                                        <h2 class="footer-widget__title">ABOUT</h2>

                                        <p class="footer-widget__text"><?= $banner_detail[1]['judul'] ?></p>

                                        <!-- <form action="<?= base_url('master/simpan_kontak') ?>" method="post" class="footer-widget__newsletter mc-form">
                                            <input type="hidden" name="nama_kontak" placeholder="Full Name"> <br>
                                            <input type="email" name="email" placeholder="Email Address">
                                            <textarea name="message" placeholder="Message" style="display: none;"></textarea>
                                            <button type="submit" class="icon-right-arrow"><i class="fa fa-paper-plane"></i></button>
                                        </form>
                                        <div class="mc-form__response"></div> -->
                                    </div>

                                    <!-- /.footer-subscribe-widget -->
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-8e1d19d e-con-full e-flex e-con e-child" data-id="8e1d19d" data-element_type="container">
                            <div class="elementor-element elementor-element-b826f92 elementor-widget elementor-widget-footer-nav-menu" data-id="b826f92" data-element_type="widget" data-widget_type="footer-nav-menu.default">
                                <div class="elementor-widget-container">
                                    <h2 class="footer-widget__title">LINKS</h2>
                                    <div class="menu-footer-menu-container">
                                        <ul id="menu-footer-menu" class="list-unstyled footer-widget__links ml-0">
                                            <li id="menu-item-784" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-784"><a href="<?= base_url('landing_musang') ?>">Home</a></li>
                                            <li id="menu-item-785" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-785"><a href="<?= base_url('landing_musang') ?>/about">About</a></li>
                                            <li id="menu-item-786" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-786"><a href="<?= base_url('landing_musang') ?>/news">News</a></li>
                                            <li id="menu-item-787" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-787"><a href="<?= base_url('landing_musang') ?>/product">Product</a></li>
                                            <li id="menu-item-788" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-788"><a href="<?= base_url('landing_musang') ?>/service">Service</a></li>
                                            <li id="menu-item-788" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-788"><a href="<?= base_url('landing_musang') ?>/contact">Contact</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-7704987 e-con-full e-flex e-con e-child" data-id="7704987" data-element_type="container">
                            <div class="elementor-element elementor-element-2d406ae elementor-widget elementor-widget-footer-time" data-id="2d406ae" data-element_type="widget" data-widget_type="footer-time.default">
                                <div class="elementor-widget-container">
                                    <div class="footer-widget footer-widget--instagram">
                                        <h3 class="footer-widget__title">Product</h3>
                                        <div class="footer-widget__instagram">
                                            <?php $no = 1;
                                            foreach ($product as $key => $value) { ?>
                                                <a href="<?= base_url('landing_musang') ?>/wp-content/uploads/2024/05/1.jpg" class="img-popup">
                                                    <img decoding="async" src="<?= base_url('gambar/') . $value['gambar'] ?>" alt="1" title="1"> </a>
                                            <?php } ?>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-c7291e7 e-con-full e-flex e-con e-child" data-id="c7291e7" data-element_type="container">
                            <div class="elementor-element elementor-element-296b1e3 elementor-widget elementor-widget-footer-contact" data-id="296b1e3" data-element_type="widget" data-widget_type="footer-contact.default">
                                <div class="elementor-widget-container">
                                    <div class="footer-widget footer-widget--contact">
                                        <h3 class="footer-widget__title">CONTACT</h3>
                                        <ul class="list-unstyled footer-widget__contact ml-0">
                                            <li class="footer-widget__contact__item">
                                                <div class="footer-widget__contact__icon">
                                                    <i class="fas fa fa-phone"></i>
                                                </div>
                                                <div class="footer-widget__contact__inner">
                                                    <a href="tel:+62 878-7138-7038" class="footer-widget__contact__text">+62 878-7138-7038</a>
                                                </div>
                                            </li>
                                            <li class="footer-widget__contact__item">
                                                <div class="footer-widget__contact__icon">
                                                    <i class="fas fa fa-envelope"></i>
                                                </div>
                                                <div class="footer-widget__contact__inner">
                                                    <a href="https://themeforest.net/user/bracket-web" class="footer-widget__contact__text">marketing@musangten.com</a>
                                                    <a href="https://musangten.com" class="footer-widget__contact__text">www.musangten.com</a>
                                                </div>
                                            </li>
                                            <li class="footer-widget__contact__item">
                                                <div class="footer-widget__contact__icon">
                                                    <i class="fas fa fa-map"></i>
                                                </div>
                                                <div class="footer-widget__contact__inner">
                                                    <p class="footer-widget__contact__text">No V82F, Jl. Jababeka IVD, Karangbaru, Cikarang Utara, Jababeka <br> West Java 17530</p>
                                                </div>
                                            </li>
                                        </ul>
                                        <div class="footer-widget__thumb">
                                            <img decoding="async" src="<?= base_url('assets/iconku/poster4.png') ?>" alt="footer-1-1" title="footer-1-1">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-9ab6771 e-con-full e-flex e-con e-parent" data-id="9ab6771" data-element_type="container">
                <div class="elementor-element elementor-element-60df0bd elementor-widget elementor-widget-footer-copyright" data-id="60df0bd" data-element_type="widget" data-widget_type="footer-copyright.default">
                    <div class="elementor-widget-container">
                        <!-- /.main-footer copyright -->
                        <div class="main-footer__bottom">
                            <div class="main-footer__bottom__inner">
                                <p class="main-footer__copyright">
                                    <img decoding="async" style="width:50%" src="<?= base_url('assets/iconku/poster4.png') ?>" alt="footer-1-1" title="footer-1-1">
                                </p>
                            </div><!-- /.main-footer__inner -->
                        </div>
                        <!-- /.main-footer copyright -->
                    </div>
                </div>
            </div>
        </div>
        <!-- end of the loop -->


    </div><!-- /.footer-wrapper -->

    <link rel='stylesheet' id='elementor-post-686-css' href='https://ostechwp.pixydrops.com/wp-content/uploads/elementor/css/post-686.css?ver=1716466770' media='all' />
    <script src="https://ostechwp.pixydrops.com/wp-content/plugins/contact-form-7/includes/swv/js/index.js?ver=5.9.5" id="swv-js"></script>
    <script src="https://ostechwp.pixydrops.com/wp-content/plugins/woo-smart-quick-view/assets/libs/magnific-popup/jquery.magnific-popup.min.js?ver=4.0.4" id="magnific-popup-js"></script>
    <script src="https://ostechwp.pixydrops.com/wp-content/plugins/ostech-addon/assets/vendors/owl-carousel/owl.carousel.min.js?ver=1712146398" id="owl-carousel-js"></script>
    <script src="https://ostechwp.pixydrops.com/wp-content/plugins/ostech-addon/assets/js/ostech-addon.js?ver=1716472155" id="ostech-addon-script-js"></script>
    <script src="https://ostechwp.pixydrops.com/wp-content/themes/ostech/assets/js/ostech-theme.js?ver=1719871815" id="ostech-theme-js"></script>
    <script src="https://ostechwp.pixydrops.com/wp-content/plugins/elementor/assets/js/webpack.runtime.min.js?ver=3.21.7" id="elementor-webpack-runtime-js"></script>
    <script src="https://ostechwp.pixydrops.com/wp-content/plugins/elementor/assets/js/frontend-modules.min.js?ver=3.21.7" id="elementor-frontend-modules-js"></script>
    <script id="elementor-frontend-js-before">
        var elementorFrontendConfig = {
            "environmentMode": {
                "edit": false,
                "wpPreview": false,
                "isScriptDebug": false
            },
            "i18n": {
                "shareOnFacebook": "Share on Facebook",
                "shareOnTwitter": "Share on Twitter",
                "pinIt": "Pin it",
                "download": "Download",
                "downloadImage": "Download image",
                "fullscreen": "Fullscreen",
                "zoom": "Zoom",
                "share": "Share",
                "playVideo": "Play Video",
                "previous": "Previous",
                "next": "Next",
                "close": "Close",
                "a11yCarouselWrapperAriaLabel": "Carousel | Horizontal scrolling: Arrow Left & Right",
                "a11yCarouselPrevSlideMessage": "Previous slide",
                "a11yCarouselNextSlideMessage": "Next slide",
                "a11yCarouselFirstSlideMessage": "This is the first slide",
                "a11yCarouselLastSlideMessage": "This is the last slide",
                "a11yCarouselPaginationBulletMessage": "Go to slide"
            },
            "is_rtl": false,
            "breakpoints": {
                "xs": 0,
                "sm": 480,
                "md": 768,
                "lg": 1025,
                "xl": 1440,
                "xxl": 1600
            },
            "responsive": {
                "breakpoints": {
                    "mobile": {
                        "label": "Mobile Portrait",
                        "value": 767,
                        "default_value": 767,
                        "direction": "max",
                        "is_enabled": true
                    },
                    "mobile_extra": {
                        "label": "Mobile Landscape",
                        "value": 880,
                        "default_value": 880,
                        "direction": "max",
                        "is_enabled": false
                    },
                    "tablet": {
                        "label": "Tablet Portrait",
                        "value": 1024,
                        "default_value": 1024,
                        "direction": "max",
                        "is_enabled": true
                    },
                    "tablet_extra": {
                        "label": "Tablet Landscape",
                        "value": 1200,
                        "default_value": 1200,
                        "direction": "max",
                        "is_enabled": false
                    },
                    "laptop": {
                        "label": "Laptop",
                        "value": 1366,
                        "default_value": 1366,
                        "direction": "max",
                        "is_enabled": false
                    },
                    "widescreen": {
                        "label": "Widescreen",
                        "value": 2400,
                        "default_value": 2400,
                        "direction": "min",
                        "is_enabled": false
                    }
                }
            },
            "version": "3.21.7",
            "is_static": false,
            "experimentalFeatures": {
                "e_optimized_assets_loading": true,
                "e_optimized_css_loading": true,
                "additional_custom_breakpoints": true,
                "container": true,
                "e_swiper_latest": true,
                "container_grid": true,
                "home_screen": true,
                "ai-layout": true,
                "landing-pages": true
            },
            "urls": {
                "assets": "https:\/\/ostechwp.pixydrops.com\/wp-content\/plugins\/elementor\/assets\/"
            },
            "swiperClass": "swiper",
            "settings": {
                "page": [],
                "editorPreferences": []
            },
            "kit": {
                "active_breakpoints": ["viewport_mobile", "viewport_tablet"],
                "lightbox_enable_counter": "yes",
                "lightbox_enable_fullscreen": "yes",
                "lightbox_enable_zoom": "yes",
                "lightbox_enable_share": "yes",
                "lightbox_title_src": "title",
                "lightbox_description_src": "description"
            },
            "post": {
                "id": 16,
                "title": "Ostech%20%E2%80%93%20Technology%20IT%20Services%20WordPress%20Theme",
                "excerpt": "",
                "featuredImage": false
            }
        };
    </script>
    <script src="https://ostechwp.pixydrops.com/wp-content/plugins/elementor/assets/js/frontend.min.js?ver=3.21.7" id="elementor-frontend-js"></script>

</body>

</html>

<!-- Page cached by LiteSpeed Cache 6.2.0.1 on 2024-07-01 22:10:15 -->