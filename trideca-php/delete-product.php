<?php
require_once 'includes/auth.php'; // Only a logged-in shop owner may change data
// delete-product.php — DELETE: removes one product, sent by the small form on each row.
// It accepts post only: a link (get) must never change data.
// A product with sales is never deleted: its sales would lose their product.
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php?invalid=1');
    exit;
}

$id = (int) ($_POST['product_id'] ?? 0);
$stmt = mysqli_prepare($conn, 'SELECT COUNT(*) AS sales FROM sale WHERE product_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$sales = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['sales'];
if ($sales == 0) {
    $stmt = mysqli_prepare($conn, 'DELETE FROM product WHERE product_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    header('Location: products.php?deleted=1');
    exit;
}

header('Location: products.php?notdeleted=1');
exit;
