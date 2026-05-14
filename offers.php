<?php
require_once("includes/config.inc.php");

// Fetch offers from database
$sql = "SELECT * FROM offers ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Special Offers</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_header.css">
    <link rel="stylesheet" href="css/style_footer.css">
    <link rel="stylesheet" href="css/style_offers.css">
</head>

<body>

    <?php include("includes/header.inc.php"); ?>

    <div class="offers-container">

        <div class="offers-header">
            <h1>🔥 Special Offers</h1>
            <p>Grab the best deals on our premium collections</p>
        </div>

        <div class="offers-grid">

            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>

                    <div class="offer-card">
                        <img src="images/<?php echo $row['image']; ?>" alt="offer">

                        <div class="offer-content">
                            <h3><?php echo $row['title']; ?></h3>

                            <p class="description">
                                <?php echo $row['description']; ?>
                            </p>

                            <p class="price">
                                ₹<?php echo $row['price']; ?>
                                <span>₹<?php echo $row['original_price']; ?></span>
                            </p>

                            <a href="product_details.php?offer_id=<?php echo $row['id']; ?>" class="btn">
                                View Product
                            </a>
                        </div>
                    </div>

                    <?php
                }
            } else {
                echo "<p>No offers available right now.</p>";
            }
            ?>

        </div>
    </div>

    <?php include("includes/footer.inc.php"); ?>

    <script src="js/script.js"></script>

</body>

</html>