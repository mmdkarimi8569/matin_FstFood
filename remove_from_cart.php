<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);


session_start();
file_put_contents('debug_post.txt', var_export($_POST, true));
if (!isset($_POST['id'])) { echo "error"; exit; }
$id = intval($_POST['id']);
if (!isset($_SESSION['cart'][$id])) { echo "notfound"; exit; }

$_SESSION['cart'][$id]['qty']--;
if ($_SESSION['cart'][$id]['qty'] <= 0) {
    unset($_SESSION['cart'][$id]);
}
echo "ok";
exit;
