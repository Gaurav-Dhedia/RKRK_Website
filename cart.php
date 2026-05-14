<?php
require_once("includes/config.inc.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: register.php?form=login");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ================= REMOVE ITEM ================= */
if (isset($_GET['remove'])) {

    $product_id = intval($_GET['remove']);

    $delete = $conn->prepare("
        DELETE FROM cart
        WHERE user_id = ? AND product_id = ?
    ");

    $delete->bind_param("ii", $user_id, $product_id);
    $delete->execute();

    header("Location: cart.php");
    exit();
}


/* ================= INCREASE QUANTITY ================= */
if (isset($_GET['increase'])) {

    $product_id = intval($_GET['increase']);

    $update = $conn->prepare("
        UPDATE cart
        SET quantity = quantity + 1
        WHERE user_id = ? AND product_id = ?
    ");

    $update->bind_param("ii", $user_id, $product_id);
    $update->execute();

    header("Location: cart.php");
    exit();
}


/* ================= DECREASE QUANTITY ================= */
if (isset($_GET['decrease'])) {

    $product_id = intval($_GET['decrease']);

    $check = $conn->prepare("
        SELECT quantity
        FROM cart
        WHERE user_id = ? AND product_id = ?
    ");

    $check->bind_param("ii", $user_id, $product_id);
    $check->execute();

    $result_check = $check->get_result();
    $row_check = $result_check->fetch_assoc();

    if ($row_check['quantity'] > 1) {

        $update = $conn->prepare("
            UPDATE cart
            SET quantity = quantity - 1
            WHERE user_id = ? AND product_id = ?
        ");

        $update->bind_param("ii", $user_id, $product_id);
        $update->execute();

    } else {

        $delete = $conn->prepare("
            DELETE FROM cart
            WHERE user_id = ? AND product_id = ?
        ");

        $delete->bind_param("ii", $user_id, $product_id);
        $delete->execute();
    }

    header("Location: cart.php");
    exit();
}


/* ================= FETCH CART ================= */
$sql = "
SELECT products.*, cart.quantity
FROM cart
JOIN products ON cart.product_id = products.id
WHERE cart.user_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_header.css">
    <link rel="stylesheet" href="css/style_footer.css">
    <link rel="stylesheet" href="css/style_cart.css">
</head>

<body>

    <?php include("includes/header.inc.php"); ?>

    <div class="cart-container">

        <div class="cart-header">
            <h1>My Cart 🛒</h1>
            <p>Your selected premium fabric collection</p>
        </div>

        <?php if ($result->num_rows > 0) { ?>

            <div class="cart-items">

                <?php while ($row = $result->fetch_assoc()) {

                    $subtotal = $row['price'] * $row['quantity'];
                    $total += $subtotal;
                    ?>

                    <div class="cart-card">

                        <div class="cart-image">
                            <img src="images/<?php echo $row['image']; ?>" alt="">
                        </div>

                        <div class="cart-details">

                            <h3><?php echo $row['title']; ?></h3>

                            <p class="price">
                                ₹<?php echo $row['price']; ?>
                            </p>

                            <div class="quantity-box">

                                <a href="cart.php?decrease=<?php echo $row['id']; ?>" class="qty-btn">
                                    -
                                </a>

                                <span class="quantity">
                                    <?php echo $row['quantity']; ?>
                                </span>

                                <a href="cart.php?increase=<?php echo $row['id']; ?>" class="qty-btn">
                                    +
                                </a>

                            </div>

                            <p class="subtotal">
                                Subtotal: ₹<?php echo $subtotal; ?>
                            </p>

                            <div class="cart-actions">

                                <a href="cart.php?remove=<?php echo $row['id']; ?>" class="remove-btn">
                                    Remove
                                </a>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            </div>

            <div class="cart-total">
                <h2>Total: ₹<?php echo $total; ?></h2>

                <a href="checkout.php" class="checkout-btn">
                    Proceed to Checkout
                </a>
            </div>

        <?php } else { ?>

            <p class="empty-cart">
                Your cart is empty 😢
            </p>

        <?php } ?>

    </div>

    <?php include("includes/footer.inc.php"); ?>

    <script src="js/script.js"></script>

</body>

</html>