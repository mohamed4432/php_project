<?php
// Password reset: verify username, email and phone (classroom demo, no mail server)
require 'config/db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass = $_POST['password'] ?? '';
    $user = query("SELECT id FROM users WHERE username=? AND email=? AND phone=?",
        [trim($_POST['username'] ?? ''), trim($_POST['email'] ?? ''), trim($_POST['phone'] ?? '')])->fetch_assoc();
    if (strlen($pass) < 6) {
        $msg = 'Password needs at least 6 characters.';
    } elseif (!$user) {
        $msg = 'The details do not match any account.';
    } else {
        query("UPDATE users SET password=? WHERE id=?", [password_hash($pass, PASSWORD_DEFAULT), $user['id']]);
        $msg = 'Password changed. You can now log in.';
    }
}
include 'includes/header.php';
?>
<h2>Reset password</h2>
<p><?= e($msg) ?></p>
<form method="post">
    <?= csrf_field() ?>
    <label>Username <input name="username" required></label>
    <label>Email <input type="email" name="email" required></label>
    <label>Phone <input name="phone" required></label>
    <label>New password <input type="password" name="password" minlength="6" required></label>
    <button type="submit">Change password</button>
</form>
<?php include 'includes/footer.php'; ?>
