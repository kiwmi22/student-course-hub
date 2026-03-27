<?php
// Destroy the session and send the admin back to login
session_start();
session_destroy();
header('Location: login.php');
exit;
?>