<!doctype html>
<!--
	Solution by GetTemplates.co
	URL: https://gettemplates.co
-->
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="<?= base_url('assets/iconku/') ?>musanglogo.jpg" type="image/png/gif">
    <title><?= 'Company Profile | ' ?> MuTeN</title>
    <!-- awesone fonts css-->
    <link href="<?= base_url('assets/musang/') ?>css/font-awesome.css" rel="stylesheet" type="text/css">
    <!-- owl carousel css-->
    <link rel="stylesheet" href="<?= base_url('assets/musang/') ?>owl-carousel/assets/owl.carousel.min.css" type="text/css">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/musang/') ?>css/bootstrap.min.css">
    <!-- custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/musang///') ?>css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title></title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .thumbnail-img {
            width: 100px;
            height: 100px;
            cursor: pointer;
        }

        .whatsapp-float {
            position: fixed;
            width: 80px;
            height: 80px;
            bottom: 40px;
            right: 40px;
            background-color: #fff;
            color: #FFF;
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

        .angga:hover {
            background: -webkit-linear-gradient(left, #fff, #e6143a);
            background: -ms-linear-gradient(left, #fff, #e6143a);
            background: -moz-linear-gradient(left, #fff, #e6143a);
            background: -o-linear-gradient(left, #fff, #e6143a);
        }
    </style>
</head>

<body>

    <a href="https://wa.me/08111943579" class="whatsapp-float" target="_blank">
        <img src="<?= base_url('assets/iconku/chat.gif') ?>" alt="WhatsApp" class="whatsapp-icon">
    </a>
    <nav class="navbar navbar-expand-lg navbar-light bg-light bg-transparent" id="gtco-main-nav">
        <div class="container"><a class="navbar-brand"> <img style="width: 70px;" src="<?= base_url('assets/iconku/musanglogo.jpg') ?>" alt=""> MuTeN 無添 </a>
            <button class="navbar-toggler" data-target="#my-nav" onclick="myFunction(this)" data-toggle="collapse"><span class="bar1"></span> <span class="bar2"></span> <span class="bar3"></span></button>
            <div id="my-nav" class="collapse navbar-collapse" style="z-index: 1;">
                <div class="btn-group">
                    <a class="dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <label for="" style="font-family: OpenSans-Semibold;font-size:20px;margin-top:5px;font-weight:bold;margin-left:10px;">SOLUTION</label>
                    </a>
                    <div class="dropdown-menu" style="width: 500px;">
                        <?php foreach ($product as $key => $value) { ?>
                            <li class="nav-item"><a style="font-size:14px;color:black;font-weight:bold" class="nav-link" href="<?= base_url('landing_musang/detail_product/') . $value['id_product'] ?>"><?= $value['judul'] ?></a></li>
                        <?php } ?>
                        <!-- <li class="nav-item"><a style="font-size:14px;color:black;font-weight:bold" class="nav-link" href="#about">Stationary Fuel Management</a></li>
                        <li class="nav-item"><a style="font-size:14px;color:black;font-weight:bold" class="nav-link" href="#about">Inventory Management</a></li>
                        <li class="nav-item"><a style="font-size:14px;color:black;font-weight:bold" class="nav-link" href="#about">Bowser / High-Speed Fuel Management</a></li>
                        <li class="nav-item"><a style="font-size:14px;color:black;font-weight:bold" class="nav-link" href="#about">Mobile Fuel Management</a></li>
                        <li class="nav-item"><a style="font-size:14px;color:black;font-weight:bold" class="nav-link" href="#about">Turnkey Fuel Management</a></li>
                        <li class="nav-item"><a style="font-size:14px;color:black;font-weight:bold" class="nav-link" href="#about">Flow Metering</a></li>
                        <li class="nav-item"><a style="font-size:14px;color:black;font-weight:bold" class="nav-link" href="#about">E-Mobility</a></li> -->
                    </div>
                </div>
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item"><a style="font-size:20px;color:black;font-weight:bold" class="nav-link" href="<?= base_url('landing_musang') ?>">Home</a></li>
                    <li class="nav-item"><a style="font-size:20px;color:black;font-weight:bold" class="nav-link" href="<?= base_url('landing_musang/about') ?>">About</a></li>
                    <li class="nav-item"><a style="font-size:20px;color:black;font-weight:bold" class="nav-link" href="<?= base_url('landing_musang/product') ?>">Product</a></li>
                    <li class="nav-item"><a style="font-size:20px;color:black;font-weight:bold" class="nav-link" href="<?= base_url('landing_musang') ?>#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container-fluid gtco-banner-area" style="margin-top: -50px;">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h1>
                        <?= $product_detail['judul'] ?>
                    </h1>
                    <p style="font-size: 14px;">
                        <?= $product_detail['isi'] ?>
                    </p>
                </div>
                <div class="col-md-6">
                    <div class="">
                        <img style="width: 650px;height:300px;border-radius:20px;margin-right:100px;margin-top:50px;" class="card-img-top img-fluid" src="<?= base_url('gambar/') . $product_detail['gambar'] ?>" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid gtco-feature" id="services">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 style="border-radius:80px;background: -webkit-linear-gradient(left, #fff, #e6143a);
                    background: -ms-linear-gradient(left, #fff, #e6143a);
                    background: -moz-linear-gradient(left, #fff, #e6143a);
                    background: -o-linear-gradient(left, #fff, #e6143a);">
                        <?= $product_detail['judul_deskripsi'] ?>
                    </h2>
                    <div class="row">
                        <div class="col-md-12">
                            <p> <?= $product_detail['isi_deskripsi'] ?> </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="container-fluid gtco-feature" id="services">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 style="border-radius:80px;background: -webkit-linear-gradient(left, #fff, #e6143a);
                    background: -ms-linear-gradient(left, #fff, #e6143a);
                    background: -moz-linear-gradient(left, #fff, #e6143a);
                    background: -o-linear-gradient(left, #fff, #e6143a);">
                        Functionality
                    </h2>
                    <div class="row">
                        <div class="col-md-12">
                            <p> <?= $product_detail['isi_fungsionalitas'] ?> </p>
                        </div>
                        <div class="col-md-2"></div>
                        <div class="col-md-8">
                            <div id="carouselExampleCaptions" class="carousel slide">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                                </div>
                                <div class="carousel-inner">
                                    <?php foreach ($product_image_fungsionalitas as $key => $value) { ?>
                                        <div class="carousel-item active">
                                            <img src="<?= base_url('gambar/') . $value['gambar_fungsionalitas'] ?>" class="d-block w-100 img-fluid" alt="...">
                                            <div class="carousel-caption d-none d-md-block">
                                                <h5><?= $value['isi_fungsionalitas_image'] ?></h5>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid gtco-feature" id="services">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h2 style="border-radius:80px;background: -webkit-linear-gradient(left, #fff, #e6143a);
                    background: -ms-linear-gradient(left, #fff, #e6143a);
                    background: -moz-linear-gradient(left, #fff, #e6143a);
                    background: -o-linear-gradient(left, #fff, #e6143a);">
                        Benefit
                    </h2>
                    <div class="row">
                        <div class="col-md-12">
                            <p> <?= $product_detail['benefit'] ?> </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
    <!-- <div class="container-fluid gtco-features" id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <h2><img class="card-img-top img-fluid" style="width: 200px;" src="<?= base_url('assets/iconku/layananku.gif') ?>" alt=""><br> Layanan yang kami tawarkan </h2>
                                    <p style="color:black; border-radius:80px;background: -webkit-linear-gradient(left, #fff, #e6143a);
                background: -ms-linear-gradient(left, #fff, #e6143a);
                background: -moz-linear-gradient(left, #fff, #e6143a);
                background: -o-linear-gradient(left, #fff, #e6143a);"> Kami berkomitmen untuk memberikan layanan pelanggan yang unggul, dengan dukungan teknis yang responsif dan solusi yang cepat. </p>
                </div>
                <div class="col-lg-8">
                    <svg id="bg-services" width="100%" viewBox="0 0 1000 800">
                        <defs>
                            <linearGradient id="PSgrad_02" x1="64.279%" x2="0%" y1="76.604%" y2="0%">
                                <stop offset="0%" stop-color="rgb(1,230,248)" stop-opacity="1" />
                                <stop offset="100%" stop-color="rgb(29,62,222)" stop-opacity="1" />
                            </linearGradient>
                        </defs>
                        <path fill-rule="evenodd" opacity="0.102" fill="url(#PSgrad_02)" d="M801.878,3.146 L116.381,128.537 C26.052,145.060 -21.235,229.535 9.856,312.073 L159.806,710.157 C184.515,775.753 264.901,810.334 338.020,792.380 L907.021,652.668 C972.912,636.489 1019.383,573.766 1011.301,510.470 L962.013,124.412 C951.950,45.594 881.254,-11.373 801.878,3.146 Z" />
                    </svg>
                    <div class="row">
                        <div class="col">
                            <div class="card text-center">
                                <div class="oval"> <img class="card-img-top img-fluid" src="<?= base_url('assets/iconku/pump.gif') ?>" alt=""></div>
                                <div class="card-body">
                                    <h4 class="card-title">Filling Monitoring Sistem (FMS)</h4>
                                    <p class="card-text">Sistem pemantauan yang dirancang untuk mengawasi dan mengontrol proses pengisian, baik itu dalam konteks produksi industri, pengisian bahan bakar, atau pengisian tangki. Sistem ini sering digunakan dalam berbagai industri, termasuk manufaktur, farmasi, makanan dan minuman, bahan bakar, dan kimia, untuk memastikan bahwa pengisian dilakukan dengan akurat, efisien, dan aman.</p>
                                </div>
                            </div>
                            <div class="card text-center">
                                <div class="oval"> <img class="card-img-top img-fluid" src="<?= base_url('assets/iconku/marketing.gif') ?>" alt=""></div>
                                <div class="card-body">
                                    <h4 class="card-title">Automatic Tank Gauge Monitoring (ATGM)</h4>
                                    <p class="card-text">Teknologi canggih yang dirancang untuk memantau dan mengontrol level bahan bakar atau cairan dalam tangki penyimpanan secara real-time. Sistem ini sangat penting dalam berbagai industri, termasuk bahan bakar, kimia, manufaktur, dan distribusi, untuk memastikan pengelolaan inventaris yang efisien dan aman.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <footer class="container-fluid" id="gtco-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-6" id="contact" style="margin-top: 50px;">
                    <?php if ($this->session->flashdata('pesan')) {
                        echo '  <div class="alert alert-success alert-dismissible">
               <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
               <h5> Message Berhasil Dikirim!</h5>';
                        echo  $this->session->flashdata('pesan');
                        echo ' </div>';
                    } ?>
                    <h4> Contact Us </h4>
                    <form action="<?= base_url('master/simpan_kontak') ?>" method="post">
                        <input type="text" name="nama_kontak" class="form-control" placeholder="Full Name">
                        <input type="email" name="email" class="form-control" placeholder="Email Address">
                        <textarea class="form-control" required name="message" placeholder="Message"></textarea>
                        <button type="submit" style="border: none;" class="submit-button">Kirim Pesan <i class="fa fa-angle-right" aria-hidden="true"></i></button>
                    </form>
                </div>
                <div class="col-lg-6">
                    <div class="row" style="margin-top: -50px;">
                        <div class="col-12">
                            <center>
                                <h4><img src="<?= base_url('assets/iconku/location.gif') ?>" width="100px" alt=""> LOCATION</h4>
                            </center>
                            <div class="map-container">
                                <iframe style="height: 300px;" class="img-fluid" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15863.831899294722!2d107.1256016319306!3d-6.269257477404838!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6985e853aaa2c3%3A0xd71e472da4946de!2sPT%20MUSANG%20TEKNOLOGI%20NUSANTARA!5e0!3m2!1sid!2sid!4v1718997257880!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <div class="container">
        <footer class="py-5">
            <div class="row">
                <div class="col-6 col-md-6 mb-3">
                    <h5>Quick Contact</h5>
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-muted">Email : marketing@musangten.com</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-muted">Phone : +62 0822-2058-8345</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-6 mb-3">
                    <h5>&copy;2024. All Rights Reserved. Design by MUSANG.</h5>
                </div>
            </div>
        </footer>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="<?= base_url('assets/musang/') ?>js/jquery-3.3.1.slim.min.js"></script>
    <script src="<?= base_url('assets/musang/') ?>js/popper.min.js"></script>
    <script src="<?= base_url('assets/musang/') ?>js/bootstrap.min.js"></script>
    <!-- owl carousel js-->
    <script src="<?= base_url('assets/musang/') ?>owl-carousel/owl.carousel.min.js"></script>
    <script src="<?= base_url('assets/musang/') ?>js/main.js"></script>

    <script>
        $(document).ready(function() {
            $(".img_1").hover(function() {
                $('.img_1_asli').css('display', 'block');
                $('.img_2_asli').css('display', 'none');
                $('.img_3_asli').css('display', 'none');
                $('.img_4_asli').css('display', 'none');
                $('.img_5_asli').css('display', 'none');
                $('.img_6_asli').css('display', 'none');
                $('.img_7_asli').css('display', 'none');
                $('.img_8_asli').css('display', 'none');
            });
            $(".img_2").hover(function() {
                $('.img_1_asli').css('display', 'none');
                $('.img_2_asli').css('display', 'block');
                $('.img_3_asli').css('display', 'none');
                $('.img_4_asli').css('display', 'none');
                $('.img_5_asli').css('display', 'none');
                $('.img_6_asli').css('display', 'none');
                $('.img_7_asli').css('display', 'none');
                $('.img_8_asli').css('display', 'none');
            });
            $(".img_3").hover(function() {
                $('.img_1_asli').css('display', 'none');
                $('.img_2_asli').css('display', 'none');
                $('.img_3_asli').css('display', 'block');
                $('.img_4_asli').css('display', 'none');
                $('.img_5_asli').css('display', 'none');
                $('.img_6_asli').css('display', 'none');
                $('.img_7_asli').css('display', 'none');
                $('.img_8_asli').css('display', 'none');
            });
            $(".img_4").hover(function() {
                $('.img_1_asli').css('display', 'none');
                $('.img_2_asli').css('display', 'none');
                $('.img_3_asli').css('display', 'none');
                $('.img_4_asli').css('display', 'block');
                $('.img_5_asli').css('display', 'none');
                $('.img_6_asli').css('display', 'none');
                $('.img_7_asli').css('display', 'none');
                $('.img_8_asli').css('display', 'none');
            });
            $(".img_5").hover(function() {
                $('.img_1_asli').css('display', 'none');;
                $('.img_2_asli').css('display', 'none');
                $('.img_3_asli').css('display', 'none');
                $('.img_4_asli').css('display', 'none');
                $('.img_5_asli').css('display', 'block');
                $('.img_6_asli').css('display', 'none');
                $('.img_7_asli').css('display', 'none');
                $('.img_8_asli').css('display', 'none');
            });
            $(".img_6").hover(function() {
                $('.img_1_asli').css('display', 'none');
                $('.img_2_asli').css('display', 'none');
                $('.img_3_asli').css('display', 'none');
                $('.img_4_asli').css('display', 'none');
                $('.img_5_asli').css('display', 'none');
                $('.img_6_asli').css('display', 'block');
                $('.img_7_asli').css('display', 'none');
                $('.img_8_asli').css('display', 'none');
            });
            $(".img_7").hover(function() {
                $('.img_1_asli').css('display', 'none');
                $('.img_2_asli').css('display', 'none');
                $('.img_3_asli').css('display', 'none');
                $('.img_4_asli').css('display', 'none');
                $('.img_5_asli').css('display', 'none');
                $('.img_6_asli').css('display', 'none');
                $('.img_7_asli').css('display', 'block');
                $('.img_8_asli').css('display', 'none');
            });
            $(".img_8").hover(function() {
                $('.img_1_asli').css('display', 'none');
                $('.img_2_asli').css('display', 'none');
                $('.img_3_asli').css('display', 'none');
                $('.img_4_asli').css('display', 'none');
                $('.img_5_asli').css('display', 'none');
                $('.img_6_asli').css('display', 'none');
                $('.img_7_asli').css('display', 'none');
                $('.img_8_asli').css('display', 'block');
            });
        });
    </script>
    <script>
        function changeImage(src) {
            document.getElementById('mainImage').src = src;
        }
    </script>
</body>

</html>