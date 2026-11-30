<?php
require_once 'includes/auth.php'; // Only a logged-in shop owner may see this page
require_once 'includes/db.php'; // 1 · CONNECT
$page_title = 'Products';
$page_heading = 'Trideca';
include 'includes/header.php';

// 2 · QUERY — every product, in name order
$result = mysqli_query($conn, "SELECT product_id, product_name, price, stock, low_stock FROM product ORDER BY product_name");
$count = mysqli_num_rows($result);
?>
<main>
<?php
// A one-line message after a save, a restock or a delete
if (isset($_GET['saved'])) {
    echo '<p class="success">The product was added.</p>';
}
if (isset($_GET['restocked'])) {
    echo '<p class="success">The stock was added.</p>';
}
if (isset($_GET['deleted'])) {
    echo '<p class="success">The product was deleted.</p>';
}
if (isset($_GET['notdeleted'])) {
    echo '<p class="error">That product cannot be deleted: it already has sales.</p>';
}
if (isset($_GET['invalid'])) {
    echo '<p class="error">That delete did not work: please use the Delete button on this page.</p>';
}
?>
  <h2>Products in stock</h2>
  <p><?php echo $count; ?> products in stock. Prices are in Kenya Shillings.</p>

  <div class="table-scroll">
  <table>
  <thead>
  <tr>
  <th scope="col">Product</th>
  <th scope="col">Price</th>
  <th scope="col">Stock</th>
  <th scope="col">Status</th>
  <th scope="col">Change</th>
  </tr>
  </thead>
  <tbody>
<?php
if ($count === 0) {
    echo '<tr><td colspan="5">No products added yet.</td></tr>';
} else {
    // 3 · FETCH each row, and 4 · SHOW it as a table row
    while ($row = mysqli_fetch_assoc($result)) {
        if ($row['stock'] <= $row['low_stock']) {
            $status = '<span class="badge badge-low">Low stock</span>';
        } else {
            $status = '<span class="badge badge-ok">In stock</span>';
        }
        $id = $row['product_id'];
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['product_name']) . '</td>';
        echo '<td>KES ' . number_format($row['price'], 2) . '</td>';
        echo '<td>' . $row['stock'] . '</td>';
        echo '<td>' . $status . '</td>';
        // DELETE is a small form sent by post
        echo '<td><form action="delete-product.php" method="post">';
        echo '<input type="hidden" name="product_id" value="' . $id . '">';
        echo '<button type="submit" class="btn-danger">Delete</button></form></td>';
        echo '</tr>';
    }
}
?>
  </tbody>
  </table>
  </div>

  <section class="form-card">
  <h2>Add a product</h2>
  <form action="process-product.php" method="post">
    <label for="product-name">Product name</label>
    <input id="product-name" name="product_name" type="text" required>
    <label for="price">Price (KES)</label>
    <input id="price" name="price" type="number" step="0.01" required>
    <label for="stock">Stock</label>
    <input id="stock" name="stock" type="number" required>
    <label for="low-stock">Warn me when stock is this low</label>
    <input id="low-stock" name="low_stock" type="number" value="5" required>
    <button type="submit">Add product</button>
  </form>
  </section>

  <section class="form-card">
  <h2>Restock a product</h2>
  <form action="process-restock.php" method="post">
    <label for="restock-product">Product</label>
    <select id="restock-product" name="product_id" required>
      <option value="">Choose a product</option>
<?php
// The same list again, for the restock dropdown
$list = mysqli_query($conn, "SELECT product_id, product_name FROM product ORDER BY product_name");
while ($row = mysqli_fetch_assoc($list)) {
    echo '<option value="' . $row['product_id'] . '">' . htmlspecialchars($row['product_name']) . '</option>';
}
?>
    </select>
    <label for="add-stock">How many to add</label>
    <input id="add-stock" name="add_stock" type="number" required>
    <button type="submit">Add stock</button>
  </form>
  </section>
</main>

<?php include 'includes/aside.php'; ?>
<?php include 'includes/footer.php'; ?>
