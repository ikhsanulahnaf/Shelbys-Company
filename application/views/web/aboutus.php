<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>About Us - Shelby's Company</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="About Shelby's Company" name="keywords">
    <meta content="Learn more about Shelby's Company" name="description">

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

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .navbar {
            background-color: #f4a261;
            padding: 10px 20px;
        }
        .navbar .nav-link {
            color: #fff;
            font-weight: 600;
            margin: 0 15px;
            transition: color 0.3s;
        }
        .navbar .nav-link:hover {
            color: #000;
        }
        .navbar .nav-link.active {
            color: #000;
        }
        .topbar {
            background-color: #2a2a2a;
            color: #fff;
            padding: 10px 20px;
        }
        .about-section {
            padding: 80px 20px;
            background-color: #fff;
            text-align: center;
        }
        .about-section h1 {
            color: #f4a261;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .about-section p {
            color: #333;
            font-size: 18px;
            margin: 20px auto;
            line-height: 1.6;
            max-width: 800px;
        }
        .about-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .feature-box {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .feature-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        }
        .feature-box i {
            font-size: 50px;
            color: #f4a261;
            margin-bottom: 20px;
        }
        .feature-box h4 {
            font-size: 22px;
            color: #333;
            margin-bottom: 15px;
        }
        .feature-box p {
            font-size: 16px;
            color: #555;
        }
        footer {
            background: #2a2a2a;
            color: #fff;
            padding: 20px;
            text-align: center;
            margin-top: 50px;
        }
        footer p {
            margin: 0;
            font-size: 14px;
        }
    </style>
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
                                <a href="<?php echo site_url('web/course'); ?>" class="nav-link">CoffeeShop</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo site_url('web/aboutus'); ?>" class="nav-link active">About Us</a>   
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- About Us Section Start -->
    <div class="about-section">
        <h1>About Shelby's Company</h1>
        <p>Welcome to Shelby's Company, your trusted destination for the ultimate coffee experience. Established with a passion for coffee and community, we strive to create a welcoming space where everyone can enjoy premium quality beverages and meaningful connections. At Shelby's Company, we believe that coffee is more than just a drink—it’s an experience that brings people together. From the careful selection of the finest coffee beans to crafting every cup with precision, we are committed to delivering excellence.</p>

    <!-- About Us Section End -->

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
