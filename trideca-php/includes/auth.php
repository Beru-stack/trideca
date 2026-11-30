<?php
// includes/auth.php — only a logged-in shop owner may see the system.
// Put this at the very top of a page, before any HTML output,
// because session_start() and header() cannot run after output.
session_start();

// No user in the session means no login yet: send them to the login page.
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
