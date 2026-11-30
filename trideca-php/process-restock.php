<?php
require_once 'includes/auth.php'; // Only a logged-in shop owner may change data
// process-restock.php — UPDATE: adds stock to one product, sent by the form on products.php
require_once 'includes/db.php';

// 1 · Only a form sent by post may add stock
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php');
    exit;
}

// 2 · Read what was sent, and tidy it
$product_id = (int) ($_POST['product_id'] ?? 0);
$add_stock = $_POST['add_stock'] ?? '';

// 3 · Check every value again, on the server — the browser's checks can be removed
$errors = [];
if ($product_id <= 0) {
    $errors[] = 'Choose a product to restock.';
}
if (!ctype_digit((string) $add_stock) || $add_stock <= 0) {
    $errors[] = 'Add more than 0 items.';
}

// 4 · Check the product exists: a prepared SELECT
if (count($errors) === 0) {
    $stmt = mysqli_prepare($conn, 'SELECT product_id FROM product WHERE product_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $product_id);
    mysqli_stmt_execute($stmt);
    $product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($product === null) {
        $errors[] = 'That product does not exist.';
    }
}

// 5 · Save it: a prepared UPDATE that adds to the stock
if (count($errors) === 0) {
    $stmt = mysqli_prepare($conn, 'UPDATE product SET stock = stock + ? WHERE product_id = ?');
    mysqli_stmt_bind_param($stmt, 'ii', $add_stock, $product_id);
    mysqli_stmt_execute($stmt);
    header('Location: products.php?restocked=1');
    exit;
}

// 6 · Something was wrong: say what, in words a shop owner understands
$page_title = 'Restock a product';
$page_heading = 'Restock a product';
include 'includes/header.php';
?>
<main>
<h2>The stock was not added</h2>
<ul>
<?php foreach ($errors as $error) { echo '<li>' . htmlspecialchars($error) . '</li>'; } ?>
</ul>
<p><a href="products.php">Back to the products</a></p>
</main>

<?php include 'includes/footer.php'; ?>
