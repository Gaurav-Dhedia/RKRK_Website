<?php

session_start();

require_once("includes/config.inc.php");

$active_form = "login";

if (isset($_GET['form'])) {
    if ($_GET['form'] == "register") {
        $active_form = "register";
    } else {
        $active_form = "login";
    }
}

$login_email = $login_password = "";
$reg_user_name = $reg_email = $reg_password = "";

$login_email_err = $login_password_err = "";
$reg_user_name_err = $reg_email_err = $reg_password_err = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    // ================= LOGIN =================
    if (isset($_POST['login'])) {

        $active_form = "login";
        $isValidated = true;

        $login_email = trim($_POST['email_login'] ?? "");
        $login_password = trim($_POST['password_login'] ?? "");

        if ($login_email == "") {
            $login_email_err = "Enter Email";
            $isValidated = false;
        } elseif (!filter_var($login_email, FILTER_VALIDATE_EMAIL)) {
            $login_email_err = "Invalid Email";
            $isValidated = false;
        }

        if ($login_password == "") {
            $login_password_err = "Enter Password";
            $isValidated = false;
        }

        // LOGIN CHECK
        if ($isValidated) {

            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->bind_param("s", $login_email);
            $stmt->execute();
            $result = $stmt->get_result();

            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);

                if (password_verify($login_password, $row['password'])) {

                    // STORE USER IN SESSION
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['user_name'] = $row['user_name'];

                    // REDIRECT TO HOME
                    header("Location: home.php");
                    exit();

                } else {
                    $login_password_err = "Incorrect Password";
                }
            } else {
                $login_email_err = "Email not found";
            }
        }
    }

    // ================= REGISTER =================
    if (isset($_POST['register'])) {

        $active_form = "register";
        $isValidated = true;

        $reg_user_name = trim($_POST['user_name_register'] ?? "");
        $reg_email = trim($_POST['email_register'] ?? "");
        $reg_password = trim($_POST['password_register'] ?? "");

        if ($reg_user_name == "") {
            $reg_user_name_err = "Enter Username";
            $isValidated = false;
        }

        if ($reg_email == "") {
            $reg_email_err = "Enter Email";
            $isValidated = false;
        } elseif (!filter_var($reg_email, FILTER_VALIDATE_EMAIL)) {
            $reg_email_err = "Invalid Email";
            $isValidated = false;
        }

        if ($reg_password == "") {
            $reg_password_err = "Enter Password";
            $isValidated = false;
        }

        // REGISTER INSERT
        if ($isValidated) {

            // CHECK EMAIL
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $reg_email);
            $stmt->execute();
            $res_email = $stmt->get_result();

            if (mysqli_num_rows($res_email) > 0) {
                $reg_email_err = "Email already exists";
            } else {

                $hashed_password = password_hash($reg_password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO users (user_name, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $reg_user_name, $reg_email, $hashed_password);

                if ($stmt->execute()) {
                    header("Location: register.php?form=login&success=1");
                    exit();
                } else {
                    echo "Insert Error: " . $stmt->error;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Login and Registration Form Using HTML CSS & Javascript</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/style_header.css">
    <link rel="stylesheet" href="css/style_footer.css">
</head>

<body>

    <?php
    include_once("includes/header.inc.php");
    ?>

    <div class="main-content">
        <div class="container <?php echo ($active_form == 'register') ? 'active' : ''; ?>">
            <div class="form-box login">
                <form action="" method="POST">
                    <h1>Login</h1>
                    <div class="input-box">
                        <input type="text" placeholder="Email" name="email_login"
                            value="<?php echo htmlspecialchars($login_email) ?>">
                        <i class='bx bxs-envelope'></i>
                        <span class="err_msg">
                            <?php if ($login_email_err != "") {
                                echo $login_email_err . "<br>";
                            } ?>
                        </span>
                    </div>
                    <div class="input-box">
                        <input type="password" placeholder="Password" name="password_login">
                        <i class='bx bxs-lock-alt'></i>
                        <span class="err_msg">
                            <?php if ($login_password_err != "") {
                                echo $login_password_err . "<br>";
                            } ?>
                        </span>
                    </div>
                    <div class="forgot-link">
                        <a href="forgot_password.php">Forgot password?</a>
                    </div>
                    <button type="submit" name="login" class="btn">Login</button>
                    <p>or login with social platforms</p>
                    <div class="social-icons">
                        <a href="https://www.google.com/" target="_blank"><i class='bx bxl-google'></i></a>
                        <a href="https://www.facebook.com/" target="_blank"><i class='bx bxl-facebook'></i></a>
                        <a href="https://github.com/" target="_blank"><i class='bx bxl-github'></i></a>
                        <a href="https://www.linkedin.com/" target="_blank"><i class='bx bxl-linkedin'></i></a>
                    </div>
                </form>
            </div>

            <div class="form-box register">
                <form action="" method="POST">
                    <h1>Registration</h1>
                    <div class="input-box">
                        <input type="text" placeholder="Username" name="user_name_register"
                            value="<?php echo htmlspecialchars($reg_user_name) ?>">
                        <i class='bx bxs-user'></i>
                        <span class="err_msg">
                            <?php if ($reg_user_name_err != "") {
                                echo $reg_user_name_err . "<br>";
                            } ?>
                        </span>
                    </div>
                    <div class="input-box">
                        <input type="email" placeholder="Email" name="email_register"
                            value="<?php echo htmlspecialchars($reg_email) ?>">
                        <i class='bx bxs-envelope'></i>
                        <span class="err_msg">
                            <?php if ($reg_email_err != "") {
                                echo $reg_email_err . "<br>";
                            } ?>
                        </span>
                    </div>
                    <div class="input-box">
                        <input type="password" placeholder="Password" name="password_register">
                        <i class='bx bxs-lock-alt'></i>
                        <span class="err_msg">
                            <?php if ($reg_password_err != "") {
                                echo $reg_password_err . "<br>";
                            } ?>
                        </span>
                    </div>
                    <button type="submit" name="register" class="btn">Register</button>
                    <p>or register with social platforms</p>
                    <div class="social-icons">
                        <a href="https://www.google.com/" target="_blank"><i class='bx bxl-google'></i></a>
                        <a href="https://www.facebook.com/" target="_blank"><i class='bx bxl-facebook'></i></a>
                        <a href="https://github.com/" target="_blank"><i class='bx bxl-github'></i></a>
                        <a href="https://www.linkedin.com/" target="_blank"><i class='bx bxl-linkedin'></i></a>
                    </div>
                </form>
            </div>

            <div class="toggle-box">
                <div class="toggle-panel toggle-left">
                    <h1>Welcome Back!</h1>
                    <p>Don't have an account?</p>
                    <button class="btn register-btn">Register</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello, Welcome!</h1>
                    <p>Already have an account?</p>
                    <button class="btn login-btn">Login</button>
                </div>
            </div>
        </div>
    </div>

    <?php
    include_once("includes/footer.inc.php");
    ?>

    <script src="js/script.js"></script>
</body>

</html>