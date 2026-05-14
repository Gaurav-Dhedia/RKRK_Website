<?php

require_once("includes/config.inc.php");

// ================= VARIABLES =================
$name = $email = $message = "";
$name_err = $email_err = $message_err = "";
$success_msg = "";

// ================= FORM LOGIC =================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $isValid = true;

    $name = trim($_POST['name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $message = trim($_POST['message'] ?? "");

    // NAME
    if ($name == "") {
        $name_err = "Enter your name";
        $isValid = false;
    }

    // EMAIL
    if ($email == "") {
        $email_err = "Enter your email";
        $isValid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_err = "Invalid email";
        $isValid = false;
    }

    // MESSAGE
    if ($message == "") {
        $message_err = "Enter your message";
        $isValid = false;
    }

    // SUCCESS
    if ($isValid) {
        $sql = "INSERT INTO contact_messages (name, email, message)
        VALUES ('$name', '$email', '$message')";

        if (mysqli_query($conn, $sql)) {
            $success_msg = "Message sent successfully!";
            $name = $email = $message = "";
        } else {
            $success_msg = "Error: " . mysqli_error($conn);
        }
    }

}
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Rajkumar Rakesh Kumar</title>

    <link rel="stylesheet" href="/RKRK_WEBSITE/css/style.css">
    <link rel="stylesheet" href="/RKRK_WEBSITE/css/style_header.css">
    <link rel="stylesheet" href="/RKRK_WEBSITE/css/style_footer.css">
    <link rel="stylesheet" href="/RKRK_WEBSITE/css/style_contact_us.css">

</head>

<body>

    <?php include_once("includes/header.inc.php"); ?>

    <section class="contact-section">

        <div class="contact-container">

            <h1>Contact Us</h1>
            <p class="contact-intro">
                Have questions or want to place a bulk order? Get in touch with us.
            </p>

            <!-- SUCCESS MESSAGE -->
            <?php if ($success_msg != "") { ?>
                <div class="success-msg"><?php echo $success_msg; ?></div>
            <?php } ?>

            <div class="contact-grid">

                <!-- LEFT SIDE INFO -->
                <div class="contact-info">
                    <h2>Our Details</h2>
                    <p><strong>Business Name:</strong> Rajkumar Rakesh Kumar</p>
                    <p><strong>Location:</strong> Jhunjhunu, Rajasthan</p>
                    <p><strong>Phone:</strong> +91 9876543210</p>
                    <p><strong>Email:</strong> info@rkrk.com</p>

                    <!-- GOOGLE MAP -->
                    <div class="map-container">
                        <iframe src="https://www.google.com/maps?q=Jhunjhunu,Rajasthan&output=embed" width="100%"
                            height="250" style="border:0; border-radius:10px; margin-top:15px;" allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>
                </div>

                <!-- RIGHT SIDE FORM -->
                <div class="contact-form">
                    <form method="POST" action="">

                        <div class="input-box">
                            <input type="text" name="name" placeholder="Your Name"
                                value="<?php echo htmlspecialchars($name); ?>">
                            <span class="err"><?php echo $name_err; ?></span>
                        </div>

                        <div class="input-box">
                            <input type="text" name="email" placeholder="Your Email"
                                value="<?php echo htmlspecialchars($email); ?>">
                            <span class="err"><?php echo $email_err; ?></span>
                        </div>

                        <div class="input-box">
                            <textarea name="message"
                                placeholder="Your Message"><?php echo htmlspecialchars($message); ?></textarea>
                            <span class="err"><?php echo $message_err; ?></span>
                        </div>

                        <button type="submit" class="btn">Send Message</button>

                    </form>
                </div>

            </div>

        </div>

    </section>

    <?php include_once("includes/footer.inc.php"); ?>

    <script src="js/script.js"></script>

</body>

</html>