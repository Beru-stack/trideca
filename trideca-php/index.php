<?php
require_once 'includes/auth.php'; // Only a logged-in shop owner may see this page
require_once 'includes/db.php'; // 1 · CONNECT
$page_title = 'Home';
$page_heading = 'Trideca';
include 'includes/header.php';

// 2 · QUERY — the four numbers for the dashboard
$result = mysqli_query($conn, "SELECT COUNT(*) AS total_products FROM product");
$total_products = mysqli_fetch_assoc($result)['total_products'];

$result = mysqli_query($conn, "SELECT COUNT(*) AS low_products FROM product WHERE stock <= low_stock");
$low_products = mysqli_fetch_assoc($result)['low_products'];

$result = mysqli_query($conn, "SELECT COALESCE(SUM(total), 0) AS total_sales FROM sale");
$total_sales = mysqli_fetch_assoc($result)['total_sales'];

$result = mysqli_query($conn, "SELECT COALESCE(SUM(total), 0) AS today_sales FROM sale WHERE sale_date = CURDATE()");
$today_sales = mysqli_fetch_assoc($result)['today_sales'];
?>
<main>
  <h2>Know what is on your shelves</h2>
  <p>Trideca helps a small shop owner see stock, sales and low items in one place, without a paper notebook.</p>
  <p><a class="btn" href="products.php">See products</a></p>

  <h2>Today at a glance</h2>
  <div class="stats">
    <article class="stat"><p class="stat-number"><?php echo $total_products; ?></p><p class="stat-label">Products in stock</p></article>
    <article class="stat"><p class="stat-number"><?php echo $low_products; ?></p><p class="stat-label">Running low</p></article>
    <article class="stat"><p class="stat-number">KES <?php echo number_format($total_sales, 2); ?></p><p class="stat-label">Sold in total</p></article>
    <article class="stat"><p class="stat-number">KES <?php echo number_format($today_sales, 2); ?></p><p class="stat-label">Sold today</p></article>
  </div>

  <h2>What Trideca does</h2>
  <div class="cards">
    <article class="card"><h3>Track stock</h3><p>Record every item, its price and how many are left.</p></article>
    <article class="card"><h3>Record sales</h3><p>Log each sale in seconds and see the daily total.</p></article>
    <article class="card"><h3>Low stock alerts</h3><p>Get warned before an item runs out completely.</p></article>
  </div>
</main>

<?php include 'includes/aside.php'; ?>
<?php include 'includes/footer.php'; ?>
