<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

// Initialize error variables
$errors = [];

if (isset($_POST['submit'])) {
    $fname = trim($_POST['firstname']);
    $lname = trim($_POST['lastname']);
    $contno = trim($_POST['mobilenumber']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $repeatpassword = $_POST['repeatpassword'];
    $address = trim($_POST['address']);

    // Server-side validation
    $nameRegex = '/^[A-Za-z\s]+$/';
    $mobileRegex = '/^\d{10}$/';
    $emailRegex = '/^[a-zA-Z0-9._%+-]+@gmail\.com$/';
    $passwordRegex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/';

    if (empty($fname) || !preg_match($nameRegex, $fname)) {
        $errors['firstname'] = "First Name should contain only letters.";
    }
    if (empty($lname) || !preg_match($nameRegex, $lname)) {
        $errors['lastname'] = "Last Name should contain only letters.";
    }
    if (empty($contno) || !preg_match($mobileRegex, $contno)) {
        $errors['mobilenumber'] = "Please enter a valid 10-digit mobile number.";
    }
    if (empty($email) || !preg_match($emailRegex, $email)) {
        $errors['email'] = "Email must be a valid Gmail address.";
    }
    if (empty($password) || !preg_match($passwordRegex, $password)) {
        $errors['password'] = "Password must be at least 8 characters long and contain uppercase, lowercase letters, and a number.";
    }
    if ($password !== $repeatpassword) {
        $errors['repeatpassword'] = "Passwords do not match.";
    }
    if (empty($address)) {
        $errors['address'] = "Address cannot be empty.";
    }

    // Check for duplicate email or contact number
    $ret = mysqli_query($con, "SELECT Email FROM tbluser WHERE Email='$email' OR MobileNumber='$contno'");
    $result = mysqli_fetch_array($ret);
    if ($result) {
        $errors['email'] = "This email or contact number is already associated with another account.";
    }

    if (empty($errors)) {
        $password = md5($password);
        $query = mysqli_query($con, "INSERT INTO tbluser(FirstName, LastName, MobileNumber, Email, Password, Address) 
        VALUES ('$fname', '$lname', '$contno', '$email', '$password', '$address')");
        if ($query) {
            echo "<script>alert('You have successfully registered.');</script>";
        } else {
            echo "<script>alert('Something went wrong. Please try again.');</script>";
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>GlowItUP</title>
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link href="https://fonts.googleapis.com/css?family=Josefin+Slab:400,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">
</head>
<body id="home">
<?php include_once('includes/header.php');?>

<section class="w3l-inner-banner-main">
    <div class="about-inner contact">
        <div class="container">   
            <div class="main-titles-head text-center">
                <h3 class="header-name">Signup</h3>
            </div>
        </div>
    </div>
    <div class="breadcrumbs-sub">
        <div class="container">   
            <ul class="breadcrumbs-custom-path">
                <li><a href="index.php">Home <span class="fa fa-angle-right" aria-hidden="true"></span></a></li>
                <li class="active">Signup</li>
            </ul>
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
                        <div class="cont-left text-center"><span class="fa fa-phone text-primary"></span></div>
                        <div class="cont-right">
                            <h6>Call Us</h6>
                            <p><a href="tel:+<?php echo $row['MobileNumber']; ?>">+<?php echo $row['MobileNumber']; ?></a></p>
                        </div>
                    </div>
                    <div class="cont-top margin-up">
                        <div class="cont-left text-center"><span class="fa fa-envelope-o text-primary"></span></div>
                        <div class="cont-right">
                            <h6>Email Us</h6>
                            <p><a href="mailto:<?php echo $row['Email']; ?>"><?php echo $row['Email']; ?></a></p>
                        </div>
                    </div>
                    <div class="cont-top margin-up">
                        <div class="cont-left text-center"><span class="fa fa-map-marker text-primary"></span></div>
                        <div class="cont-right">
                            <h6>Address</h6>
                            <p><?php echo $row['PageDescription']; ?></p>
                        </div>
                    </div>
                    <div class="cont-top margin-up">
                        <div class="cont-left text-center"><span class="fa fa-map-marker text-primary"></span></div>
                        <div class="cont-right">
                            <h6>Time</h6>
                            <p><?php echo $row['Timing']; ?></p>
                        </div>
                    </div>
                    <?php } ?>
                </div>

                <div class="map-content-9 mt-lg-0 mt-4">
                    <h3>Register with us!!</h3>
                    <form method="post" name="signup" onsubmit="return checkForm();">
                        <div style="padding-top: 30px;">
                            <label>First Name</label>
                            <input type="text" class="form-control" name="firstname" id="firstname" placeholder="First Name"
                                   oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" value="<?php echo htmlspecialchars($_POST['firstname'] ?? ''); ?>">
                            <span class="error" style="color: red; font-size: 12px;"><?php echo $errors['firstname'] ?? ''; ?></span>
                        </div>
                        <div style="padding-top: 30px;">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="lastname" id="lastname" placeholder="Last Name"
                                   oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" value="<?php echo htmlspecialchars($_POST['lastname'] ?? ''); ?>">
                            <span class="error" style="color: red; font-size: 12px;"><?php echo $errors['lastname'] ?? ''; ?></span>
                        </div>
                        <div style="padding-top: 30px;">
                            <label>Mobile Number</label>
                            <input type="text" class="form-control" name="mobilenumber" placeholder="Mobile Number" 
                                   pattern="^[0-9]{10}$" maxlength="10" value="<?php echo htmlspecialchars($_POST['mobilenumber'] ?? ''); ?>">
                            <span class="error" style="color: red; font-size: 12px;"><?php echo $errors['mobilenumber'] ?? ''; ?></span>
                        </div>
                        <div style="padding-top: 30px;">
                            <label>Email Address</label>
                            <input type="email" class="form-control" name="email" placeholder="Email address" 
                                   pattern="^[a-zA-Z0-9._%+-]+@gmail\.com$" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            <span class="error" style="color: red; font-size: 12px;"><?php echo $errors['email'] ?? ''; ?></span>
                        </div>
                        <div style="padding-top: 30px;">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password" id="password" placeholder="Password">
                            <span class="error" style="color: red; font-size: 12px;"><?php echo $errors['password'] ?? ''; ?></span>
                        </div>
                        <div style="padding-top: 30px;">
                            <label>Repeat Password</label>
                            <input type="password" class="form-control" name="repeatpassword" id="repeatpassword" placeholder="Repeat password">
                            <span class="error" style="color: red; font-size: 12px;"><?php echo $errors['repeatpassword'] ?? ''; ?></span>
                        </div>
                        <div style="padding-top: 30px;">
                            <label>Address</label>
                            <input type="text" class="form-control" name="address" id="address" placeholder="Address" value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                            <span class="error" style="color: red; font-size: 12px;"><?php echo $errors['address'] ?? ''; ?></span>
                        </div>
                        <button type="submit" class="btn btn-contact" name="submit">Signup</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include_once('includes/footer.php');?>

<button onclick="topFunction()" id="movetop" title="Go to top">
    <span class="fa fa-long-arrow-up"></span>
</button>

<script>
function checkForm() {
    // Clear previous error messages
    document.querySelectorAll('.error').forEach(span => span.textContent = '');

    let firstName = document.getElementById("firstname").value.trim();
    let lastName = document.getElementById("lastname").value.trim();
    let mobile = document.querySelector("input[name='mobilenumber']").value.trim();
    let email = document.querySelector("input[name='email']").value.trim();
    let password = document.querySelector("input[name='password']").value;
    let repeatPassword = document.querySelector("input[name='repeatpassword']").value;
    let address = document.querySelector("input[name='address']").value.trim();

    const nameRegex = /^[A-Za-z\s]+$/;
    const mobileRegex = /^\d{10}$/;
    const emailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
    const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;

    let isValid = true;

    if (!nameRegex.test(firstName)) {
        document.querySelector("input[name='firstname'] + .error").textContent = "First Name should contain only letters.";
        isValid = false;
    }
    if (!nameRegex.test(lastName)) {
        document.querySelector("input[name='lastname'] + .error").textContent = "Last Name should contain only letters.";
        isValid = false;
    }
    if (!mobileRegex.test(mobile)) {
        document.querySelector("input[name='mobilenumber'] + .error").textContent = "Please enter a valid 10-digit mobile number.";
        isValid = false;
    }
    if (!emailRegex.test(email)) {
        document.querySelector("input[name='email'] + .error").textContent = "Email must be a valid Gmail address.";
        isValid = false;
    }
    if (!passwordRegex.test(password)) {
        document.querySelector("input[name='password'] + .error").textContent = "Password must be at least 8 characters long and contain uppercase, lowercase letters, and a number.";
        isValid = false;
    }
    if (password !== repeatPassword) {
        document.querySelector("input[name='repeatpassword'] + .error").textContent = "Passwords do not match.";
        isValid = false;
    }
    if (address.length === 0) {
        document.querySelector("input[name='address'] + .error").textContent = "Address cannot be empty.";
        isValid = false;
    }

    return isValid;
}
</script>

<script src="assets/js/jquery-3.3.1.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script>
$(function () {
    $('.navbar-toggler').click(function () {
        $('body').toggleClass('noscroll');
    });
});

window.onscroll = function () {
    scrollFunction();
};

function scrollFunction() {
    document.getElementById("movetop").style.display =
        (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) ? "block" : "none";
}

function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}
</script>

</body>
</html>