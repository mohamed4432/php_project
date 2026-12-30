<?php
// Admin: list and delete users (insert and update use register.php)
require 'includes/auth.php';
if (!$isAdmin) redirect('dashboard.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['delete'] ?? 0);
    if ($id !== (int)$me['id']) {
        $old = query("SELECT photo FROM users WHERE id=?", [$id])->fetch_assoc();
        query("DELETE FROM users WHERE id=?", [$id]);
        if (!empty($old['photo']) && is_file("uploads/{$old['photo']}")) unlink("uploads/{$old['photo']}");
    }
    redirect('users.php');
}
include 'includes/header.php';
?>
<h2>Users</h2>
<p><a href="register.php">Add user</a></p>
<div class="scroll">
<table>
    <tr><th>ID</th><th>Name</th><th>Username</th><th>Phone</th><th>Type</th><th>Status</th><th>Actions</th></tr>
    <?php foreach (query("SELECT * FROM users ORDER BY id") as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= e($u['first_name'] . ' ' . $u['last_name']) ?></td>
        <td><?= e($u['username']) ?></td>
        <td><?= e($u['phone']) ?></td>
        <td><?= e($u['user_type']) ?></td>
        <td><?= e($u['status']) ?></td>
        <td>
            <a href="register.php?id=<?= $u['id'] ?>">Edit</a>
            <?php if ($u['id'] != $me['id']): ?>
            <form method="post" class="inline" onsubmit="return confirm('Delete this user?')">
                <?= csrf_field() ?>
                <button name="delete" value="<?= $u['id'] ?>">Delete</button>
            </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?php include 'includes/footer.php'; ?>
