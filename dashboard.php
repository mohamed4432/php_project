<?php
// Control panel: overview and site settings (header and footer)
require 'includes/auth.php';
$msg = '';
if ($isAdmin && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['site_name'] ?? '');
    $foot = trim($_POST['footer'] ?? '');
    if ($name === '' || $foot === '' || strlen($name) > 100 || strlen($foot) > 200) {
        $msg = 'Fill both fields (name max 100, footer max 200).';
    } else {
        query("UPDATE settings SET site_name=?, footer=? WHERE id=1", [$name, $foot]);
        $msg = 'Settings saved.';
    }
}
include 'includes/header.php';
?>
<h2>Welcome, <?= e($me['first_name']) ?></h2>
<?php if ($me['photo']): ?><img class="avatar" src="uploads/<?= e($me['photo']) ?>" alt="Profile picture"><?php endif; ?>
<p>Last login: <?= e($_COOKIE['last_login'] ?? 'just now') ?></p>
<p><a href="register.php?id=<?= $me['id'] ?>">Edit my profile</a></p>
<?php if ($isAdmin): ?>
    <p>Users: <?= query("SELECT COUNT(*) n FROM users")->fetch_assoc()['n'] ?>,
       Pages: <?= query("SELECT COUNT(*) n FROM pages")->fetch_assoc()['n'] ?></p>
    <h3>Site settings</h3>
    <p><?= e($msg) ?></p>
    <form method="post">
        <?= csrf_field() ?>
        <label>Site name <input name="site_name" required maxlength="100" value="<?= e($site['site_name']) ?>"></label>
        <label>Footer <input name="footer" required maxlength="200" value="<?= e($site['footer']) ?>"></label>
        <button type="submit">Save settings</button>
    </form>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
