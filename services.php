<!doctype html>
<html lang="en">
<head>
    <title>GlowitUp | Service Page</title>
    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/style-starter.css">
    <link href="https://fonts.googleapis.com/css?family=Josefin+Slab:400,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f9f9f9;
            font-family: 'Poppins', sans-serif;
        }

        .header-name {
            font-size: 2.5rem;
            color: #d5006d;
            margin-bottom: 20px;
        }

        .service-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin: 15px;
            transition: transform 0.2s;
        }

        .service-card:hover {
            transform: scale(1.05);
        }

        .service-card img {
            border-radius: 8px 8px 0 0;
            max-height: 200px;
            object-fit: cover;
        }

        .service-info {
            padding: 15px;
            text-align: center;
        }

        .price {
            font-size: 1.25rem;
            color: #ff4081;
            margin-top: 10px;
        }

        .btn-primary {
            background-color: #d5006d;
            border: none;
            border-radius: 20px;
            padding: 10px 20px;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #c51162;
        }

        .book-now-section {
            text-align: center;
            margin-top: 30px;
        }

        .book-now-btn {
            background-color: #d5006d;
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            transition: background-color 0.3s;
        }

        .book-now-btn:hover {
            background-color: #c51162; 
        }

        @media (max-width: 768px) {
            .service-card {
                margin: 10px 0;
            }
        }
    </style>
</head>
<body id="home">
    <?php include_once('includes/header.php'); ?> 

    <script src="assets/js/jquery-3.3.1.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script>
    $(function () {
        $('.navbar-toggler').click(function () {
            $('body').toggleClass('noscroll');
        });
    });
    </script>

    <!-- breadcrumbs -->
    <section class="w3l-inner-banner-main">
        <div class="about-inner services">
            <div class="container">
                <section class="search-section">
                    <div class="container">
                        <div class="main-titles-head text-center">
                            <h3 class="header-name">Our Services</h3>
                        </div>
                        <form method="GET" action="" class="form-inline justify-content-center">
                            <input type="text" name="search" class="form-control mr-2" placeholder="Search for services..." value="<?php echo htmlspecialchars(isset($_GET['search']) ? $_GET['search'] : ''); ?>">

                            <!-- Dynamically Fetch Categories from tblservices -->
                            <select name="category" class="form-control mr-2">
                                <option value="">All Categories</option>
                                <?php
                                $catQuery = "SELECT DISTINCT category FROM tblservices WHERE category IS NOT NULL";
                                $catResult = mysqli_query($con, $catQuery);
                                while ($catRow = mysqli_fetch_array($catResult)) {
                                    $selected = (isset($_GET['category']) && $_GET['category'] == $catRow['category']) ? 'selected' : '';
                                    echo "<option value='{$catRow['category']}' $selected>{$catRow['category']}</option>";
                                }
                                ?>
                            </select>
                            <button type="submit" class="btn btn-primary">Search</button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
        <div class="breadcrumbs-sub">
            <div class="container">   
                <ul class="breadcrumbs-custom-path">
                    <li class="right-side propClone">
                        <a href="index.php" class="">Home <span class="fa fa-angle-right" aria-hidden="true"></span></a>
                    </li>
                    <li class="active">Services</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="w3l-recent-work-hobbies"> 
        <div class="recent-work">
            <div class="container">
                <div class="row">
                    <?php
                    $search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';
                    $category = isset($_GET['category']) ? mysqli_real_escape_string($con, $_GET['category']) : '';

                    // Base query
                    $query = "SELECT * FROM tblservices WHERE Cost >= 5 AND Cost <= 1000";
                    
                    // Search condition
                    if (!empty($search)) {
                        $query .= " AND (ServiceName LIKE ? OR ServiceDescription LIKE ?)";
                    }

                    // Category condition
                    if (!empty($category)) {
                        $query .= " AND category = ?";
                    }

                    // Prepare and bind parameters
                    $stmt = $con->prepare($query);
                    if (!empty($search) && !empty($category)) {
                        $searchTerm = "%$search%";
                        $stmt->bind_param('sss', $searchTerm, $searchTerm, $category);
                    } elseif (!empty($search)) {
                        $searchTerm = "%$search%";
                        $stmt->bind_param('ss', $searchTerm, $searchTerm);
                    } elseif (!empty($category)) {
                        $stmt->bind_param('s', $category);
                    }

                    // Execute the query
                    $stmt->execute();
                    $ret = $stmt->get_result();

                    // Display services
                    while ($row = mysqli_fetch_array($ret)) {
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="service-card">
                            <img src="admin/images/<?php echo $row['Image']; ?>" alt="service">
                            <div class="service-info">
                                <h5><?php echo $row['ServiceName']; ?></h5>
                                <p><?php echo $row['ServiceDescription']; ?></p>
                                <div class="price">RS. <?php echo $row['Cost']; ?></div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>

                <div class="row">
                    <div class="col-12">
                        <h2 class="header-name text-center">Recommended Services</h2>
                    </div>
                    <?php
                    $recommendedQuery = "SELECT * FROM tblservices WHERE service_count > 5 ORDER BY service_count DESC LIMIT 3";
                    $recommendedRet = mysqli_query($con, $recommendedQuery);

                    while ($recommendedRow = mysqli_fetch_array($recommendedRet)) {
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="service-card">
                            <img src="admin/images/<?php echo $recommendedRow['Image']; ?>" alt="service">
                            <div class="service-info">
                                <h5><?php echo $recommendedRow['ServiceName']; ?></h5>
                                <p><?php echo $recommendedRow['ServiceDescription']; ?></p>
                                <div class="price">RS. <?php echo $recommendedRow['Cost']; ?></div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>

                <div class="book-now-section">
                    <a href="book-appointment.php" class="book-now-btn">Book Now</a>
                </div>
            </div>
        </div>
    </section>

    <?php include_once('includes/footer.php'); ?>
</body>
</html>
