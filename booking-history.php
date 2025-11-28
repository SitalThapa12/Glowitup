<?php 
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['bpmsuid']==0)) {
  header('location:logout.php');
} else {

?>
<!doctype html>
<html lang="en">
<head>
    <title>GlowItUp | Booking History</title>
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link href="https://fonts.googleapis.com/css?family=Josefin+Slab:400,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">
</head>
<body id="home">
<?php include_once('includes/header.php');?>

<script src="assets/js/jquery-3.3.1.min.js"></script> 
<script src="assets/js/bootstrap.min.js"></script>

<script>
$(function () {
  $('.navbar-toggler').click(function () {
    $('body').toggleClass('noscroll');
  })
});
</script>

<section class="w3l-inner-banner-main">
    <div class="about-inner contact">
        <div class="container">   
            <div class="main-titles-head text-center">
                <h3 class="header-name">Booking History</h3>
            </div>
        </div>
    </div>
</div>
<div class="breadcrumbs-sub">
<div class="container">   
<ul class="breadcrumbs-custom-path">
    <li class="right-side propClone"><a href="index.php">Home <span class="fa fa-angle-right" aria-hidden="true"></span></a></li>
    <li class="active">Booking History</li>
</ul>
</div>
</div>
</section>

<section class="w3l-contact-info-main" id="contact">
    <div class="contact-sec">
        <div class="container">
            <div class="cont-details">
                <div class="table-content table-responsive cart-table-content m-t-30">
                    <h4 style="padding-bottom: 20px;text-align: center;color: blue;">Appointment History</h4>
                    <table border="2" class="table">
                        <thead class="gray-bg">
                            <tr>
                                <th>#</th>
                                <th>Appointment Number</th>
                                <th>Service Name</th>
                                <th>Appointment Date</th>
                                <th>Appointment Time</th>
                                <th>Appointment Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $userid = $_SESSION['bpmsuid'];
                            $query = mysqli_query($con, "SELECT tbluser.ID as uid, tblbook.ID as bid, tblbook.AptNumber, tblservices.ServiceName, tblbook.AptDate, tblbook.AptTime, tblbook.Status 
                                                         FROM tblbook 
                                                         JOIN tbluser ON tbluser.ID = tblbook.UserID 
                                                         JOIN tblservices ON tblbook.ServiceID = tblservices.ID 
                                                         WHERE tbluser.ID = '$userid'");
                            $cnt = 1;
                            while ($row = mysqli_fetch_array($query)) { ?>
                                <tr>
                                    <td><?php echo $cnt; ?></td>
                                    <td><?php echo $row['AptNumber']; ?></td>
                                    <td><?php echo $row['ServiceName']; ?></td>
                                    <td><?php echo $row['AptDate']; ?></td>
                                    <td><?php echo $row['AptTime']; ?></td>
                                    <td>
                                        <?php 
                                        $status = $row['Status'];
                                        echo $status == '' ? 'Waiting for confirmation' : $status;
                                        ?>
                                    </td>
                                    <td><a href="appointment-detail.php?aptnumber=<?php echo $row['AptNumber']; ?>" class="btn btn-primary">View</a></td>
                                </tr>
                            <?php $cnt++; } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include_once('includes/footer.php');?>

<button onclick="topFunction()" id="movetop" title="Go to top">
    <span class="fa fa-long-arrow-up"></span>
</button>
<script>
window.onscroll = function () {
    scrollFunction()
};

function scrollFunction() {
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        document.getElementById("movetop").style.display = "block";
    } else {
        document.getElementById("movetop").style.display = "none";
    }
}

function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}
</script>
</body>
</html>
<?php } ?>
