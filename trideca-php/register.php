<?php
require_once 'includes/db.php'; // 1 · CONNECT
$page_title = 'Register';
$page_heading = 'Trideca';
include 'includes/header.php';

// 2 · QUERY — the shops already registered, to show under the form
$result = mysqli_query($conn, "SELECT shop_name, owner_name, phone, location FROM shop ORDER BY shop_name");
$count = mysqli_num_rows($result);
?>
<main>
  <section class="form-card">
  <h2>Register your duka</h2>
  <p>Create an account to start tracking your stock. You will log in with your phone number and password.</p>
  <form action="process-register.php" method="post">
    <label for="shop">Shop name</label>
    <input id="shop" name="shop" type="text" required>
    <label for="owner">Owner name</label>
    <input id="owner" name="owner" type="text" required>
    <label for="phone">Phone number</label>
    <input id="phone" name="phone" type="tel" required>
    <label for="location">Location</label>
    <select id="location" name="location">
      <option value="Nairobi">Nairobi</option>
      <option value="Mombasa">Mombasa</option>
      <option value="Kisumu">Kisumu</option>
      <option value="Nakuru">Nakuru</option>
    </select>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" required>
    <label for="confirm-password">Confirm password</label>
    <input id="confirm-password" name="confirm_password" type="password" required>
    <button type="submit">Register my duka</button>
  </form>
  <p>Already registered? <a href="login.php">Log in</a>.</p>
  </section>

  <h2>Registered dukas</h2>
  <p><?php echo $count; ?> dukas registered.</p>
  <div class="table-scroll">
  <table>
  <thead>
  <tr>
  <th scope="col">Shop</th>
  <th scope="col">Owner</th>
  <th scope="col">Phone</th>
  <th scope="col">Location</th>
  </tr>
  </thead>
  <tbody>
<?php
if ($count === 0) {
    echo '<tr><td colspan="4">No dukas registered yet.</td></tr>';
} else {
    // 3 · FETCH each row, and 4 · SHOW it as a table row
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['shop_name']) . '</td>';
        echo '<td>' . htmlspecialchars($row['owner_name']) . '</td>';
        echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
        echo '<td>' . htmlspecialchars($row['location']) . '</td>';
        echo '</tr>';
    }
}
?>
  </tbody>
  </table>
  </div>
</main>

<?php include 'includes/aside.php'; ?>
<?php include 'includes/footer.php'; ?>
