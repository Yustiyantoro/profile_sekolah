<?php
session_start();
session_destroy();
header("Location: 07_login.php");
exit;
?>
