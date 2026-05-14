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

$user_name = $email = "";
$new_password = "";

$user_name_err = $email_err = $password_err = "";
$success_msg = "";

// FETCH CURRENT DATA
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$user_name = $user['user_name'];
$email = $user['email'];

// UPDATE PROFILE
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $isValid = true;

    $user_name = trim($_POST['user_name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $new_password = trim($_POST['password'] ?? "");

    // VALIDATION
    if ($user_name == "") {
        $user_name_err = "Enter Name";
        $isValid = false;
    }

    if ($email == "") {
        $email_err = "Enter Email";
        $isValid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_err = "Invalid Email";
        $isValid = false;
    }

    // CHECK EMAIL DUPLICATE
    if ($isValid) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $email_err = "Email already in use";
            $isValid = false;
        }
    }

    // UPDATE QUERY
    if ($isValid) {

        if (!empty($new_password)) {

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("UPDATE users SET user_name=?, email=?, password=? WHERE id=?");
            $stmt->bind_param("sssi", $user_name, $email, $hashed_password, $user_id);

        } else {

            $stmt = $conn->prepare("UPDATE users SET user_name=?, email=? WHERE id=?");
            $stmt->bind_param("ssi", $user_name, $email, $user_id);
        }

        if ($stmt->execute()) {

            $_SESSION['user_name'] = $user_name;
            $success_msg = "Profile updated successfully";

        } else {
            echo "Update Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_header.css">
    <link rel="stylesheet" href="css/style_footer.css">
    <link rel="stylesheet" href="css/style_edit_profile.css">
</head>

<body>

    <?php include("includes/header.inc.php"); ?>

    <div class="edit-container">

        <h1>Edit Profile</h1>

        <?php if ($success_msg != "") { ?>
            <p class="success"><?php echo $success_msg; ?></p>
        <?php } ?>

        <form method="POST" class="edit-form">

            <div class="input-box">
                <label>Name</label>
                <input type="text" name="user_name" value="<?php echo htmlspecialchars($user_name); ?>">
                <span class="error"><?php echo $user_name_err; ?></span>
            </div>

            <div class="input-box">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                <span class="error"><?php echo $email_err; ?></span>
            </div>

            <button type="submit" class="btn">Update Profile</button>

        </form>

    </div>

    <?php include("includes/footer.inc.php"); ?>

    <script src="js/script.js"></script>

</body>

</html>