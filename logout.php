<?php

// START SESSION
session_start();

// UNSET ALL SESSION VARIABLES
$_SESSION = [];

// DESTROY SESSION
session_destroy();

// REDIRECT TO HOME PAGE
header("Location: home.php");
exit();

?>