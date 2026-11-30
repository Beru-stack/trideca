<?php
// includes/db.php — 1 · CONNECT, once, for every page that needs the database
// XAMPP: the user is root, with no password
$conn = mysqli_connect('localhost', 'root', '', 'trideca_web');
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}
?>
