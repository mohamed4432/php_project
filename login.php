<?php
// Login with sessions, plus "remember me" cookie for the username
require 'config/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = query("SELECT * FROM users WHERE username=?", [$username])->fetch_assoc();
    if ($username === '' || $password === '') {
        $error = 'Enter username and password.';
    } elseif (!$user || !password_verify($password, $user['password'])) {
        $error = 'Wrong username or password.';
    } elseif ($user['status'] !== 'active') {
        $error = 'Your account is not active.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['last_activity'] = time();
        setcookie('remember_user', isset($_POST['remember']) ? $username : '',
                  isset($_POST['remember']) ? time() + 2592000 : time() - 3600, '/', '', false, true);
        setcookie('last_login', date('d M Y H:i'), time() + 2592000, '/', '', false, true);
        redirect('dashboard.php');
    }
}
$saved = $_COOKIE['remember_user'] ?? '';
include 'includes/header.php';
?>
<h2>Login</h2>
<?php if (isset($_GET['expired'])): ?><p class="error">Your session expired. Please log in again.</p><?php endif; ?>
<?php if (isset($_GET['registered'])): ?><p class="ok">Account created. You can log in.</p><?php endif; ?>
<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post">
    <?= csrf_field() ?>
    <label>Username <input name="username" required value="<?= e($saved) ?>"></label>
    <label>Password <input type="password" name="password" required></label>
    <label><input type="checkbox" name="remember" <?= $saved ? 'checked' : '' ?>> Remember me</label>
    <button type="submit">Login</button>
    <p><a href="register.php">Sign up</a> | <a href="forgot.php">Forgot password?</a></p>
</form>
<?php include 'includes/footer.php'; ?>
