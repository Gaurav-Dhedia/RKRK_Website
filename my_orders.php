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

/* ================= FETCH ORDERS ================= */
$sql = "
SELECT *
FROM orders
WHERE user_id = ?
ORDER BY id DESC
";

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
    <title>My Orders</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_header.css">
    <link rel="stylesheet" href="css/style_footer.css">
    <link rel="stylesheet" href="css/style_my_orders.css">
</head>

<body>

    <?php include("includes/header.inc.php"); ?>

    <div class="orders-container">

        <div class="orders-header">
            <h1>My Orders 📦</h1>
            <p>Your recently placed orders</p>
        </div>

        <?php if ($result->num_rows > 0) { ?>

            <div class="orders-grid">

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <div class="order-card">

                        <div class="order-top">

                            <div>
                                <h3>Order #<?php echo $row['id']; ?></h3>

                                <p class="date">
                                    <?php echo date("d M Y", strtotime($row['created_at'])); ?>
                                </p>
                            </div>

                            <div class="status">
                                Placed
                            </div>

                        </div>

                        <div class="order-details">

                            <p>
                                <strong>Name:</strong>
                                <?php echo $row['full_name']; ?>
                            </p>

                            <p>
                                <strong>Email:</strong>
                                <?php echo $row['email']; ?>
                            </p>

                            <p>
                                <strong>Phone:</strong>
                                <?php echo $row['phone']; ?>
                            </p>

                            <p>
                                <strong>Address:</strong>
                                <?php echo $row['address']; ?>,
                                <?php echo $row['city']; ?>,
                                <?php echo $row['state']; ?> -
                                <?php echo $row['pincode']; ?>
                            </p>

                        </div>

                        <div class="order-bottom">

                            <h2>
                                ₹<?php echo $row['total_amount']; ?>
                            </h2>

                        </div>

                    </div>

                <?php } ?>

            </div>

        <?php } else { ?>

            <div class="empty-orders">
                <h2>No Orders Yet 😢</h2>

                <a href="shop.php" class="shop-btn">
                    Continue Shopping
                </a>
            </div>

        <?php } ?>

    </div>

    <?php include("includes/footer.inc.php"); ?>

    <script src="js/script.js"></script>

</body>

</html>