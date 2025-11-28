<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
?>

<!doctype html>
<html lang="en">

<head>
    <title>GlowItUp| Home Page</title>

    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link href="https://fonts.googleapis.com/css?family=Josefin+Slab:400,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">
    <style>
        .css-slider {
            position: relative;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            background-color: yellow;
        }

        .container {
            display: flex;
            width: 100%;
            height: 100%;
            align-items: center;
            justify-content: space-between;
        }

        .banner-text {
            flex: 1;
            padding: 20px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: left;
            background-color: rgba(0, 0, 0, 0.5);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            border-radius: 10px;
        }

        .image-container {
            flex: 1;
            height: 100%;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }


        .image-container img {
            width: 100%;
            height: 90%;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease-in-out;
        }

        .image-container:hover img {
            transform: scale(1.1);
        }


        .grids-content .column {
            transition: transform 0.3s ease;
        }

        .grids-content .column:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .color-2 {
            background-color: #e0f7fa;
            padding: 20px;
            border-radius: 10px;
        }


        .action-button,
        .btn.logo-button {
            background: linear-gradient(45deg, #ff6f61, #de7f7f);
            color: black;
            border-radius: 30px;
            padding: 10px 20px;
            border: none;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .action-button:hover,
        .btn.logo-button:hover {
            background: linear-gradient(45deg, #de7f7f, #ff6f61);
            transform: scale(1.05);
        }


        .section-bg {
            background: url('assets/images/8.jpg') no-repeat center center/cover;
            padding: 50px 0;
            color: white;
        }

        .section-bg h3 {
            color: #fff;
        }


        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .banner-text,
            .image-container {
                width: 100%;
                text-align: center;
            }

            .image-container img {
                width: 100%;
                height: auto;
            }
        }


        .social-media {
            text-align: center;
            margin: 20px 0;
        }

        .row {
            display: flex;


            flex-wrap: wrap;
        }

        .social-icon {
            color: #fff;
            font-size: 24px;
            margin: 0 10px;
            transition: color 0.3s ease;
        }

        .social-icon:hover {
            color: #ff6f61;
        }

        .column2 {
            flex: 1;
            min-width: 300px;
            max-width: 48%;
            padding: 20px;
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 10px;
            transition: transform 0.3s ease;

        }

        .column2:hover {
            transform: scale(1.05);
        }

        .w3l-hero-headers-9 .container {
            display: flex;
            justify-content: space-between;
            position: relative;
            height: 100vh;
        }

        .image-container {
            flex: 1;
            overflow: hidden;
        }

        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .banner-text {
            position: absolute;
            top: 78%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            text-align: center;
            z-index: 2;

            background-color: rgba(0, 0, 0, 0.5);
            padding: 10px;
            border-radius: 5px;
            width: 100%;
        }

        .banner-text h4,
        .banner-text h3 {
            margin: 0;
            /* Remove default margins */
        }
    </style>
</head>

<body id="home">

    <?php include_once('includes/header.php'); ?>

    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script>
        $(function() {
            $('.navbar-toggler').click(function() {
                $('body').toggleClass('noscroll');
            })
        });
    </script>

    <div class="w3l-hero-headers-9">
        <div class="css-slider">
            <input id="slide-1" type="radio" name="slides" checked>

            <div class="container">
                <div class="banner-text">
                    <h4>Creative Styling</h4>
                    <h4>Be Bold. Be Beautiful. Be You</h4>
                </div>
                <div class="image-container">
                    <img src="images/Estée Lauder AERIN Rose Hand & Body Cream at Nordstrom, Size 5 Oz.jpg" alt="Slider Image">

                </div>

            </div>
        </div>
    </div>



    <section class="w3l-call-to-action_9">
        <div class="call-w3 section-bg">
            <div class="container">
                <div class="grids">
                    <div class="grids-content row">
                        <div class="column col-lg-4 col-md-6 color-2" style="background-color: #e0f7fa; padding: 20px; border-radius: 10px;">
                            <div>
                                <h4>Our Cosmetics is Most Popular</h4>
                                <p class="para">GlowItUp Cosmetics offers - Beauty Services</p>
                                <a href="about.php" class="action-button btn mt-md-4 mt-3" style="background-color: black; color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none;">Read more</a>

                            </div>
                        </div>

                        <div class="column col-lg-4 col-md-6 col-sm-6 back-image">
                            <img src="assets/images/5.jpg" alt="product" class="img-responsive">
                        </div>
                        <div class="column col-lg-4 col-md-6 col-sm-6 back-image2">
                            <img src="assets/images/10.jpg" alt="product" class="img-responsive">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="w3l-teams-15">
        <div class="team-single-main">
            <div class="container">
                <div class="row">
                    <!-- <div class="column2 image-text">
                    <h3 class="team-head">Come Experience the Secrets of Relaxation</h3>
                    <p class="para text"> We offer products such as skincare, makeup, haircare, fragrances, and beauty tools from various local 
                        and international brands. </p>
                    <a href="book-appointment.php" class="btn logo-button top-margin mt-4">Get An Appointment</a>
                </div> -->

                    <div class="column2 image-text">
                        <h3 class="team-head">Have a look towards our newly arrival products</h3>
                        <p class="para text">Best Beauty products at your home providing makeup products of different brands.</p>
                        <a href="book-appointment.php" class="btn logo-button top-margin mt-4">Get a product</a>
                    </div>
                </div>
            </div>
        </div>
    </section>






   
 <!-- productimages -->
  <section class="w3l-our-team">
    <div class="container">
        <div class="section-head text-center">
            <h3 class="title-big">Featured Cosmetics Products</h3>
        </div>
        <div class="row">
            <!-- Product 1 -->
            <div class="col-md-4">
                <div class="team-member">
                    <img src="images/Redvelvet (1).jpg" alt="Lipstick" class="img-responsive">
                    <h4>Matte Lipstick</h4>
                    <p>Long-lasting, vibrant color for all-day wear.</p>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="col-md-4">
                <div class="team-member">
                    <img src="images/cream.jpg" alt="Foundation" class="img-responsive">
                    <h4>Liquid Foundation</h4>
                    <p>Lightweight coverage that blends seamlessly into skin.</p>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="col-md-4">
                <div class="team-member">
                    <img src="images/Hyalu-Cica Water-Fit Sun Serum.jpg" alt="Skincare Cream" class="img-responsive">
                    <h4>Hydrating Face Cream</h4>
                    <p>Deep hydration with natural ingredients for glowing skin.</p>
                </div>
            </div>
        </div>
    </div>
</section>



 
 <style>
        .w3l-our-team .team-member {
            text-align: center;
            margin-bottom: 30px;
        }

        .w3l-our-team .team-member img {
            width: 350px;
            height: 350px;
            object-fit: cover;
            border-radius: 0;
            max-width: 100%;
            margin-top: 20px;
        }

        .w3l-our-team h4 {
            margin-top: 15px;
        }

        .w3l-our-team p {
            color: #777;
            margin-top: 5px;
        }
    </style>


    <?php include_once('includes/footer.php'); ?>

    <div class="social-media">
        <a href="https://facebook.com" target="_blank" class="social-icon"><i class="fa fa-facebook"></i></a>
        <a href="https://twitter.com" target="_blank" class="social-icon"><i class="fa fa-twitter"></i></a>
        <a href="https://instagram.com" target="_blank" class="social-icon"><i class="fa fa-instagram"></i></a>
    </div>

</body>

</html>