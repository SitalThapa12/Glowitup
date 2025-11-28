<div class="sidebar" role="navigation">
    <div class="navbar-collapse">
        <nav class="cbp-spmenu cbp-spmenu-vertical cbp-spmenu-left" id="cbp-spmenu-s1">
            <ul class="nav" id="side-menu">
                <li>
                    <a href="dashboard.php"><i class="fa fa-home nav_icon"></i>Dashboard</a>
                </li>

                <!-- Grouping Products and Manage Products to appear side by side -->
                <li class="side-by-side">
                    <a href="adminproduct.php"><i class="fa fa-cogs nav_icon"></i>Products</a>
                    <a href="manage-products.php"><i class="fa fa-cogs nav_icon"></i>Manage Products</a>
                </li>
                
                <!-- Grouping Services and Manage Services to appear side by side -->
                <li class="side-by-side">
                    <a href="add-services.php"><i class="fa fa-cogs nav_icon"></i>Services</a>
                    <a href="manage-services.php"><i class="fa fa-cogs nav_icon"></i>Manage Services</a>
                </li>
                
                <!-- Grouping Pages and Contact Us to appear side by side -->
                <li class="side-by-side">
                    <a href="about-us.php"><i class="fa fa-book nav_icon"></i>Pages</a>
                    <a href="contact-us.php"><i class="fa fa-book nav_icon"></i>Contact Us</a>
                </li>

                <!-- customerlist -->
                <li class="side-by-side">
                    <a href="add-customer.php" class="chart-nav"><i class="fa fa-user nav_icon"></i>Add Customer</a>
                    <a href="customer-list.php" class="chart-nav"><i class="fa fa-users nav_icon"></i>Customer List</a>
                </li>

                <!-- order management -->
                 <li class="side-by-side">
                    <a href="manageorder.php"><i class="fa fa-cogs nav_icon"></i> Manage orders</a>
                    
                </li>
                <li>
                    <a href="invoices.php" class="chart-nav"><i class="fa fa-file-text-o nav_icon"></i>Invoices</a>
                </li>
                
            </ul>
            <div class="clearfix"></div>
        </nav>
    </div>
</div>

<style>
    /* Sidebar and basic styling */
    .sidebar {
        width: 220px; /* Slightly narrower for better screen fit */
        background-color: #f4f4f4;
        position: fixed;
        height: 100%;
        padding: 10px 15px; /* Reduced padding for better fitting */
        box-sizing: border-box;
    }

    #side-menu {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    /* Apply flexbox to the container that holds the items you want side by side */
    #side-menu .side-by-side {
        display: flex;
        flex-wrap: wrap; /* Allow items to wrap on smaller screens */
        justify-content: space-between; /* Space the items out evenly */
        gap: 10px; /* Space between items */
    }

    /* Styling for individual menu links */
    #side-menu a {
        text-decoration: none;
        color: #f4f4f4;
        padding: 8px 12px; /* Reduced padding to make items fit better */
        display: block;
        font-size: 13px; /* Slightly smaller font size for better fit */
        white-space: nowrap; /* Prevent text overflow */
    }

    #side-menu a:hover {
        background-color: #ddd;
        color: #571938;
    }

    /* Ensure the links are well-spaced */
    #side-menu .side-by-side a {
        margin-right: 10px; /* Less margin to prevent overflow */
        max-width: 100%; /* Allow links to take up available space */
    }

    /* Optional: Stack items vertically on smaller screens */
    @media (max-width: 768px) {
        #side-menu .side-by-side {
            flex-direction: column; /* Stack the items vertically */
            margin-bottom: 15px;
        }
        
        #side-menu .side-by-side a {
            max-width: 100%; /* Ensure each link takes the full width */
            margin-right: 0; /* Remove horizontal margin */
        }
    }
</style>
