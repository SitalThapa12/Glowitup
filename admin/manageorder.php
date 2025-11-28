<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');

if (strlen($_SESSION['bpmsaid'] == 0)) {
    header('location:logout.php');
} else {
    // Delete product (optional logic remains unchanged)
    if (isset($_GET['delid'])) {
        $pid = $_GET['delid'];
        $deleteQuery = mysqli_query($con, "DELETE FROM tblproduct WHERE id='$pid'");

        if ($deleteQuery) {
            echo "<script>alert('Product Deleted');</script>";
            echo "<script>window.location.href='manage-products.php'</script>";
        } else {
            echo "<script>alert('Error deleting product.');</script>";
        }
    }

    // ✅ Fetch all from transactions table
    $query = mysqli_query($con, "SELECT * FROM transactions");
    $transactionItems = [];
    while ($row = mysqli_fetch_assoc($query)) {
        $transactionItems[] = $row;
    }
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>GlowItUP || Manage Orders</title>
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css" />
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <link href="css/font-awesome.css" rel="stylesheet">
    <script src="js/jquery-1.11.1.min.js"></script>
</head> 
<body class="cbp-spmenu-push">
    <div class="main-content">
        <?php include_once('includes/sidebar.php'); ?>
        <?php include_once('includes/header.php'); ?>

        <div id="page-wrapper">
            <div class="main-page">
                <div class="tables">
                    <h3 class="title1">Manage Orders</h3>
                    <div class="table-responsive bs-example widget-shadow">
                        <h4> Order List:</h4>
                        <div class="table-container">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.N</th>
                                        <!-- <th>Order ID</th> -->
                                        <th>Amount (Rs)</th>
                                        <th>Purchase Order Name</th>
                                        <th>Status</th>
                                        <th>User ID</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 0; ?>
                                    <?php foreach ($transactionItems as $row) { ?>
                                        <tr>
                                            <td><?= ++$i ?></td>
                                            <!-- <td><?= htmlspecialchars($row['transaction_id']) ?></td> -->
                                            <td><?= number_format($row['amount'], 2) ?></td>
                                            <td><?= htmlspecialchars($row['purchase_order_name']) ?></td>
                                            <td><?= htmlspecialchars($row['status']) ?></td>
                                            <td><?= htmlspecialchars($row['user_id']) ?></td>
                                        </tr>
                                    <?php } ?>
                                    <?php if (empty($transactionItems)) { ?>
                                        <tr><td colspan="6">No transactions found.</td></tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <a href="dashboard.php"><button class="btn btn-primary">Back</button></a>
                    </div>
                </div>
            </div>

            <?php include_once('includes/footer.php'); ?>
        </div>
    </div>
    <script src="js/bootstrap.js"></script>
</body>
</html>
<?php } ?>
