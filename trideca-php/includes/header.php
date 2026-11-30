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
  </header>

  <nav>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="products.php">Products</a></li>
      <li><a href="orders.php">Orders</a></li>
      <li><a href="register.php">Register</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
  </nav>
