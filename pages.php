<?php
// Admin: insert, update and delete website pages
require 'includes/auth.php';
if (!$isAdmin) redirect('dashboard.php');
$id = (int)($_GET['id'] ?? 0);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        query("DELETE FROM pages WHERE id=?", [(int)$_POST['delete']]);
        redirect('pages.php');
    }
    $title    = trim($_POST['title'] ?? '');
    $content  = trim($_POST['content'] ?? '');
    $position = ($_POST['position'] ?? '') === 'sidebar' ? 'sidebar' : 'menu';
    if ($title === '' || $content === '' || strlen($title) > 100) {
        $error = 'Enter a title (max 100) and content.';
    } elseif ($id) {
        query("UPDATE pages SET title=?, content=?, position=? WHERE id=?", [$title, $content, $position, $id]);
        redirect('pages.php');
    } else {
        query("INSERT INTO pages (title,content,position) VALUES (?,?,?)", [$title, $content, $position]);
        redirect('pages.php');
    }
}
$p = query("SELECT * FROM pages WHERE id=?", [$id])->fetch_assoc()
     ?? ['title' => '', 'content' => '', 'position' => 'menu'];
include 'includes/header.php';
?>
<h2><?= $id ? 'Edit page' : 'Add page' ?></h2>
<p class="error"><?= e($error) ?></p>
<form method="post">
    <?= csrf_field() ?>
    <label>Title <input name="title" required maxlength="100" value="<?= e($p['title']) ?>"></label>
    <label>Content <textarea name="content" rows="5" required><?= e($p['content']) ?></textarea></label>
    <label>Position <select name="position">
        <option value="menu">menu</option>
        <option value="sidebar" <?= $p['position'] === 'sidebar' ? 'selected' : '' ?>>sidebar</option>
    </select></label>
    <button type="submit">Save page</button>
</form>
<table>
    <tr><th>Title</th><th>Position</th><th>Actions</th></tr>
    <?php foreach (query("SELECT * FROM pages ORDER BY id") as $row): ?>
    <tr>
        <td><?= e($row['title']) ?></td>
        <td><?= e($row['position']) ?></td>
        <td>
            <a href="pages.php?id=<?= $row['id'] ?>">Edit</a>
            <form method="post" class="inline" onsubmit="return confirm('Delete this page?')">
                <?= csrf_field() ?>
                <button name="delete" value="<?= $row['id'] ?>">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php include 'includes/footer.php'; ?>
