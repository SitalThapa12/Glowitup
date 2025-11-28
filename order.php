<?php
include('includes/dbconnection.php');
include('includes/header.php');

// Check if user is logged in
if (!isset($_SESSION['bpmsuid'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['bpmsuid']; // Get the logged-in user's ID

// Fetch transactions of the logged-in user
$sql = "SELECT * FROM transactions WHERE user_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/style-starter.css">
    <title>My Orders</title>
    <style>
        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
        }
        th, td {
            padding: 10px 15px;
            border: 1px solid #ccc;
            text-align: center;
        }
        thead {
            background-color: #f8f8f8;
        }
    </style>
</head>
<body>

    <h1 style="text-align: center;">My Orders</h1>

    <table>
        <thead>
            <tr>
                
                <th>Amount (Rs)</th>
                <th>Purchase Order Name</th>
                <th>Status</th>
                <th>User ID</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    // echo "<td>" . htmlspecialchars($row['transaction_id']) . "</td>";
                    echo "<td>Rs. " . number_format($row['amount'], 2) . "</td>";
                    echo "<td>" . htmlspecialchars($row['purchase_order_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['user_id']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No orders found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <?php include('includes/footer.php'); ?>
</body>
</html>

<?php
$stmt->close();
$con->close();
?>
