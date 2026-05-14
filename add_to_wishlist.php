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

// Check product id
if (!isset($_GET['id'])) {
    header("Location: shop.php");
    exit();
}

$product_id = intval($_GET['id']);

// CHECK DUPLICATE
$check = $conn->prepare("SELECT id FROM wishlist WHERE user_id=? AND product_id=?");
$check->bind_param("ii", $user_id, $product_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows == 0) {

    // INSERT
    $stmt = $conn->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
}

// REDIRECT BACK
if (isset($_GET['redirect']) && $_GET['redirect'] == "shop") {
    header("Location: shop.php");
} else {
    header("Location: wishlist.php");
}
exit();
?>