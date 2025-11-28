<?php
session_start();
include('includes/dbconnection.php');

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get parameters from the URL
$status = $_GET['status'] ?? null;
$transaction_id = $_GET['transaction_id'] ?? null;
$amount = $_GET['amount'] ?? null;
$purchase_order_id = $_GET['purchase_order_id'] ?? null;
$purchase_order_name = $_GET['purchase_order_name'] ?? null; // This contains the product name

// Log values for debugging
error_log("Transaction ID: $transaction_id, Amount: $amount, PO ID: $purchase_order_id, PO Name: $purchase_order_name, Status: $status");

// Check DB connection
if (!isset($con)) {
    die("Database connection not established.");
}

if ($status) {
    $responseArray = [
        'status' => $status,
        'transaction_id' => $transaction_id,
        'amount' => $amount,
        'purchase_order_name' => $purchase_order_name,
    ];

    switch ($responseArray['status']) {
        case 'Completed':
            // Insert the transaction
            $user_id = $_SESSION['bpmsuid']; // Get user ID from session

            $stmt = $con->prepare("INSERT INTO transactions (transaction_id, amount, purchase_order_name, status, user_id) VALUES (?, ?, ?, ?, ?)");

            if ($stmt === false) {
                error_log("Prepare failed: " . htmlspecialchars($con->error));
                die("Database prepare failed.");
            }
            $amount=$amount/100;
            $stmt->bind_param("sdssi", $transaction_id, $amount, $purchase_order_name, $responseArray['status'], $user_id);

            if ($stmt->execute()) {
                $_SESSION['transaction_msg'] = 'Payment Successful!';
                error_log("Updating purchase_count for product: $purchase_order_name");

                // ✅ Correct: updating `purchase_count` using `name` field
                $updateStmt = $con->prepare("UPDATE tblproduct SET purchase_count = purchase_count + 1 WHERE name = ?");

                if ($updateStmt === false) {
                    error_log("Prepare failed for update: " . htmlspecialchars($con->error));
                } else {
                    $updateStmt->bind_param("s", $purchase_order_name);

                    if (!$updateStmt->execute()) {
                        error_log("Failed to update purchase count: " . htmlspecialchars($updateStmt->error));
                    } else {
                        error_log("Successfully updated purchase count for product: $purchase_order_name");
                    }

                    $updateStmt->close();
                }
            } else {
                error_log("Execute failed: " . htmlspecialchars($stmt->error));
                $_SESSION['transaction_msg'] = 'Database insertion failed.';
            }

            $stmt->close();
            break;

        case 'Expired':
        case 'User canceled':
        default:
            $_SESSION['transaction_msg'] = 'Transaction failed.';
            break;
    }
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowItUp | Payment Response</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <script>
        <?php if (isset($_SESSION['transaction_msg'])): ?>
            const message = '<?php echo addslashes($_SESSION['transaction_msg']); ?>';
            const icon = message.includes('failed') ? 'error' : 'success';

            Swal.fire({
                icon: icon,
                title: message,
                showConfirmButton: true,
                timer: 5000,
                timerProgressBar: true,
            }).then((result) => {
                window.location.href = "product.php";
            });

            <?php unset($_SESSION['transaction_msg']); ?>
        <?php endif; ?>
    </script>
</body>

</html>