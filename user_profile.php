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

// Fetch user data
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("User not found");
}

$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_header.css">
    <link rel="stylesheet" href="css/style_footer.css">
    <link rel="stylesheet" href="css/style_user_profile.css">
</head>

<body>

    <?php include("includes/header.inc.php"); ?>

    <div class="profile-container">

        <h1>My Profile</h1>

        <div class="profile-card">

            <div class="profile-left">
                <img src="images/default-user.png" alt="User">
            </div>

            <div class="profile-right">

                <p><strong>Name:</strong> <?php echo $user['user_name']; ?></p>
                <p><strong>Email:</strong> <?php echo $user['email']; ?></p>

                <p><strong>Joined:</strong>
                    <?php echo date("d M Y", strtotime($user['created_at'])); ?>
                </p>

                <div class="profile-actions">
                    <a href="edit_profile.php" class="btn">Edit Profile</a>
                    <!-- <a href="orders.php" class="btn secondary">My Orders</a> -->
                </div>

            </div>

        </div>

    </div>

    <?php include("includes/footer.inc.php"); ?>

    <script src="js/script.js"></script>

</body>

</html>