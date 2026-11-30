<?php
require_once 'includes/auth.php'; // Only a logged-in shop owner may change data
// process-sale.php — CREATE: records one sale sent by the form on orders.php
require_once 'includes/db.php';

// 1 · Only a form sent by post may record a sale
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: orders.php');
    exit;
}

// 2 · Read what was sent, and tidy it
$product_id = (int) ($_POST['product_id'] ?? 0);
$quantity = $_POST['quantity'] ?? '';
$date = $_POST['sale_date'] ?? '';

// 3 · Check every value again, on the server — the browser's checks can be removed
$errors = [];
if ($product_id <= 0) {
    $errors[] = 'Choose a product to sell.';
}
if (!ctype_digit((string) $quantity) || $quantity <= 0) {
    $errors[] = 'The quantity must be more than 0.';
}
if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $date)) {
    $errors[] = 'Choose the date of the sale.';
}

// 4 · Find the product: a prepared SELECT gives its price and stock
$product = null;
if (count($errors) === 0) {
    $stmt = mysqli_prepare($conn, 'SELECT product_name, price, stock FROM product WHERE product_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $product_id);
    mysqli_stmt_execute($stmt);
    $product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($product === null) {
        $errors[] = 'That product does not exist.';
    }
}

// 5 · Check there is enough stock: a sale must never take stock below 0
if (count($errors) === 0 && $quantity > $product['stock']) {
    $errors[] = 'Only ' . $product['stock'] . ' of ' . $product['product_name'] . ' left in stock. Sell fewer, or restock first.';
}

// 6 · Save it: first a prepared INSERT for the sale, then a prepared UPDATE to take the stock down
if (count($errors) === 0) {
    $total = $product['price'] * $quantity;
    $stmt = mysqli_prepare($conn, 'INSERT INTO sale (product_id, quantity, total, sale_date) VALUES (?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'iids', $product_id, $quantity, $total, $date);
    mysqli_stmt_execute($stmt);
    $stmt = mysqli_prepare($conn, 'UPDATE product SET stock = stock - ? WHERE product_id = ?');
    mysqli_stmt_bind_param($stmt, 'ii', $quantity, $product_id);
    mysqli_stmt_execute($stmt);
    header('Location: orders.php?date=' . $date . '&saved=1');
    exit;
}

// 7 · Something was wrong: say what, in words a shop owner understands
$page_title = 'Record a sale';
$page_heading = 'Record a sale';
include 'includes/header.php';
?>
<main>
<h2>The sale was not recorded</h2>
<ul>
<?php foreach ($errors as $error) { echo '<li>' . htmlspecialchars($error) . '</li>'; } ?>
</ul>
<p><a href="orders.php">Back to the orders</a></p>
</main>

<?php include 'includes/footer.php'; ?>
