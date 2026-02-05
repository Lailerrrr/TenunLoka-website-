<?php
session_start();

if (isset($_GET['id'])) {
    $pid = (int)$_GET['id'];
    if (isset($_SESSION['cart'][$pid])) {
        unset($_SESSION['cart'][$pid]);
    }
}

header("Location: cart.php");
exit;
?>
