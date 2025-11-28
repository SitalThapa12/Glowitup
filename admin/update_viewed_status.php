<?php
include('includes/dbconnection.php');
$updateQuery = "UPDATE tblbook SET viewed = 1 WHERE viewed = 0";
if (mysqli_query($con, $updateQuery)) {
    echo "Success";
} else {
    echo "Error: " . mysqli_error($con);
}
?>
