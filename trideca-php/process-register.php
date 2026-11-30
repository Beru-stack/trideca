<?php
// process-register.php — CREATE: registers one duka sent by the form on register.php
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

// 4 · Save it: a prepared INSERT
if (count($errors) === 0) {
    $stmt = mysqli_prepare($conn, 'INSERT INTO shop (shop_name, owner_name, phone, location) VALUES (?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'ssss', $shop, $owner, $phone, $location);
    mysqli_stmt_execute($stmt);
    header('Location: register.php?saved=1');
    exit;
}

// 5 · Something was wrong: say what, in words a shop owner understands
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
