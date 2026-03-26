<?php
session_start();
$_SESSION = array();
session_destroy();
header("Location: index.html"); // Updated path
exit;
?>