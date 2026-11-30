<?php
// process-login.php — LOG IN: checks a phone number and password, then starts a session
require_once 'includes/db.php';

// 1 · Only a form sent by post may log in
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// 2 · Read what was sent, and tidy it
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

// 3 · Check every value again, on the server — the browser's checks can be removed
$errors = [];
if ($phone === '') {
    $errors[] = 'Give the phone number you registered with.';
}
if ($password === '') {
    $errors[] = 'Give your password.';
}

// 4 · Find the account: a prepared SELECT, by phone, joining the shop it belongs to
$account = null;
if (count($errors) === 0) {
    $stmt = mysqli_prepare($conn, 'SELECT a.account_id, a.shop_id, a.password_hash, s.shop_name, s.owner_name FROM account a JOIN shop s ON s.shop_id = a.shop_id WHERE a.phone = ?');
    mysqli_stmt_bind_param($stmt, 's', $phone);
    mysqli_stmt_execute($stmt);
    $account = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// 5 · Check the password against the hash. One message for both failures,
// so nobody can tell whether the phone number or the password was wrong.
if (count($errors) === 0) {
    if ($account === null || !password_verify($password, $account['password_hash'])) {
        $errors[] = 'That phone number or password is wrong.';
    }
}

// 6 · It matches: start a session, remember who is logged in, and go to the home page
if (count($errors) === 0) {
    session_start();
    $_SESSION['user_id'] = $account['account_id'];
    $_SESSION['shop_id'] = $account['shop_id'];
    $_SESSION['shop_name'] = $account['shop_name'];
    $_SESSION['owner_name'] = $account['owner_name'];
    header('Location: index.php');
    exit;
}

// 7 · Something was wrong: say what, in words a shop owner understands
// The session is started before the header, so the header can read it safely.
session_start();
$page_title = 'Log in';
$page_heading = 'Log in';
include 'includes/header.php';
?>
<main>
<h2>You could not log in</h2>
<ul>
<?php foreach ($errors as $error) { echo '<li>' . htmlspecialchars($error) . '</li>'; } ?>
</ul>
<p><a href="login.php">Back to the login page</a></p>
</main>

<?php include 'includes/footer.php'; ?>
