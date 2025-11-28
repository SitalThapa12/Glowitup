<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

// Fetch admin details
$adid = $_SESSION['bpmsaid'];
$ret = mysqli_query($con, "SELECT AdminName FROM tbladmin WHERE ID='$adid'");
$row = mysqli_fetch_array($ret);
$name = $row['AdminName'];

// Get count of new notifications
$newNotificationsQuery = mysqli_query($con, "SELECT COUNT(*) AS newNotifications FROM tblbook WHERE viewed = 0");
$newNotificationsResult = mysqli_fetch_assoc($newNotificationsQuery);
$newNotifications = $newNotificationsResult['newNotifications'];
?>

<div class="sticky-header header-section">
    <div class="header-left">
        <button id="showLeftPush"><i class="fa fa-bars"></i></button>
        <div class="logo" style="display: inline-block; vertical-align: middle;">
            <a href="index.php">
                <h1>GlowItUp</h1>
                
            </a>
        </div>
        <div class="clearfix"></div>
    </div>

    <div class="header-right">
        <div class="profile_details_left">
            <ul class="nofitications-dropdown">
                <li class="dropdown head-dpdn">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-bell"></i>
                        <?php if ($newNotifications > 0) { ?>
                            <span class="badge blue"><?php echo $newNotifications; ?></span>
                        <?php } ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <div class="notification_header">
                                <h3>You have <?php echo $newNotifications; ?> new notification(s)</h3>
                            </div>
                        </li>
                        <li>
                            <div class="notification_desc">
                                <?php
                                $ret1 = mysqli_query($con, "SELECT tbluser.FirstName, tbluser.LastName, tblbook.ID as bid, tblbook.AptNumber 
                                                             FROM tblbook 
                                                             JOIN tbluser ON tbluser.ID = tblbook.UserID 
                                                             WHERE tblbook.viewed = 0 
                                                             ORDER BY tblbook.ID DESC 
                                                             LIMIT 1");
                                $num = mysqli_num_rows($ret1);
                                if ($num > 0) {
                                    while ($result = mysqli_fetch_array($ret1)) {
                                        echo "<a class='dropdown-item' href='new-appointment.php?viewid={$result['bid']}'>New appointment from {$result['FirstName']} {$result['LastName']} ({$result['AptNumber']})</a><hr />";
                                    }
                                } else {
                                    echo "<p>No new notifications</p>";
                                }
                                ?>
                            </div>
                        </li>
                        <li>
                            <div class="notification_bottom">
                                <a href="new-appointment.php">See all notifications</a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
            <div class="clearfix"></div>
        </div>

        <!-- Profile details for Admin -->
        <div class="profile_details">
            <ul>
                <li class="dropdown profile_details_drop">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                        <div class="profile_img">
                            <!-- <span class="prfil-img"><img src="images/img1.jpg" alt="" width="50" height="50"></span> -->
                            <div class="user-name">
                                <p><?php echo $name; ?></p>
                                <span>Administrator</span>
                            </div>
                            <i class="fa fa-angle-down lnr"></i>
                            <i class="fa fa-angle-up lnr"></i>
                            <div class="clearfix"></div>
                        </div>
                    </a>
                    <ul class="dropdown-menu drp-mnu">
                        <li><a href="change-password.php"><i class="fa fa-cog"></i> Settings</a></li>
                        <li><a href="admin-profile.php"><i class="fa fa-user"></i> Profile</a></li>
                        <li><a href="index.php"><i class="fa fa-sign-out"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <div class="clearfix"></div>
</div>

<!-- Include jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
<script>
document.querySelector('.nofitications-dropdown .fa-bell').addEventListener('click', function() {
    fetch('update_viewed_status.php')
    .then(response => response.text())
    .then(data => {
        // Hide the notification badge after updating status
        document.querySelector('.badge').style.display = 'none';
    })
    .catch(error => console.log('Error:', error));
});
</script>
