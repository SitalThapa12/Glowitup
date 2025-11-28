<?php 
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['bpmsuid']==0)) {
    header('location:logout.php');
} else {
    // Fetch the appointment number from the session
    if (isset($_SESSION['aptno'])) {
        // Query to get the service associated with the appointment
        $aptNo = $_SESSION['aptno'];
        $query = "SELECT ServiceID FROM tblbook WHERE AptNumber='$aptNo'";
        $result = mysqli_query($con, $query);
        
        if ($result) {
            $row = mysqli_fetch_array($result);
            $serviceID = $row['ServiceID'];

            // Update the service count by incrementing the count for that service
            $updateServiceCount = "UPDATE tblservices SET service_count = service_count + 1 WHERE ID='$serviceID'";
            mysqli_query($con, $updateServiceCount);
        } else {
            echo "Error fetching service ID: " . mysqli_error($con);
        }
    }
?>

<!doctype html>
<html lang="en">
  <head>
    <title>GlowItUp | Thank You page</title>

    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link href="https://fonts.googleapis.com/css?family=Josefin+Slab:400,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">
  </head>
  <body id="home">
<?php include_once('includes/header.php');?>

<script src="assets/js/jquery-3.3.1.min.js"></script> <!-- Common jquery plugin -->
<!--bootstrap working-->
<script src="assets/js/bootstrap.min.js"></script>
<!-- //bootstrap working-->
<!-- disable body scroll when navbar is active -->
<script>
$(function () {
  $('.navbar-toggler').click(function () {
    $('body').toggleClass('noscroll');
  })
});
</script>

<!-- breadcrumbs -->
<section class="w3l-inner-banner-main">
    <div class="about-inner contact">
        <div class="container">   
            <div class="main-titles-head text-center">
            <h3 class="header-name">Appointment Confirmation</h3>
        </div>
    </div>
</div>
<div class="breadcrumbs-sub">
    <div class="container">   
        <ul class="breadcrumbs-custom-path">
            <li class="right-side propClone"><a href="index.php" class="">Home <span class="fa fa-angle-right" aria-hidden="true"></span></a> </li>
            <li class="active">Thank You</li>
        </ul>
    </div>
</div>
</section>
<!-- breadcrumbs end -->

<section class="w3l-contact-info-main" id="contact">
    <div class="contact-sec">
        <div class="container">
            <div>
                <h4 class="w3ls_head">Thank you for applying. Your Appointment no is <?php echo $_SESSION['aptno']; ?> </h4>
            </div>
        </div>
    </div>
</section>

<?php include_once('includes/footer.php');?>

<!-- Move to top -->
<button onclick="topFunction()" id="movetop" title="Go to top">
    <span class="fa fa-long-arrow-up"></span>
</button>
<script>
    // When the user scrolls down 20px from the top of the document, show the button
    window.onscroll = function () {
        scrollFunction();
    };

    function scrollFunction() {
        if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
            document.getElementById("movetop").style.display = "block";
        } else {
            document.getElementById("movetop").style.display = "none";
        }
    }

    // When the user clicks on the button, scroll to the top of the document
    function topFunction() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    }
</script>
<!-- /Move to top -->
</body>
</html>

<?php 
    // Unset the appointment number session variable after use
    unset($_SESSION['aptno']);
} 
?>
