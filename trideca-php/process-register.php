<?php
// process-register.php — CREATE: registers one duka and its login account
require_once 'includes/db.php';

// 1 · Only a form sent by post may register a duka
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

// 2 · Read what was sent, and tidy it
$shop = trim($_POST['shop'] ?? '');
$owner = trim($_POST['owner'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$location = $_POST['location'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

// 3 · Check every value again, on the server — the browser's checks can be removed
$errors = [];
if ($shop === '' || strlen($shop) > 60) {
    $errors[] = 'Give the shop a name, up to 60 letters.';
}
if ($owner === '' || strlen($owner) > 60) {
    $errors[] = 'Give the owner a name, up to 60 letters.';
}
if (!preg_match('/^[0-9+ ]{9,15}$/', $phone)) {
    $errors[] = 'Give a phone number of 9 to 15 digits, such as 0712 345 678.';
}
$places = ['Nairobi', 'Mombasa', 'Kisumu', 'Nakuru'];
if (!in_array($location, $places, true)) {
    $errors[] = 'Choose a location from the list.';
}
if (strlen($password) < 6) {
    $errors[] = 'Choose a password of at least 6 characters.';
}
if ($password !== $confirm) {
    $errors[] = 'The two passwords do not match.';
}

// 4 · Check the phone is not already registered: a prepared SELECT on account
if (count($errors) === 0) {
    $stmt = mysqli_prepare($conn, 'SELECT account_id FROM account WHERE phone = ?');
    mysqli_stmt_bind_param($stmt, 's', $phone);
    mysqli_stmt_execute($stmt);
    if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) !== null) {
        $errors[] = 'That phone number is already registered. Log in instead.';
    }
}

// 5 · Save it: first the shop, then the account that belongs to it.
// The password is stored as a hash, never as plain text.
if (count($errors) === 0) {
    $stmt = mysqli_prepare($conn, 'INSERT INTO shop (shop_name, owner_name, phone, location) VALUES (?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'ssss', $shop, $owner, $phone, $location);
    mysqli_stmt_execute($stmt);
    $shop_id = mysqli_insert_id($conn);

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, 'INSERT INTO account (shop_id, phone, password_hash) VALUES (?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'iss', $shop_id, $phone, $hash);
    if (mysqli_stmt_execute($stmt)) {
        header('Location: login.php?registered=1');
        exit;
    }

    // The account could not be saved: remove the shop just added,
    // so there is no half-registered duka with no way to log in.
    $stmt = mysqli_prepare($conn, 'DELETE FROM shop WHERE shop_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $shop_id);
    mysqli_stmt_execute($stmt);
    $errors[] = 'The duka could not be registered. Try again.';
}

// 6 · Something was wrong: say what, in words a shop owner understands
$page_title = 'Register your duka';
$page_heading = 'Register your duka';
include 'includes/header.php';
?>
<main>
<h2>The duka was not registered</h2>
<ul>
<?php foreach ($errors as $error) { echo '<li>' . htmlspecialchars($error) . '</li>'; } ?>
</ul>
<p><a href="register.php">Back to the register page</a></p>
</main>

<?php include 'includes/footer.php'; ?>
