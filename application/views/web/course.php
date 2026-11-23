<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>CoffeeShop - Shelby's Company</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="<?=base_url()?>assets/web/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?=base_url()?>assets/web/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?=base_url()?>assets/web/css/style.css" rel="stylesheet">
</head>

<body>
   <!-- Topbar Start -->
   <div class="container-fluid d-none d-lg-block">
        <div class="row align-items-center py-4 px-xl-5">
            <div class="col-lg-3">
                <a href="" class="text-decoration-none">
                    <h1 class="m-0"><span class="text-primary">Shelby's</span>Company</h1>
                </a>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


     <!-- Navbar Start -->
    <div class="container-fluid">
    <div class="row border-top px-xl-5 justify-content-center">
        <div class="col-lg-6 d-flex align-items-center justify-content-center">
            <a class="d-flex align-items-center justify-content-center bg-secondary text-decoration-none">
            <div class="col-lg-10">
                <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0">
                    <a href="" class="text-decoration-none d-block d-lg-none">
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                        </button>
                    <div class="collapse navbar-collapse justify-content-center" id="navbarCollapse">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a href="." class="nav-link">Home</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo site_url('web/map'); ?>" class="nav-link">Map</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo site_url('web/course'); ?>" class="nav-link active">CoffeeShop</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo site_url('web/aboutus'); ?>" class="nav-link">About Us</a>   
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- CoffeeShop Content Start -->
    <div class="container content">
        <div class="row">
            <!-- CoffeeShop Item -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <img src="<?=base_url()?>assets/dokumen_cafe/Tuku.jpg" class="card-img-top" alt="Coffee Shop">
                    <div class="card-body">
                        <h5 class="card-title">Toko Kopi Tuku</h5>
                        <p class="card-text"><strong>Address:</strong> Jl. Meruya Selatan No.19</p>
                        <p class="card-text"><strong>Opening Hours:</strong> 7:00 AM - 09:00 PM</p>
                    </div>
                </div>
            </div>
            <!-- CoffeeShop Item -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <img src="<?=base_url()?>assets/dokumen_cafe/Dia.jpg" class="card-img-top" alt="Coffee Shop">
                    <div class="card-body">
                        <h5 class="card-title">Coffee Dia</h5>
                        <p class="card-text"><strong>Address:</strong> Jl. Taman Daan Mogot I No.5</p>
                        <p class="card-text"><strong>Opening Hours:</strong> 10:00 AM - 09:00 PM</p>
                    </div>
                </div>
            </div>
            <!-- CoffeeShop Item -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <img src="<?=base_url()?>assets/dokumen_cafe/Eatime.jpg" class="card-img-top" alt="Coffee Shop">
                    <div class="card-body">
                        <h5 class="card-title">Eatime Stories</h5>
                        <p class="card-text"><strong>Address:</strong> Jl. Dr. Susilo Raya No.19</p>
                        <p class="card-text"><strong>Opening Hours:</strong> 11:00 AM - 11:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- CoffeeShop Content End -->

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white py-5 px-sm-3 px-lg-5" style="margin-top: 90px;">
        <div class="row pt-5">
            <div class="col-lg-7 col-md-12">
                <div class="row">
                    <div class="col-md-6 mb-5">
                        <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Contact</h5>
                        <p><i class="fa fa-map-marker-alt mr-2"></i>Komplek DPR RI Pribadi Blok K-55</p>
                        <p><i class="fa fa-phone-alt mr-2"></i>081959482002</p>
                        <p><i class="fa fa-envelope mr-2"></i>shelbyscompany@gmail.com</p>
                        <div class="d-flex justify-content-start mt-4">
                            <a class="btn btn-outline-light btn-square mr-2" href="#"><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-outline-light btn-square mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-square mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                            <a class="btn btn-outline-light btn-square" href="#"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col-md-6 mb-5">
                        <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Our Mitra</h5>
                        <div class="d-flex flex-column justify-content-start">
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>La Marzocco</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Otten</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Excelso</a>
                            <a class="text-white mb-2" href="#"><i class="fa fa-angle-right mr-2"></i>Nescafe</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 col-md-12 mb-5">
                <h5 class="text-primary text-uppercase mb-4" style="letter-spacing: 5px;">Email Us</h5>
                <div class="w-100">
                    <div class="input-group">
                        <input type="text" class="form-control border-light" style="padding: 30px;" placeholder="Your Text">
                        <div class="input-group-append">
                            <button class="btn btn-primary px-4">Send</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-white border-top py-4 px-sm-3 px-md-5" style="border-color: rgba(256, 256, 256, .1) !important;">
        <div class="row">
            <div class="col-lg-6 text-center text-md-left mb-3 mb-md-0">
                <p class="m-0 text-white">&copy; <a href="#">ShelbysCompany</a>. All Rights Reserved. Designed by <a href="https://htmlcodex.com">HTML Codex</a>
                </p>
            </div>
            <div class="col-lg-6 text-center text-md-right">
                <ul class="nav d-inline-flex">
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Privacy</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Terms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">FAQs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white py-0" href="#">Help</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Footer End -->
</body>

</html>
