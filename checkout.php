<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khalti Payment Integration</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #e9ecef; 
        }

        .container {
            max-width: 800px; 
            background-color: #ffffff; 
            border-radius: 10px;
            padding: 40px; 
            border: 2px solid #5a6268; 
        }

        h1 {
            color: #007bff; 
        }

        .form-label {
            font-weight: bold; 
        }

        .btn-primary {
            background-color: #007bff; 
            border-color: #007bff; 
        }

        .btn-primary:hover {
            background-color: #0056b3; 
            border-color: #0056b3; 
        }

        footer {
            text-align: center; 
            margin-top: 20px; 
            color: #6c757d;
        }
        .section-title {
            margin-top: 20px; 
            color: #6c757d;
            font-weight: bold; 
        }

        input[readonly] {
            background-color: #f1f1f1; 
        }
    </style>
</head>

<body class="m-4">
    <?php
    session_start();


    if (!isset($_SESSION['bpmsuid'])) {
        echo "<script>alert('Please log in to proceed to checkout.');window.location.href='login.php';</script>";
        exit();
    }

    $cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
    if (empty($cart_items)) {
        echo "<script>alert('Your cart is empty. Please add items to your cart before proceeding.');window.location.href='cart.php';</script>";
        exit();
    }

    $total_price = 0;
    $order_name = '';
    $order_id = uniqid('order_'); 

    foreach ($cart_items as $item) {
        $total_price += $item['price'] * $item['quantity'];
        $order_name .= $item['name'] . ', ';
    }


    $order_name = rtrim($order_name, ', ');

    include('includes/dbconnection.php');


    $userid = $_SESSION['bpmsuid'];

    
    $query = mysqli_query($con, "SELECT FirstName, Email, MobileNumber, address FROM tbluser WHERE ID='$userid'");

   
    if (!$query) {
        
        die("Query failed: " . mysqli_error($con));
    }

    $user_data = mysqli_fetch_assoc($query);


    if (!$user_data) {
        echo "<script>alert('Error fetching user details.');</script>";
        exit();
    }

    unset($_SESSION['cart']); 
    ?>

    <div class="container mt-4">
        <h1 class="text-center">Khalti Payment Integration</h1>
        <form class="row g-3" action="payment-request.php" method="POST">
            <label class="section-title">Product Details:</label>
            <div class="col-md-6">
                <label for="inputAmount4" class="form-label">Amount</label>
                <input type="hidden" id="inputAmount4" name="inputAmount4" value="<?php echo $total_price; ?>"> <!-- Raw value -->
                <input type="text" class="form-control" value="RS. <?php echo number_format($total_price, 2); ?>" readonly> <!-- Formatted display -->
            </div>

            <div class="col-md-6">
                <label for="inputPurchasedOrderId4" class="form-label">Purchased Order ID</label>
                <input type="text" class="form-control" id="inputPurchasedOrderId4" name="inputPurchasedOrderId4" value="<?php echo $order_id; ?>" readonly>
            </div>
            <div class="col-12">
                <label for="inputPurchasedOrderName" class="form-label">Purchased Order Name</label>
                <input type="text" class="form-control" id="inputPurchasedOrderName" name="inputPurchasedOrderName" value="<?php echo $order_name; ?>" readonly>
            </div>
            <label class="section-title">Customer Details:</label>

            <div class="col-12">
                <label for="inputName" class="form-label">Name</label>
                <input type="text" class="form-control" id="inputName" name="inputName" value="<?php echo isset($user_data['FirstName']) ? $user_data['FirstName'] : ''; ?>" readonly>
            </div>
            <div class="col-md-6">
                <label for="inputEmail" class="form-label">Email</label>
                <input type="email" class="form-control" id="inputEmail" name="inputEmail" value="<?php echo isset($user_data['Email']) ? $user_data['Email'] : ''; ?>" readonly>
            </div>
            <div class="col-md-6">
                <label for="inputPhone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="inputPhone" name="inputPhone" value="<?php echo isset($user_data['MobileNumber']) ? $user_data['MobileNumber'] : ''; ?>" readonly>
            </div>
            <div class="col-md-6">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control" id="address" name="address" value="<?php echo isset($user_data['address']) ? $user_data['address'] : ''; ?>" readonly>
            </div>

            <div class="col-12">
                <button type="submit" name="submit" class="btn btn-primary w-100">Pay with Khalti</button>
            </div>
        </form>
    </div>

    <footer>
        <p>© 2025 GlowItUP. All rights reserved.</p>
    </footer>

</body>

</html>
