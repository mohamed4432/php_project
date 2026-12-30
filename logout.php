<?php
// Destroy the session and its cookie
require 'config/db.php';
$_SESSION = [];
setcookie(session_name(), '', time() - 3600, '/');
setcookie('last_login', '', time() - 3600, '/');
session_destroy();
redirect('login.php');
