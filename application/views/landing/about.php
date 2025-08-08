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
    <title></title>
    <style>
        body {
            font-family: Arial, sans-serif;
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
        <div class="container"><a class="navbar-brand"> <img style="width: 70px;border-radius:50px;" src="<?= base_url('assets/iconku/musanglogo.jpg') ?>" alt=""> MuTeN 無添 </a>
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
                    <li class="nav-item"><a style="font-size:20px;color:black;font-weight:bold" class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a style="font-size:20px;color:black;font-weight:bold" class="nav-link" href="<?= base_url('landing_musang/product') ?>">Product</a></li>
                    <li class="nav-item"><a style="font-size:20px;color:black;font-weight:bold" class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>


    <div class="container-fluid gtco-feature" id="services">
        <div class="container">
            <div class="row">
                <div class="col-md-7">
                    <div class="cover">
                        <div class="card">
                            <svg class="back-bg" width="100%" viewBox="0 0 900 700" style="position:absolute; z-index: -1">
                                <defs>
                                    <linearGradient id="PSgrad_01" x1="64.279%" x2="0%" y1="76.604%" y2="0%">
                                        <stop offset="0%" stop-color="rgb(1,230,248)" stop-opacity="1" />
                                        <stop offset="100%" stop-color="rgb(29,62,222)" stop-opacity="1" />
                                    </linearGradient>
                                </defs>
                                <path fill-rule="evenodd" opacity="0.102" fill="url(#PSgrad_01)" d="M616.656,2.494 L89.351,98.948 C19.867,111.658 -16.508,176.639 7.408,240.130 L122.755,546.348 C141.761,596.806 203.597,623.407 259.843,609.597 L697.535,502.126 C748.221,489.680 783.967,441.432 777.751,392.742 L739.837,95.775 C732.096,35.145 677.715,-8.675 616.656,2.494 Z" />
                            </svg>

                            <svg width="100%" viewBox="0 0 700 500">
                                <clipPath id="clip-path">
                                    <path d="M89.479,0.180 L512.635,25.932 C568.395,29.326 603.115,76.927 590.357,129.078 L528.827,380.603 C518.688,422.048 472.661,448.814 427.190,443.300 L73.350,400.391 C32.374,395.422 -0.267,360.907 -0.002,322.064 L1.609,85.154 C1.938,36.786 40.481,-2.801 89.479,0.180 Z"></path>
                                </clipPath>
                                <?php foreach ($banner as $key => $value) { ?>
                                    <image clip-path="url(#clip-path)" xlink:href="<?= base_url('gambar/') ?><?= $value['gambar'] ?>" width="100%" height="465" class="svg__image"></image>
                                <?php } ?>

                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <h2 style="border-radius:80px;"> <?php foreach ($banner as $key => $value) { ?>
                            <?= $value['judul'] ?>
                        <?php } ?>
                    </h2>
                    <?php foreach ($banner_detail as $key => $value) { ?>
                        <div class="row">
                            <div class="col-md-2">
                                <img style="width: 80px;" src="<?= base_url('gambar/') ?><?= $value['gambar'] ?>" alt="">
                            </div>
                            <div class="col-md-10">
                                <p> <?= $value['judul'] ?> </p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
    <br><br><br>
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
</body>

</html>