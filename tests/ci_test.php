
<?php

echo "Starting RKRK Website CI Tests...\n\n";

// Test 1: Check important project files
$requiredFiles = [
    "home.php",
    "shop.php",
    "cart.php",
    "checkout.php",
    "register.php",
    "contact_us.php"
];

foreach ($requiredFiles as $file) {
    if (file_exists(__DIR__ . "/../" . $file)) {
        echo "PASS: $file exists\n";
    } else {
        echo "FAIL: $file is missing\n";
        exit(1);
    }
}

// Test 2: Check important project folders
$requiredFolders = [
    "css",
    "images",
    "includes",
    "js"
];

foreach ($requiredFolders as $folder) {
    if (is_dir(__DIR__ . "/../" . $folder)) {
        echo "PASS: $folder folder exists\n";
    } else {
        echo "FAIL: $folder folder is missing\n";
        exit(1);
    }
}

echo "\nAll RKRK Website CI Tests Passed!\n";

?>
