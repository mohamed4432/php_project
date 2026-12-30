<?php
// Public sign up, admin "add user" and "edit user"
require 'config/db.php';
if (!empty($_SESSION['user_id'])) require 'includes/auth.php';
$isAdmin = $isAdmin ?? false;
$id = (int)($_GET['id'] ?? 0);
// Only an admin may edit others; users may edit only themselves
if ($id && !$isAdmin && $id !== (int)($_SESSION['user_id'] ?? 0)) redirect('login.php');

$fields = ['first_name','last_name','sex','username','phone','email','user_type','status'];
$u = $id ? query("SELECT * FROM users WHERE id=?", [$id])->fetch_assoc()
         : array_fill_keys($fields, '') + ['photo' => ''];
if (!$u) redirect('users.php');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $u;
    foreach ($fields as $f) $u[$f] = trim((string)($_POST[$f] ?? ''));
    // Public visitors and self-edits cannot change role or status
    if (!$isAdmin || $id === (int)($_SESSION['user_id'] ?? 0)) {
        $u['user_type'] = $id ? $old['user_type'] : 'user';
        $u['status']    = $id ? $old['status'] : 'active';
    }
    $pass = (string)($_POST['password'] ?? '');

    // Server-side validation
    if (!preg_match("/^[\p{L}' ]{2,50}$/u", $u['first_name'])) $errors[] = 'Enter a valid first name.';
    if (!preg_match("/^[\p{L}' ]{2,50}$/u", $u['last_name']))  $errors[] = 'Enter a valid last name.';
    if (!in_array($u['sex'], ['Male','Female'])) $errors[] = 'Choose sex.';
    if (!preg_match('/^\w{4,30}$/', $u['username'])) $errors[] = 'Username: 4-30 letters, numbers or _.';
    if ((!$id || $pass !== '') && strlen($pass) < 6) $errors[] = 'Password needs at least 6 characters.';
    if (!preg_match('/^\+?\d{7,15}$/', $u['phone'])) $errors[] = 'Phone: 7-15 digits.';
    if (!filter_var($u['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email.';
    if (!in_array($u['user_type'], ['admin','user'])) $errors[] = 'Invalid user type.';
    if (!in_array($u['status'], ['active','not active'])) $errors[] = 'Invalid status.';
    if (query("SELECT id FROM users WHERE (username=? OR email=?) AND id<>?",
              [$u['username'], $u['email'], $id])->num_rows) $errors[] = 'Username or email is already used.';

    // Profile picture: real image, maximum 2 MB
    $file = $_FILES['photo'] ?? null;
    if (!$errors && $file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
        $type = $file['error'] === UPLOAD_ERR_OK ? mime_content_type($file['tmp_name']) : '';
        if (!isset($types[$type]) || $file['size'] > 2097152) {
            $errors[] = 'Picture must be JPG, PNG or GIF under 2 MB.';
        } else {
            $name = bin2hex(random_bytes(8)) . '.' . $types[$type];
            if (move_uploaded_file($file['tmp_name'], "uploads/$name")) $u['photo'] = $name;
        }
    }

    if (!$errors) {
        $data = [$u['first_name'], $u['last_name'], $u['sex'], $u['username'], $u['phone'],
                 $u['email'], $u['user_type'], $u['status'], $u['photo']];
        if ($id) {
            query("UPDATE users SET first_name=?,last_name=?,sex=?,username=?,phone=?,email=?,
                   user_type=?,status=?,photo=? WHERE id=?", [...$data, $id]);
            if ($pass !== '') query("UPDATE users SET password=? WHERE id=?",
                                    [password_hash($pass, PASSWORD_DEFAULT), $id]);
        } else {
            query("INSERT INTO users (first_name,last_name,sex,username,phone,email,user_type,status,photo,password)
                   VALUES (?,?,?,?,?,?,?,?,?,?)", [...$data, password_hash($pass, PASSWORD_DEFAULT)]);
        }
        redirect($isAdmin ? 'users.php' : ($id ? 'dashboard.php' : 'login.php?registered=1'));
    }
}

// Helper to print a drop-down list
function options($list, $selected) {
    foreach ($list as $v) echo '<option' . ($v === $selected ? ' selected' : '') . ">$v</option>";
}
include 'includes/header.php';
?>
<h2><?= $id ? 'Edit user' : 'User registration' ?></h2>
<?php foreach ($errors as $er): ?><p class="error"><?= e($er) ?></p><?php endforeach; ?>
<form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <label>ID <input value="<?= $id ?: 'Auto' ?>" readonly></label>
    <label>First name <input name="first_name" required value="<?= e($u['first_name']) ?>"></label>
    <label>Last name <input name="last_name" required value="<?= e($u['last_name']) ?>"></label>
    <label>Sex <select name="sex" required><?php options(['Male','Female'], $u['sex']); ?></select></label>
    <label>Username <input name="username" required pattern="\w{4,30}" value="<?= e($u['username']) ?>"></label>
    <label>Password <input type="password" name="password" minlength="6" <?= $id ? 'placeholder="Leave blank to keep"' : 'required' ?>></label>
    <label>Phone <input name="phone" required pattern="\+?[0-9]{7,15}" value="<?= e($u['phone']) ?>"></label>
    <label>Email <input type="email" name="email" required value="<?= e($u['email']) ?>"></label>
    <label>Profile picture <input type="file" name="photo" accept="image/*"></label>
    <label>User type <select name="user_type"><?php options($isAdmin ? ['user','admin'] : [$u['user_type'] ?: 'user'], $u['user_type']); ?></select></label>
    <label>Status <select name="status"><?php options($isAdmin ? ['active','not active'] : [$u['status'] ?: 'active'], $u['status']); ?></select></label>
    <button type="submit"><?= $id ? 'Save changes' : 'Submit' ?></button>
    <button type="reset">Reset</button>
</form>
<?php include 'includes/footer.php'; ?>
