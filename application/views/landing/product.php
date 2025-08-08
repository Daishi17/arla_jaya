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
                    <li class="nav-item"><a style="font-size:20px;color:black;font-weight:bold" class="nav-link" href="#contact">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container-fluid gtco-banner-area" style="margin-top: -50px;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="">
                        <img style="width: 100%;height:100%;border-radius:20px;margin-right:100px;margin-top:50px;" class="img_6_asli card-img-top img-fluid" src="<?= base_url('assets/iconku/truckku.jpg') ?>" alt="">
                        <?php $no = 1;
                        foreach ($product as $key => $value) { ?>
                            <img style="display:none;width: 100%;height:100%;border-radius:20px;margin-right:100px;margin-top:50px;" style="display: none;" class="img_<?= $no++ ?>_asli card-img-top img-fluid" src="<?= base_url('gambar/') . $value['gambar'] ?>" alt="">
                        <?php } ?>
                        <img style="display:none; width: 100%;height:100%;border-radius:20px;margin-right:100px;margin-top:50px;" class="img_8_asli card-img-top img-fluid" src="<?= base_url('assets/iconku/data8.png') ?>" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <center>
            <div class="row">
                <?php $no = 1;
                foreach ($master_kategori as $key => $value) { ?>
                    <div class="col-md-3 mt-4 ml-5">
                        <a style="font-size:14px;color:black;font-weight:bold" class="nav-link" target="_blank" href="<?= base_url('landing_musang/product_filter/') . $value['id_product_kategori'] ?>">
                            <div class="angga card" style="width: 20rem;box-shadow: -3px -1px 21px 3px rgba(0,0,0,0.45);
-webkit-box-shadow: -3px -1px 21px 3px rgba(0,0,0,0.45);
-moz-box-shadow: -3px -1px 21px 3px rgba(0,0,0,0.45);border-radius:20px;">
                                <div class="card-body">
                                    <!-- <h5 class="card-title"></h5> -->
                                    <center>
                                        <h6 class="card-subtitle mb-2 text-muted"><?= $value['judul'] ?>
                                        </h6>
                                    </center>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </center>
    </div>
    <div class="container">
        <div class="row">
            <?php $no = 1;
            foreach ($our_product as $key => $value) { ?>
                <div class="col-md-3 mt-5 mb-5">
                    <a style="text-decoration: none;color:black;" href="<?= base_url('landing_musang/detail_our_product/') . $value['id_our_product'] ?>">
                        <div class="card" style="width: 20;box-shadow: -3px -1px 21px 3px rgba(0,0,0,0.45);
-webkit-box-shadow: -3px -1px 21px 3px rgba(0,0,0,0.45);
-moz-box-shadow: -3px -1px 21px 3px rgba(0,0,0,0.45);">
                            <img src="<?= base_url('gambar/') . $value['gambar'] ?>" style="border-radius:5px;height:100%" class="img-fluid" alt="...">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item"><?= $value['judul'] ?></li>
                                <!-- <li class="list-group-item"><?= $value['isi'] ?></li> -->
                            </ul>
                        </div>
                    </a>
                </div>
            <?php } ?>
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