<?php
// Public home page: all content comes from the database
require 'config/db.php';
$id = (int)($_GET['page'] ?? 0);
$page = $id
    ? query("SELECT * FROM pages WHERE id=?", [$id])->fetch_assoc()
    : query("SELECT * FROM pages WHERE position='menu' ORDER BY id LIMIT 1")->fetch_assoc();
include 'includes/header.php';
?>
<h2><?= e($page['title'] ?? 'Page not found') ?></h2>
<p><?= nl2br(e($page['content'] ?? '')) ?></p>
<?php include 'includes/footer.php'; ?>
