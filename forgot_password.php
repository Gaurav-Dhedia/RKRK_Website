<?php
require_once("includes/config.inc.php");

session_start();

$email = "";
$new_password = "";
$confirm_password = "";

$email_err = "";
$new_password_err = "";
$confirm_password_err = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $isValidated = true;

    $email = trim($_POST['email'] ?? "");
    $new_password = trim($_POST['new_password'] ?? "");
    $confirm_password = trim($_POST['confirm_password'] ?? "");

    /* ================= EMAIL VALIDATION ================= */

    if ($email == "") {

        $email_err = "Enter Email";
        $isValidated = false;

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $email_err = "Invalid Email";
        $isValidated = false;
    }

    /* ================= PASSWORD VALIDATION ================= */

    if ($new_password == "") {

        $new_password_err = "Enter New Password";
        $isValidated = false;
    }

    if ($confirm_password == "") {

        $confirm_password_err = "Confirm Your Password";
        $isValidated = false;

    } elseif ($new_password != $confirm_password) {

        $confirm_password_err = "Passwords do not match";
        $isValidated = false;
    }

    /* ================= UPDATE PASSWORD ================= */

    if ($isValidated) {

        // CHECK EMAIL EXISTS
        $check = $conn->prepare("
            SELECT id 
            FROM users 
            WHERE email = ?
        ");

        $check->bind_param("s", $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows == 1) {

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update = $conn->prepare("
                UPDATE users
                SET password = ?
                WHERE email = ?
            ");

            $update->bind_param("ss", $hashed_password, $email);

            if ($update->execute()) {

                header("Location: register.php?form=login");
                exit();

            } else {

                $email_err = "Something went wrong";
            }

        } else {

            $email_err = "Email not found";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password</title>

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_header.css">
    <link rel="stylesheet" href="css/style_footer.css">
    <link rel="stylesheet" href="css/style_forgot_password.css">

</head>

<body>

    <?php include_once("includes/header.inc.php"); ?>

    <div class="forgot-wrapper">

        <div class="forgot-card">

            <form method="POST">

                <h1>Forgot Password</h1>

                <p class="forgot-subtitle">
                    Reset your password securely
                </p>

                <!-- EMAIL -->
                <div class="forgot-input-box">

                    <input type="email" name="email" placeholder="Enter Email"
                        value="<?php echo htmlspecialchars($email); ?>">

                    <i class='bx bxs-envelope'></i>

                    <span class="err_msg">
                        <?php echo $email_err; ?>
                    </span>

                </div>

                <!-- NEW PASSWORD -->
                <div class="forgot-input-box">

                    <input type="password" name="new_password" placeholder="New Password">

                    <i class='bx bxs-lock-alt'></i>

                    <span class="err_msg">
                        <?php echo $new_password_err; ?>
                    </span>

                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="forgot-input-box">

                    <input type="password" name="confirm_password" placeholder="Confirm Password">

                    <i class='bx bxs-lock-alt'></i>

                    <span class="err_msg">
                        <?php echo $confirm_password_err; ?>
                    </span>

                </div>

                <button type="submit" class="forgot-btn">
                    Update Password
                </button>

                <div class="back-login">

                    <a href="register.php">
                        Back to Login
                    </a>

                </div>

            </form>

        </div>

    </div>

    <?php include_once("includes/footer.inc.php"); ?>

    <script src="js/script.js"></script>

</body>

</html>