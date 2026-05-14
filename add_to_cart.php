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

/* ================= PRODUCT ID CHECK ================= */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Product ID");
}

$user_id = $_SESSION['user_id'];
$product_id = (int) $_GET['id'];

/* ================= CHECK PRODUCT EXISTS ================= */
$check = $conn->prepare("
    SELECT id 
    FROM products 
    WHERE id = ?
");

$check->bind_param("i", $product_id);
$check->execute();

$product_result = $check->get_result();

if ($product_result->num_rows == 0) {
    die("Product not found");
}

/* ================= CHECK IF ALREADY IN CART ================= */
$cart_check = $conn->prepare("
    SELECT id, quantity
    FROM cart
    WHERE user_id = ? AND product_id = ?
");

$cart_check->bind_param("ii", $user_id, $product_id);
$cart_check->execute();

$cart_result = $cart_check->get_result();

/* ================= UPDATE OR INSERT ================= */
if ($cart_result->num_rows > 0) {

    // Product already exists → increase quantity
    $update = $conn->prepare("
        UPDATE cart
        SET quantity = quantity + 1
        WHERE user_id = ? AND product_id = ?
    ");

    $update->bind_param("ii", $user_id, $product_id);
    $update->execute();

} else {

    // New product → insert
    $insert = $conn->prepare("
        INSERT INTO cart (user_id, product_id, quantity)
        VALUES (?, ?, 1)
    ");

    $insert->bind_param("ii", $user_id, $product_id);
    $insert->execute();
}

/* ================= REDIRECT BACK ================= */

if (isset($_SERVER['HTTP_REFERER'])) {

    header("Location: " . $_SERVER['HTTP_REFERER']);

} else {

    header("Location: shop.php");

}

exit();
?>