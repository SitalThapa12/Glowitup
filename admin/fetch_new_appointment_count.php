<?php
session_start();
include('includes/dbconnection.php');

// Define the time range for "recently booked" (e.g., last 30 seconds)
$query = "SELECT COUNT(*) as new_count FROM tblbook 
          WHERE Status IS NULL AND BookingDate >= NOW() - INTERVAL 1 DAY";
          
$result = mysqli_query($con, $query);
$data = mysqli_fetch_assoc($result);

// Return the count of new appointments within the defined range
echo $data['new_count'];
?>
