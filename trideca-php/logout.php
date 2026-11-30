<?php
// logout.php — LOG OUT: ends the session, then sends the owner to the login page
session_start();
session_destroy();
header('Location: login.php?loggedout=1');
exit;
?>
