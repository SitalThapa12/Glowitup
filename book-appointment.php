<?php 
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['bpmsuid']) == 0) {
    header('location:logout.php');
    exit; 
} 

if (isset($_POST['submit'])) {
    $uid = $_SESSION['bpmsuid'];
    $adate = $_POST['adate'];
    $atime = $_POST['atime'];
    $msg = $_POST['message'];
    $service_id = $_POST['service']; 
    $aptnumber = mt_rand(100000000, 999999999); 

    // Fetch service name based on service ID
    $serviceQuery = mysqli_query($con, "SELECT ServiceName FROM tblservices WHERE ID='$service_id'");
    if (!$serviceQuery) {
        echo '<script>alert("Error fetching service: ' . mysqli_error($con) . '")</script>';
        exit;
    }

    $serviceRow = mysqli_fetch_array($serviceQuery);
    if ($serviceRow) {
        $service_name = $serviceRow['ServiceName']; 

        // Insert booking with 'viewed' set to 0 (unviewed)
        $stmt = $con->prepare("INSERT INTO tblbook (UserID, AptNumber, AptDate, AptTime, Message, ServiceID, ServiceName, viewed) VALUES (?, ?, ?, ?, ?, ?, ?, 0)");
        $stmt->bind_param("issssss", $uid, $aptnumber, $adate, $atime, $msg, $service_id, $service_name);

        if ($stmt->execute()) {
            // Get the appointment number for session
            $ret = mysqli_query($con, "SELECT AptNumber FROM tblbook WHERE UserID='$uid' ORDER BY ID DESC LIMIT 1") or die(mysqli_error($con));
            $result = mysqli_fetch_array($ret);
            $_SESSION['aptno'] = $result['AptNumber'];

            // Redirect to thank-you page
            echo "<script>window.location.href='thank-you.php'</script>";  
            exit;
        } else {
            echo '<script>alert("Something Went Wrong. MySQL Error: ' . $stmt->error . '")</script>';
        }
        $stmt->close(); 
    } else {
        echo '<script>alert("Service not found. Please select a valid service.")</script>';
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>GlowItUP | Appointment Page</title>
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link href="https://fonts.googleapis.com/css?family=Josefin+Slab:400,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Added jQuery -->
</head>
<body id="home">
<?php include_once('includes/header.php'); ?>

<section class="w3l-inner-banner-main">
    <div class="about-inner contact">
        <div class="container">   
            <div class="main-titles-head text-center">
                <h3 class="header-name">Book Appointment</h3>
            </div>
        </div>
    </div>
</section>

<section class="w3l-contact-info-main" id="contact">
    <div class="contact-sec">
        <div class="container">
            <div class="d-grid contact-view">
                <div class="cont-details">
                    <?php
                    $ret = mysqli_query($con, "SELECT * FROM tblpage WHERE PageType='contactus'");
                    while ($row = mysqli_fetch_array($ret)) {
                    ?>
                    <div class="cont-top">
                        <div class="cont-left text-center">
                            <span class="fa fa-phone text-primary"></span>
                        </div>
                        <div class="cont-right">
                            <h6>Call Us</h6>
                            <p class="para"><a href="tel:+<?php echo $row['MobileNumber']; ?>">+<?php echo $row['MobileNumber']; ?></a></p>
                        </div>
                    </div>
                    <div class="cont-top margin-up">
                        <div class="cont-left text-center">
                            <span class="fa fa-envelope-o text-primary"></span>
                        </div>
                        <div class="cont-right">
                            <h6>Email Us</h6>
                            <p class="para"><a href="mailto:<?php echo $row['Email']; ?>" class="mail"><?php echo $row['Email']; ?></a></p>
                        </div>
                    </div>
                    <div class="cont-top margin-up">
                        <div class="cont-left text-center">
                            <span class="fa fa-map-marker text-primary"></span>
                        </div>
                        <div class="cont-right">
                            <h6>Address</h6>
                            <p class="para"><?php echo $row['PageDescription']; ?></p>
                        </div>
                    </div>
                    <div class="cont-top margin-up">
                        <div class="cont-left text-center">
                            <span class="fa fa-clock-o text-primary"></span>
                        </div>
                        <div class="cont-right">
                            <h6>Time</h6>
                            <p class="para"><?php echo $row['Timing']; ?></p>
                        </div>
                    </div>
                    <?php } ?> 
                </div>
                <div class="map-content-9 mt-lg-0 mt-4">
                <form method="post">
    <div style="padding-top: 30px;">
        <label>Service Name</label>
        <select class="form-control" name="service" required>
            <option value="">-- Select a Service --</option>
            <?php
            $serviceQuery = mysqli_query($con, "SELECT * FROM tblservices");
            while ($serviceRow = mysqli_fetch_array($serviceQuery)) {
                echo '<option value="'.$serviceRow['ID'].'">'.$serviceRow['ServiceName'].'</option>';
            }
            ?>
        </select>
    </div>
    <div style="padding-top: 30px;">
        <label>Appointment Date</label>
        <input type="date" class="form-control appointment_date" name="adate" id='adate' required>
    </div>
    <div style="padding-top: 30px;">
        <label>Appointment Time</label>
        <select class="form-control" name="atime" id="atime" required>
            <option value="">-- Select a Time --</option>
            <?php
            for ($hour = 10; $hour <= 19; $hour++) {
                for ($minute = 0; $minute < 60; $minute += 30) {
                    $time = sprintf("%02d:%02d", $hour, $minute);
                    echo '<option value="'.$time.'">'.$time.'</option>';
                }
            }
            ?>
        </select>
    </div>
    <div style="padding-top: 30px;">
        <textarea class="form-control" id="message" name="message" placeholder="Message"></textarea>
    </div>
    <button type="submit" class="btn btn-contact" name="submit">Make an Appointment</button>
</form>

                </div>
            </div>
        </div>
    </div>
</section>

<?php include_once('includes/footer.php'); ?>

<button onclick="topFunction()" id="movetop" title="Go to top">
    <span class="fa fa-long-arrow-up"></span>
</button>

<script>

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

    function topFunction() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
    }

    $(function(){
        var dtToday = new Date();
        
        var month = dtToday.getMonth() + 1;
        var day = dtToday.getDate();
        var year = dtToday.getFullYear();
        
        if(month < 10) {
            month = '0' + month.toString();
        }
        if(day < 10) {
            day = '0' + day.toString();
        }

        var maxDate = year + '-' + month + '-' + day;
        $('.appointment_date').attr('min', maxDate);
    });
</script>
</body>
</html>