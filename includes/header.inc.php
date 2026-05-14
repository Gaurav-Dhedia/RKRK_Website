<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<head>
    <meta charset="UTF-8">
    <title>Your Website</title>

    <!-- CSS -->
    <link rel="stylesheet" href="style_header.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<div class="header-bar">
    <img src="/RKRK_WEBSITE/images/logo.jpg" class="logo">

    <div class="header-text">
        <h1>Rajkumar Rakesh Kumar</h1>
        <p>Wholesale Fabric Prints for Ladies' Items</p>
    </div>
</div>

<nav id="navbar">

    <div class="nav-top">
        <!-- MOBILE RIGHT MENU -->
        <div class="mobile-right-menu">

            <?php if (isset($_SESSION['user_id'])) { ?>

                <a href="cart.php">
                    <i class="fa-solid fa-cart-shopping"></i> Cart
                </a>

                <a href="wishlist.php">
                    <i class="fa-solid fa-heart"></i> Wishlist
                </a>

                <a href="my_orders.php">
                    <i class="fa-solid fa-box"></i> My Orders
                </a>

                <a href="user_profile.php">
                    <i class="fa-solid fa-user"></i> Profile
                </a>

                <a href="logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>

            <?php } else { ?>

                <a href="register.php?form=login">
                    Login
                </a>

                <a href="register.php?form=register">
                    Register
                </a>

            <?php } ?>

        </div>

        <!-- LEFT -->
        <div class="nav-left">
            <a href="home.php">Home</a>
            <a href="shop.php">Products</a>
            <a href="offers.php">Offers</a>
            <a href="about_us.php">About Us</a>
            <a href="contact_us.php">Contact Us</a>
        </div>

        <!-- RIGHT -->
        <div class="nav-right">

            <?php if (isset($_SESSION['user_id'])) { ?>

                <a href="cart.php" class="nav-icon" data-label="Cart">
                    <i class="fa-solid fa-cart-shopping"></i>
                </a>

                <a href="wishlist.php" class="nav-icon" data-label="Wishlist">
                    <i class="fa-solid fa-heart"></i>
                </a>

                <a href="my_orders.php" class="nav-icon" data-label="My Orders">
                    <i class="fa-solid fa-box"></i>
                </a>

                <a href="user_profile.php" class="nav-icon" data-label="Profile">
                    <i class="fa-solid fa-user"></i>
                </a>

                <!-- ✅ LOGOUT (TEXT BUTTON) -->
                <a href="logout.php" class="logout-btn">Logout</a>

            <?php } else { ?>

                <div class="button">
                    <button type="button" id="headerLoginBtn">Login</button>
                    <button type="button" id="headerRegisterBtn">Register</button>
                </div>

            <?php } ?>

            <!-- LEFT MENU ICON -->
            <div class="menu-toggle left-toggle" onclick="toggleLeftMenu()">
                <i class="fa-solid fa-bars"></i>
            </div>

            <!-- RIGHT MENU ICON -->
            <div class="menu-toggle right-toggle" onclick="toggleRightMenu()">
                <i class="fa-solid fa-user"></i>
            </div>
        </div>

    </div>

    <!-- SEARCH -->
    <div class="nav-bottom">
        <form action="search.php" method="GET" class="search-bar">
            <input type="text" name="query" placeholder="Search products...">
        </form>
    </div>

</nav>