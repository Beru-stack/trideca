<?php
require_once 'includes/auth.php'; // Only a logged-in shop owner may see this page
require_once 'includes/db.php'; // 1 · CONNECT
$page_title = 'Orders';
$page_heading = 'Trideca';
include 'includes/header.php';

// The day to show comes from the address: orders.php?date=2026-11-30
$date = $_GET['date'] ?? date('Y-m-d');

// 2 · QUERY — prepared: the SQL first, with a ? where the date goes
$stmt = mysqli_prepare($conn, "SELECT s.sale_id, p.product_name, s.quantity, s.total, s.sale_date FROM sale s JOIN product p ON p.product_id = s.product_id WHERE s.sale_date = ? ORDER BY s.sale_id DESC");
mysqli_stmt_bind_param($stmt, 's', $date); // s: the date is sent as a string
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$count = mysqli_num_rows($result);

// 2 · QUERY — the total sold on this day
$stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(total), 0) AS day_total FROM sale WHERE sale_date = ?");
mysqli_stmt_bind_param($stmt, 's', $date);
mysqli_stmt_execute($stmt);
$day_total = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['day_total'];
?>
<main>
<?php
// A one-line message after a sale is recorded
if (isset($_GET['saved'])) {
    echo '<p class="success">The sale was recorded.</p>';
}
?>
<form class="form-card" action="orders.php" method="get">
<label for="date">Show the sales on</label>
<input type="date" id="date" name="date" value="<?php echo htmlspecialchars($date); ?>">
<button type="submit">Show</button>
</form>

<p><?php echo $count; ?> sales on this day. Total: KES <?php echo number_format($day_total, 2); ?>.</p>

<section class="form-card">
<h2>Record a sale</h2>
<form id="sale-form" action="process-sale.php" method="post">
<label for="product">Product</label>
<select id="product" name="product_id" required>
<option value="">Choose a product</option>
<?php
// The products to choose from, from the database
$list = mysqli_query($conn, "SELECT product_id, product_name, price, stock FROM product ORDER BY product_name");
while ($row = mysqli_fetch_assoc($list)) {
    echo '<option value="' . $row['product_id'] . '">' . htmlspecialchars($row['product_name']) . ' — KES ' . number_format($row['price'], 2) . ' (' . $row['stock'] . ' left)</option>';
}
?>
</select>

<label for="quantity">Quantity</label>
<input type="number" id="quantity" name="quantity" required>
<p id="quantity-message" aria-live="polite"></p>

<label for="sale-date">Date</label>
<input type="date" id="sale-date" name="sale_date" value="<?php echo htmlspecialchars($date); ?>" required>

<button type="submit">Record sale</button>
</form>
</section>

<div class="table-scroll">
<table>
<caption>Sales on <?php echo htmlspecialchars($date); ?></caption>
<thead>
<tr>
<th scope="col">Product</th>
<th scope="col">Quantity</th>
<th scope="col">Total</th>
<th scope="col">Date</th>
</tr>
</thead>
<tbody>
<?php
if ($count === 0) {
    echo '<tr><td colspan="4">No sales recorded on this day.</td></tr>';
} else {
    // 3 · FETCH each row, and 4 · SHOW it as a table row
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['product_name']) . '</td>';
        echo '<td>' . $row['quantity'] . '</td>';
        echo '<td>KES ' . number_format($row['total'], 2) . '</td>';
        echo '<td>' . $row['sale_date'] . '</td>';
        echo '</tr>';
    }
}
?>
</tbody>
</table>
</div>

<p>A sale is recorded, never deleted: if it was keyed by mistake, record the return on the products page by restocking the item.</p>
</main>

<?php include 'includes/aside.php'; ?>
<?php include 'includes/footer.php'; ?>
