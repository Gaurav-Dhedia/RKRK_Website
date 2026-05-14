<?php
require_once("includes/config.inc.php");

// ================= CHECK TYPE =================

// CASE 1: FROM OFFERS
if (isset($_GET['offer_id'])) {

    $offer_id = $_GET['offer_id'];

    $sql = "SELECT offers.*, products.id AS product_id, products.category
        FROM offers
        JOIN products ON offers.product_id = products.id
        WHERE offers.id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $offer_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        die("Offer not found");
    }

    $data = $result->fetch_assoc();
}


// CASE 2: FROM PRODUCTS (Wishlist / Shop)
elseif (isset($_GET['id'])) {

    $product_id = $_GET['id'];

    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        die("Product not found");
    }

    $data = $result->fetch_assoc();
}


// INVALID
else {
    die("Invalid Request");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $data['title']; ?></title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_header.css">
    <link rel="stylesheet" href="css/style_footer.css">
    <link rel="stylesheet" href="css/style_product_details.css">
</head>

<body>

    <?php include("includes/header.inc.php"); ?>

    <div class="product-container">

        <!-- LEFT IMAGE -->
        <div class="product-image">
            <img src="images/<?php echo $data['image']; ?>" alt="product">
        </div>

        <!-- RIGHT DETAILS -->
        <div class="product-details">

            <h1><?php echo $data['title']; ?></h1>

            <p class="category">
                Category: <?php echo $data['category']; ?>
            </p>

            <p class="description">
                <?php echo $data['description']; ?>
            </p>

            <!-- LENGTH (SAFE) -->
            <?php if (isset($data['length']) && $data['length'] > 0) { ?>
                <p class="length">
                    📏 Length: <?php echo $data['length']; ?> meters
                </p>
            <?php } else { ?>
                <p class="length">📏 Length: Not available</p>
            <?php } ?>

            <!-- PRICE -->
            <p class="price">
                ₹<?php echo $data['price']; ?>
            </p>

            <!-- PRICE PER METER (SAFE) -->
            <?php
            if (isset($data['length']) && $data['length'] > 0) {
                $per_meter = $data['price'] / $data['length'];
                ?>
                <p class="per-meter">
                    ₹<?php echo round($per_meter, 2); ?> / meter
                </p>
            <?php } ?>

            <!-- BUTTONS -->
            <div class="actions">

                <?php
                // FOR OFFERS
                if (isset($_GET['offer_id'])) {
                    $cart_id = $data['product_id'];
                }

                // FOR PRODUCTS
                else {
                    $cart_id = $data['id'];
                }
                ?>
                
                <a href="add_to_cart.php?id=<?php echo $cart_id; ?>" class="btn">
                    Add to Cart
                </a>

                <a href="shop.php" class="btn secondary">
                    Back to Products
                </a>

            </div>

        </div>
    </div>

    <?php include("includes/footer.inc.php"); ?>

    <script src="js/script.js"></script>

</body>

</html>