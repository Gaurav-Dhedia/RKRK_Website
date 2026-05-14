<?php
require_once("includes/config.inc.php");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ================= LOGIN CHECK ================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: register.php?form=login");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ================= FETCH CART ITEMS ================= */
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

/* ================= PLACE ORDER ================= */
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];

    // Calculate total again
    $cart_sql = "
    SELECT products.price, cart.quantity
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
    ";

    $cart_stmt = $conn->prepare($cart_sql);
    $cart_stmt->bind_param("i", $user_id);
    $cart_stmt->execute();

    $cart_result = $cart_stmt->get_result();

    $grand_total = 0;

    while ($item = $cart_result->fetch_assoc()) {
        $grand_total += $item['price'] * $item['quantity'];
    }

    // Insert order
    $insert = $conn->prepare("
        INSERT INTO orders
        (user_id, full_name, email, phone, address, city, state, pincode, total_amount)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $insert->bind_param(
        "isssssssd",
        $user_id,
        $full_name,
        $email,
        $phone,
        $address,
        $city,
        $state,
        $pincode,
        $grand_total
    );

    $insert->execute();

    // Empty cart after order
    $delete_cart = $conn->prepare("
        DELETE FROM cart
        WHERE user_id = ?
    ");

    $delete_cart->bind_param("i", $user_id);
    $delete_cart->execute();

    echo "
    <script>
        alert('Order Placed Successfully!');
        window.location.href='shop.php';
    </script>
    ";

    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_header.css">
    <link rel="stylesheet" href="css/style_footer.css">
    <link rel="stylesheet" href="css/style_checkout.css">
</head>

<body>

    <?php include("includes/header.inc.php"); ?>

    <div class="checkout-container">

        <div class="checkout-header">
            <h1>Checkout 🧾</h1>
            <p>Complete your order details</p>
        </div>

        <div class="checkout-wrapper">

            <!-- LEFT SIDE -->
            <div class="billing-section">

                <h2>Billing Details</h2>

                <form method="POST" class="checkout-form">

                    <input type="text" name="full_name" placeholder="Full Name" required>

                    <input type="email" name="email" placeholder="Email Address" required>

                    <input type="text" name="phone" placeholder="Phone Number" required>

                    <textarea name="address" placeholder="Full Address" required></textarea>

                    <input type="text" name="city" placeholder="City" required>

                    <input type="text" name="state" placeholder="State" required>

                    <input type="text" name="pincode" placeholder="Pincode" required>

                    <button type="submit" class="place-order-btn">
                        Place Order
                    </button>

                </form>

            </div>

            <!-- RIGHT SIDE -->
            <div class="order-section">

                <h2>Your Order</h2>

                <?php if ($result->num_rows > 0) { ?>

                    <?php while ($row = $result->fetch_assoc()) {

                        $subtotal = $row['price'] * $row['quantity'];
                        $total += $subtotal;
                        ?>

                        <div class="order-card">

                            <img src="images/<?php echo $row['image']; ?>" alt="">

                            <div class="order-details">

                                <h3><?php echo $row['title']; ?></h3>

                                <p>
                                    ₹<?php echo $row['price']; ?>
                                    ×
                                    <?php echo $row['quantity']; ?>
                                </p>

                                <h4>
                                    ₹<?php echo $subtotal; ?>
                                </h4>

                            </div>

                        </div>

                    <?php } ?>

                    <div class="grand-total">
                        Total: ₹<?php echo $total; ?>
                    </div>

                <?php } else { ?>

                    <p class="empty-checkout">
                        Your cart is empty 😢
                    </p>

                <?php } ?>

            </div>

        </div>

    </div>

    <?php include("includes/footer.inc.php"); ?>

    <script src="js/script.js"></script>

</body>

</html>