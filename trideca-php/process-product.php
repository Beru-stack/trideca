<?php
require_once 'includes/auth.php'; // Only a logged-in shop owner may change data
// process-product.php — CREATE: adds one product sent by the form on products.php
require_once 'includes/db.php';

// 1 · Only a form sent by post may add a product
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php');
    exit;
}

// 2 · Read what was sent, and tidy it
$name = trim($_POST['product_name'] ?? '');
$price = $_POST['price'] ?? '';
$stock = $_POST['stock'] ?? '';
$low_stock = $_POST['low_stock'] ?? '';

// 3 · Check every value again, on the server — the browser's checks can be removed
$errors = [];
if ($name === '' || strlen($name) > 60) {
    $errors[] = 'Give the product a name, up to 60 letters.';
}
if (!is_numeric($price) || $price <= 0) {
    $errors[] = 'The price must be more than 0.';
}
if (!ctype_digit((string) $stock) || $stock < 0) {
    $errors[] = 'The stock must be 0 or more.';
}
if (!ctype_digit((string) $low_stock) || $low_stock < 0) {
    $errors[] = 'The low stock level must be 0 or more.';
}

// 4 · Save it: a prepared INSERT
if (count($errors) === 0) {
    $stmt = mysqli_prepare($conn, 'INSERT INTO product (product_name, price, stock, low_stock) VALUES (?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'sdii', $name, $price, $stock, $low_stock);
    try {
        mysqli_stmt_execute($stmt);
        header('Location: products.php?saved=1');
        exit;
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() === 1062) { // 1062: a duplicate entry
            $errors[] = 'There is already a product called ' . $name . '.';
        } else {
            throw $e; // anything else is a real fault
        }
    }
}

// 5 · Something was wrong: say what, in words a shop owner understands
$page_title = 'Add a product';
$page_heading = 'Add a product';
include 'includes/header.php';
?>
<main>
<h2>The product was not added</h2>
<ul>
<?php foreach ($errors as $error) { echo '<li>' . htmlspecialchars($error) . '</li>'; } ?>
</ul>
<p><a href="products.php">Back to the products</a></p>
</main>

<?php include 'includes/footer.php'; ?>
