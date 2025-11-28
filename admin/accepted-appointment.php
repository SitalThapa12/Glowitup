<!DOCTYPE HTML>
<html>
<head>
<title>GlowItUP|| Accepted Appointment</title>

<!-- Additional CSS and JavaScript Imports -->
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link href="css/font-awesome.css" rel="stylesheet"> 

<!-- Scrollable Table Styles -->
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
		<!--left-fixed -navigation-->
		<?php include_once('includes/sidebar.php');?>
		<?php include_once('includes/header.php');?>

		<div id="page-wrapper">
			<div class="main-page">
				<div class="tables">
					<h3 class="title1">Accepted Appointment</h3>
					<div class="table-responsive-scroll">
						<h4>Accepted Appointment:</h4>
						<table class="table table-bordered">
							<thead>
								<tr>
									<th>#</th>
									<th>Appointment Number</th>
									<th>Name</th>
									<th>Mobile Number</th>
									<th>Appointment Date</th>
									<th>Appointment Time</th>
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$ret = mysqli_query($con, "SELECT tbluser.FirstName, tbluser.LastName, tbluser.MobileNumber, tblbook.ID AS bid, tblbook.AptNumber, tblbook.AptDate, tblbook.AptTime, tblbook.Status FROM tblbook JOIN tbluser ON tbluser.ID = tblbook.UserID WHERE tblbook.Status = 'Selected'");
								
								$cnt = 1;
								while ($row = mysqli_fetch_array($ret)) {
								?>
								<tr>
									<th scope="row"><?php echo $cnt; ?></th>
									<td><?php echo $row['AptNumber']; ?></td>
									<td><?php echo $row['FirstName'] . ' ' . $row['LastName']; ?></td>
									<td><?php echo $row['MobileNumber']; ?></td>
									<td><?php echo $row['AptDate']; ?></td>
									<td><?php echo $row['AptTime']; ?></td>
									<td><?php echo $row['Status'] ? $row['Status'] : "Not Updated Yet"; ?></td>
									<td>
										<a href="view-appointment.php?viewid=<?php echo $row['bid']; ?>" class="btn btn-primary">View</a>
										<a href="accepted-appointment.php?delid=<?php echo $row['bid']; ?>" class="btn btn-danger" onClick="return confirm('Are you sure you want to delete?')">Delete</a>
									</td>
								</tr>
								<?php 
									$cnt++;
								} 
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<?php include_once('includes/footer.php');?>
	</div>
</body>
</html>
<?php ?>
