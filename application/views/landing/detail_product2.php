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
        background-image: url(<?= base_url('gambar/') . $product_detail['gambar'] ?>);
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
        background-image: url(<?= base_url('gambar/') . $product_detail['gambar'] ?>);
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
        <!-- the loop -->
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
                                                <!-- <li id="menu-item-44" class="menu-item menu-item-type-post_type menu-item-object-page megamenu-hide menu-item-44"><a href="<?= base_url('landing_musang') ?>/about/">About</a></li> -->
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
                                    <li>
                                        <i class="fa fa-phone"></i>
                                        <a href="tel:+62 822-2058-8345">
                                            +62 822-2058-8345 </a>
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
        <section class="page-header ">
            <div class="page-header__bg"></div>
            <div class="container">
                <h2 class="page-header__title">
                    <?= $product_detail['judul'] ?> </h2><!-- /.page-title -->
                <ul class="ostech-breadcrumb list-unstyled">
                    <!-- Breadcrumb NavXT 7.3.0 -->
                    <li class="home"><span property="itemListElement" typeof="ListItem"><a property="item" typeof="WebPage" title="Go to Ostech." href="<?= base_url('landing_musang') ?>" class="home"><span property="name">Home</span></a>
                            <meta property="position" content="1">
                        </span></li>
                    <li class="post-root post post-post"><span property="itemListElement" typeof="ListItem"><a property="item" typeof="WebPage" title="Go to Blog List." href="<?= base_url('landing_musang') ?>/blog-list/" class="post-root post post-post"><span property="name">Blog List</span></a>
                            <meta property="position" content="2">
                        </span></li>
                    <li class="post post-post current-item"><span property="itemListElement" typeof="ListItem"><span property="name" class="post post-post current-item"> <?= $product_detail['judul'] ?></span>
                            <meta property="url" content="<?= base_url('landing_musang') ?>/improving-business-growth-with-new-technology/">
                            <meta property="position" content="4">
                        </span></li>
                </ul><!-- /.thm-breadcrumb list-unstyled -->
            </div>
        </section>
        <img decoding="async" src="<?= base_url('assets/iconku/poster2.png') ?>" alt="about-s-1-1" title="about-s-1-1">
        <!--Blog Sidebar Start-->
        <section class="blog-one blog-one--page">
            <div class="container">
                <div class="row ">
                    <div class="col-xl-8 col-lg-7">
                        <article id="post-610" class="post-610 post type-post status-publish format-standard has-post-thumbnail hentry category-digital-marketing category-ui-ux-design tag-design tag-ui-ux-design">
                            <div class="blog-details">
                                <div class="blog-card-two">
                                    <div class="blog-card__two__image">
                                        <img style="width: 100% !important;" src="<?= base_url('gambar/') . $product_detail['gambar'] ?>" class="attachment-post-thumbnail size-post-thumbnail wp-post-image" alt="blog-1-1" decoding="async" />
                                    </div><!-- /.blog-card__image -->
                                    <div class=" blog-card-two__content">
                                        <!-- /.blog-card__title -->
                                        <p><?= $product_detail['isi'] ?></p>
                                        <br><br>
                                        <img decoding="async" src="<?= base_url('assets/iconku/service5.png') ?>" alt="about-s-1-1" title="about-s-1-1">
                                        <br>
                                        <br><br>
                                        <h2><?= $product_detail['judul_deskripsi'] ?></h2>
                                        <p><?= $product_detail['isi_deskripsi'] ?></p>
                                        <br>
                                        <br><br>
                                        <img decoding="async" src="<?= base_url('assets/iconku/service6.png') ?>" alt="about-s-1-1" title="about-s-1-1">
                                        <br>
                                        <br><br>
                                        <p> <?= $product_detail['isi_fungsionalitas'] ?> </p>
                                        <br>
                                        <h3 class="footer-widget__title">Galery <?= $product_detail['judul'] ?></h3>
                                        <div class="footer-widget__instagram">
                                            <?php $no = 1;
                                            foreach ($product_image_fungsionalitas as $key => $value) { ?>
                                                <a href="<?= base_url('gambar/') . $value['gambar_fungsionalitas'] ?>" target="_blank">
                                                    <img decoding="async" src="<?= base_url('gambar/') . $value['gambar_fungsionalitas'] ?>" alt="1" title="1"> </a>
                                            <?php } ?>
                                        </div>
                                        <br>
                                        <br><br>
                                        <img decoding="async" src="<?= base_url('assets/iconku/benefit.png') ?>" alt="about-s-1-1" title="about-s-1-1">
                                        <br>
                                        <p><?= $product_detail['benefit'] ?></p>
                                        <br>
                                        <br><br>
                                        <img decoding="async" src="<?= base_url('assets/iconku/komponen.png') ?>" alt="about-s-1-1" title="about-s-1-1">
                                        <br>
                                        <br><br>
                                        <div class="container-fluid gtco-feature" id="services">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <table class="table table-bordered table-striped">
                                                            <thead class="thead-inverse">
                                                                <tr>
                                                                    <th>Name Components</th>
                                                                    <th>Deskripsi Components</th>
                                                                    <th>Guide Components</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($component as $key => $value) { ?>
                                                                    <tr>
                                                                        <td scope="row"><?= $value['judul'] ?></td>
                                                                        <td scope="row"><?= $value['isi'] ?></td>
                                                                        <td><a class="btn" style="background-color: transparent;width:100%;" href="<?= base_url('gambar/') ?><?= $value['gambar'] ?>" target="_blank"><?= $value['gambar'] ?> </a></td>
                                                                    </tr>
                                                                <?php } ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- /.blog-card-two__content -->
                                </div><!-- /.blog-card -->
                            </div><!-- /.blog-details -->
                        </article><!-- #post-610 -->
                    </div>
                    <div class="col-xl-4 col-lg-5 ">
                        <div class="sidebar">
                            <aside id="secondary" class="widget-area">
                                <section id="custom_recent_posts_widget-1" class="sidebar__single widget widget_custom_recent_posts_widget">
                                    <div class="title">
                                        <h2>Recent Posts</h2>
                                    </div>
                                    <ul class="sidebar__posts list-unstyled">
                                        <?php $no = 1;
                                        foreach ($news as $key => $value) { ?>
                                            <li class="sidebar__posts__item">
                                                <div class="sidebar__posts__image">
                                                    <img decoding="async" width="70" height="70" src="<?= base_url('gambar/') . $value['gambar'] ?>" class="attachment-ostech_blog_70X70 size-ostech_blog_70X70 wp-post-image" alt="blog-1-8" srcset="<?= base_url('gambar/') . $value['gambar'] ?> 70w, <?= base_url('gambar/') . $value['gambar'] ?> 150w, <?= base_url('gambar/') . $value['gambar'] ?> 270w, <?= base_url('gambar/') . $value['gambar'] ?> 100w, <?= base_url('gambar/') . $value['gambar'] ?>460w" sizes="(max-width: 70px) 100vw, 70px" />
                                                </div>
                                                <div class="sidebar__posts__content">
                                                    <p class="sidebar__posts__meta"><a href="<?= base_url('landing_musang/product_detail/') . $value['id_news'] ?>"><i class="icon-clock-1"></i><?= date('M', strtotime($value['jam'])) ?> <?= date('d', strtotime($value['jam'])) ?>, <?= date('Y', strtotime($value['jam'])) ?></a></p>
                                                    <h4 class="sidebar__posts__title"><a href="<?= base_url('landing_musang/product_detail/') . $value['id_news'] ?>"><?= $value['judul'] ?></a></h4>
                                                </div>
                                            </li>
                                        <?php } ?>
                                    </ul><!-- /.sidebar__posts list-unstyled -->
                                </section>
                                <section id="block-4" class="sidebar__single widget widget_block">
                                    <div class="title">
                                        <h2>Comments</h2>
                                    </div>
                                    <div class="wp-widget-group__inner-blocks">
                                        <?php $no = 1;
                                        foreach ($komentar as $key => $value) { ?>
                                            <br>
                                            <article>
                                                <footer class="wp-block-latest-comments__comment-meta"> <i class="fa fa-comments" aria-hidden="true"></i> <a class="wp-block-latest-comments__comment-author" href="<?= base_url('') ?>"><?= $value['nama_kontak'] ?></a> <a class="wp-block-latest-comments__comment-link" href="#"><?= $value['message'] ?></a></footer>
                                            </article>
                                        <?php } ?>
                                    </div>
                                </section>
                            </aside><!-- #secondary -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Blog Sidebar End-->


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
                                                    <a href="tel:+62-0822-2058-8345" class="footer-widget__contact__text">+62 822-2058-8345</a>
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