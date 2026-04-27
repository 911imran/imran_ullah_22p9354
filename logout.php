<?php
require_once 'auth_helpers.php';
session_unset();
session_destroy();
header("Location: login.php");
exit();
?>
