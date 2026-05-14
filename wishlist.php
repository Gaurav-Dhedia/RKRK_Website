<?php
require_once("includes/config.inc.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: register.php?form=login");
    exit();
}

$user_id = $_SESSION['user_id'];

// REMOVE ITEM
if (isset($_GET['remove'])) {
    $product_id = $_GET['remove'];

    $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id=? AND product_id=?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
}

// FETCH WISHLIST
$sql = "SELECT products.* FROM wishlist 
        JOIN products ON wishlist.product_id = products.id
        WHERE wishlist.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_header.css">
    <link rel="stylesheet" href="css/style_footer.css">
    <link rel="stylesheet" href="css/style_wishlist.css">
</head>

<body>

    <?php include("includes/header.inc.php"); ?>

    <div class="wishlist-container">

        <h1>My Wishlist ❤️</h1>

        <div class="wishlist-items">

            <?php if ($result->num_rows > 0) { ?>

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <div class="wishlist-card">

                        <img src="images/<?php echo $row['image']; ?>" alt="product">

                        <h3><?php echo $row['title']; ?></h3>

                        <p class="price">₹<?php echo $row['price']; ?></p>

                        <div class="actions">
                            <a href="product_details.php?id=<?php echo $row['id']; ?>" class="btn">View</a>
                            <a href="wishlist.php?remove=<?php echo $row['id']; ?>" class="btn remove">Remove</a>
                            <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="btn">
                                Add to Cart
                            </a>
                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p class="empty">Your wishlist is empty 😢</p>

            <?php } ?>

        </div>

    </div>

    <?php include("includes/footer.inc.php"); ?>

    <script src="js/script.js"></script>

</body>

</html>