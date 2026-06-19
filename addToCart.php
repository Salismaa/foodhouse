<?php
include "config.php";

// FIX: validate id before doing anything
$id = intval($_GET['id'] ?? 0);

if($id <= 0){
    header("Location: index.php");
    exit();
}

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_SESSION['cart'][$id])){
    $_SESSION['cart'][$id] += 1;
}else{
    $_SESSION['cart'][$id] = 1;
}

header("Location: cart.php");
exit();
?>