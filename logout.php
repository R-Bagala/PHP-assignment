<?php
session_start();

// remove the spectator id from the session
unset($_SESSION["spectator_id"]);

// send them back to the login page
header("Location: login.php");
exit;
?>
