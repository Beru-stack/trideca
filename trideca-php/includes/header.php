<?php
// Shared header for the Trideca site.
// Each page sets $page_title and $page_heading before including this file.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Trideca is a web app that helps small shops in Kenya track their stock and sales. Shop owners can record products, monitor stock levels, record daily sales, and see simple reports, so they know what is selling, what is running low, and how much money they are making.">
  <title><?php echo $page_title; ?> — Trideca</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="js/main.js" defer></script>
</head>
<body>

  <header>
    <h1><?php echo $page_heading; ?></h1>
    <p>Stock and sales tracking for small shops in Kenya.</p>
<?php
// The header is shared by public and protected pages. The session is only
// started on pages that need it, so check first — isset is safe even
// when no session has been started.
if (isset($_SESSION['user_id'])) {
    echo '<p>Logged in as ' . htmlspecialchars($_SESSION['shop_name']) . '.</p>';
}
?>
  </header>

  <nav>
    <ul>
      <li><a href="index.php"<?php if ($page_title === 'Home') { echo ' class="active"'; } ?>>Home</a></li>
      <li><a href="about.php"<?php if ($page_title === 'About') { echo ' class="active"'; } ?>>About</a></li>
      <li><a href="products.php"<?php if ($page_title === 'Products') { echo ' class="active"'; } ?>>Products</a></li>
      <li><a href="orders.php"<?php if ($page_title === 'Orders') { echo ' class="active"'; } ?>>Orders</a></li>
      <li><a href="register.php"<?php if ($page_title === 'Register') { echo ' class="active"'; } ?>>Register</a></li>
      <li><a href="contact.php"<?php if ($page_title === 'Contact') { echo ' class="active"'; } ?>>Contact</a></li>
<?php if (isset($_SESSION['user_id'])) { ?>
      <li><a href="logout.php">Log out</a></li>
<?php } else { ?>
      <li><a href="login.php"<?php if ($page_title === 'Log in') { echo ' class="active"'; } ?>>Log in</a></li>
<?php } ?>
    </ul>
  </nav>
