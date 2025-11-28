<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['bpmsaid'] == 0)) {
    header('location:logout.php');
} else {
    // Code for deletion of appointment
    if (isset($_GET['delid'])) {
        $sid = $_GET['delid'];
        mysqli_query($con, "DELETE FROM tblbook WHERE ID ='$sid'");
        echo "<script>alert('Data Deleted');</script>";
        echo "<script>window.location.href='new-appointment.php'</script>";
    }

    // Check if a new appointment is being submitted
    if (isset($_POST['submit'])) {
        // Assuming your form fields are named accordingly
        $userID = mysqli_real_escape_string($con, $_POST['user_id']);
        $appointmentNumber = mysqli_real_escape_string($con, $_POST['apt_number']);
        $appointmentDate = mysqli_real_escape_string($con, $_POST['apt_date']);
        $appointmentTime = mysqli_real_escape_string($con, $_POST['apt_time']);
        $serviceID = mysqli_real_escape_string($con, $_POST['service_id']); // New service ID field

        // Fetch the service name based on the service ID
        $serviceQuery = mysqli_query($con, "SELECT ServiceName FROM tblservices WHERE ID='$serviceID'");
        $serviceRow = mysqli_fetch_array($serviceQuery);
        $serviceName = $serviceRow['ServiceName'];

        // Insert new appointment into the tblbook table
        $insertAppointmentQuery = "INSERT INTO tblbook (UserID, AptNumber, AptDate, AptTime, ServiceID, ServiceName) 
                                    VALUES ('$userID', '$appointmentNumber', '$appointmentDate', '$appointmentTime', '$serviceID', '$serviceName')";
        $insertResult = mysqli_query($con, $insertAppointmentQuery);

        // Check if the appointment was inserted successfully
        if ($insertResult) {
            // Increment appointment count
            $incrementCountQuery = "UPDATE tblappointment_count SET count = count + 1 WHERE id = 1";
            mysqli_query($con, $incrementCountQuery);
            echo "<script>alert('Appointment booked successfully!');</script>";
        } else {
            echo "<script>alert('Error booking appointment.');</script>";
        }
    }
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>GlowItUP|| New Appointment</title>
    <!-- Bootstrap Core CSS -->
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css" />
    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <!-- Font Awesome icons -->
    <link href="css/font-awesome.css" rel="stylesheet">
    <!-- JS -->
    <script src="js/jquery-1.11.1.min.js"></script>
    <script src="js/modernizr.custom.js"></script>
    <style>
        /* Scrollable table container with fixed header */
        .table-responsive-scroll {
            max-height: 400px;  /* Adjust the height of the scrollable table body */
            overflow-y: auto;
            position: relative;
        }

        /* Make the table header sticky */
        .table-responsive-scroll table thead th {
            position: sticky;
            top: 0;
            background-color: #fff; /* Header background */
            z-index: 10;
            box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1); /* Optional shadow for header */
        }

        /* Scrollbar styling */
        .table-responsive-scroll::-webkit-scrollbar {
            width: 8px;
        }
        .table-responsive-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .table-responsive-scroll::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        .table-responsive-scroll::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>

<body class="cbp-spmenu-push">
    <div class="main-content">
        <!-- Sidebar -->
        <?php include_once('includes/sidebar.php'); ?>
        <!-- Header -->
        <?php include_once('includes/header.php'); ?>
        <!-- Main Content -->
        <div id="page-wrapper">
            <div class="main-page">
                <div class="tables">
                    <h3 class="title1">New Appointment</h3>
                    <div>
                        <!-- Scrollable Table -->
                        <div class="table-responsive-scroll">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Appointment Number</th>
                                        <th>Name</th>
                                        <th>Mobile Number</th>
                                        <th>Appointment Date</th>
                                        <th>Appointment Time</th>
                                        <th>Service Name</th> <!-- Added Service Name Column -->
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
<?php
    // Fetch all new appointments that are not yet confirmed
    $ret = mysqli_query($con, "SELECT 
        tbluser.FirstName, tbluser.LastName, tbluser.MobileNumber, tblbook.ID as bid, 
        tblbook.AptNumber, tblbook.AptDate, tblbook.AptTime, tblbook.ServiceName, tblbook.Status 
        FROM tblbook 
        JOIN tbluser ON tbluser.ID=tblbook.UserID 
        WHERE tblbook.Status IS NULL OR tblbook.Status = ''");

    $num_rows = mysqli_num_rows($ret); 
    echo "<script>console.log('Number of new appointments: ' + $num_rows);</script>";

    $cnt = 1;
    while ($row = mysqli_fetch_array($ret)) {
?>
            <tr>
                <th scope="row"><?php echo $cnt; ?></th>
                <td><?php echo $row['AptNumber']; ?></td>
                <td><?php echo $row['FirstName'] . " " . $row['LastName']; ?></td>
                <td><?php echo $row['MobileNumber']; ?></td>
                <td><?php echo $row['AptDate']; ?></td>
                <td><?php echo $row['AptTime']; ?></td>
                <td><?php echo $row['ServiceName']; ?></td> <!-- Display Service Name -->
                <td><?php echo ($row['Status'] == "") ? "Not Updated Yet" : $row['Status']; ?></td>
                <td>
                    <a href="view-appointment.php?viewid=<?php echo $row['bid']; ?>" class="btn btn-primary">View</a>
                    <a href="new-appointment.php?delid=<?php echo $row['bid']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
                </td>
            </tr>
<?php
        $cnt++;
    }
?>
                                </tbody>
                            </table>
                        </div> <!-- End Scrollable Table -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer -->
        <?php include_once('includes/footer.php'); ?>
    </div>

    <!-- JS -->
    <script src="js/classie.js"></script>
    <script>
        var menuLeft = document.getElementById('cbp-spmenu-s1'),
            showLeftPush = document.getElementById('showLeftPush'),
            body = document.body;

        showLeftPush.onclick = function() {
            classie.toggle(this, 'active');
            classie.toggle(body, 'cbp-spmenu-push-toright');
            classie.toggle(menuLeft, 'cbp-spmenu-open');
            disableOther('showLeftPush');
        };

        function disableOther(button) {
            if (button !== 'showLeftPush') {
                classie.toggle(showLeftPush, 'disabled');
            }
        }
    </script>
    <!-- scrolling js -->
    <script src="js/jquery.nicescroll.js"></script>
    <script src="js/scripts.js"></script>
    <!-- Bootstrap JS -->
    <script src="js/bootstrap.js"> </script>
</body>
</html>
<?php } ?>  
