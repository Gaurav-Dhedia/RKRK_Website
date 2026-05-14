<?php
require_once("includes/config.inc.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$price = isset($_GET['price']) ? trim($_GET['price']) : '';

// Base query
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
$types = "";

// Category filter
if (!empty($category)) {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

// Price filter
if ($price == "low") {
    $sql .= " AND price < ?";
    $params[] = 500;
    $types .= "i";
} elseif ($price == "mid") {
    $sql .= " AND price BETWEEN ? AND ?";
    $params[] = 500;
    $params[] = 1000;
    $types .= "ii";
} elseif ($price == "high") {
    $sql .= " AND price > ?";
    $params[] = 1000;
    $types .= "i";
}

// Prepare statement
$stmt = $conn->prepare($sql);

// Bind params
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Shop</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_header.css">
    <link rel="stylesheet" href="css/style_footer.css">
    <link rel="stylesheet" href="css/style_shop.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <?php include_once("includes/header.inc.php"); ?>

    <!-- HEADER -->
    <div class="shop-header">
        <h1>Our Products</h1>
        <p>Explore premium quality fabrics</p>
    </div>

    <div class="shop-container">

        <!-- SIDEBAR -->
        <div class="shop-sidebar">

            <h3>Categories</h3>
            <ul>

                <?php
                $categories = ['floral_cotton', 'lizzy_bizzy', 'two_tone', 'rayon', 'cambrik', 'jaam'];

                foreach ($categories as $cat) {
                    ?>
                    <li>
                        <a href="shop.php?category=<?php echo $cat; ?><?php if ($price)
                               echo '&price=' . $price; ?>" class="<?php if ($category == $cat)
                                       echo 'active'; ?>">
                            <?php echo ucwords(str_replace('_', ' ', $cat)); ?>
                        </a>
                    </li>
                <?php } ?>

            </ul>

            <h3>Price</h3>
            <ul>

                <li>
                    <a href="shop.php?price=low<?php if ($category)
                        echo '&category=' . $category; ?>" class="<?php if ($price == 'low')
                                echo 'active'; ?>">
                        Under ₹500
                    </a>
                </li>

                <li>
                    <a href="shop.php?price=mid<?php if ($category)
                        echo '&category=' . $category; ?>" class="<?php if ($price == 'mid')
                                echo 'active'; ?>">
                        ₹500 - ₹1000
                    </a>
                </li>

                <li>
                    <a href="shop.php?price=high<?php if ($category)
                        echo '&category=' . $category; ?>" class="<?php if ($price == 'high')
                                echo 'active'; ?>">
                        Above ₹1000
                    </a>
                </li>

            </ul>

        </div>

        <!-- PRODUCTS -->
        <div class="shop-products">

            <?php if ($result->num_rows > 0) { ?>

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <div class="product-card">

                        <img src="images/<?php echo $row['image']; ?>" alt="">

                        <div class="product-card-content">

                            <div class="product-info">
                                <h3><?php echo $row['title']; ?></h3>
                                <p class="price">₹<?php echo $row['price']; ?></p>
                            </div>

                            <div class="actions">

                                <!-- CART -->
                                <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="cart-btn">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                </a>

                                <!-- WISHLIST -->
                                <a href="add_to_wishlist.php?id=<?php echo $row['id']; ?>&redirect=shop" class="wishlist-btn">
                                    <i class="fa-solid fa-heart"></i>
                                </a>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>
                <p>No products found.</p>
            <?php } ?>

        </div>

    </div>

    <?php include_once("includes/footer.inc.php"); ?>

    <script src="js/script.js"></script>

</body>

</html>