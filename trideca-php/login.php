<?php
$page_title = 'Log in';
$page_heading = 'Trideca';
include 'includes/header.php';
?>
<main>
<?php
// A one-line message after registering, or after logging out
if (isset($_GET['registered'])) {
    echo '<p class="success">Your duka was registered. Now log in.</p>';
}
if (isset($_GET['loggedout'])) {
    echo '<p class="success">You are logged out.</p>';
}
?>
  <section class="form-card">
  <h2>Log in</h2>
  <p>Log in with the phone number and password you registered with.</p>
  <form action="process-login.php" method="post">
    <label for="phone">Phone number</label>
    <input id="phone" name="phone" type="tel" required>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" required>
    <button type="submit">Log in</button>
  </form>
  <p>No account yet? <a href="register.php">Register your duka</a>.</p>
  </section>
</main>

<?php include 'includes/aside.php'; ?>
<?php include 'includes/footer.php'; ?>
