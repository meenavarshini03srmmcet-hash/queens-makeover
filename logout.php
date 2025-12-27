<?php
session_start();
session_unset();   // remove session variables
session_destroy(); // destroy session

// redirect to homepage
header("Location: index.php");
exit();
?>
