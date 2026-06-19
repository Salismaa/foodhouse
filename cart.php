<?php
include "config.php";
?>

<!DOCTYPE html>
<html>

<head>
<title>Your Cart</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<div class="cart-container">

<h2>Your Cart</h2>

<?php

$total = 0;

if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0){

foreach($_SESSION['cart'] as $id => $qty){

    // ── FIX: skip any empty or non-numeric id ──
    if(empty($id) || !is_numeric($id)) continue;

    $id  = intval($id);
    $qty = intval($qty);

    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");

    // ── FIX: skip if product not found ──
    if(!$result || mysqli_num_rows($result) == 0) continue;

    $product = mysqli_fetch_assoc($result);

    $subtotal = $product['price'] * $qty;
    $total += $subtotal;

?>

<div class="cart-item">

<img src="<?php echo $product['image']; ?>">

<div class="cart-info">

<h3><?php echo $product['name']; ?></h3>

<p>Price: $<?php echo $product['price']; ?></p>

<div class="qty-control">

<a class="qty-btn" href="updateCart.php?action=decrease&id=<?php echo $id; ?>">−</a>

<span class="qty-number"><?php echo $qty; ?></span>

<a class="qty-btn" href="updateCart.php?action=increase&id=<?php echo $id; ?>">+</a>

</div>

<p>Subtotal: $<?php echo $subtotal; ?></p>

<a class="remove-btn" href="removeCart.php?id=<?php echo $id; ?>">
Remove
</a>

</div>

</div>

<?php

}

?>

<h3 class="cart-total">Total: $<?php echo $total; ?></h3>

<a href="checkout.php">
<button class="checkout-btn">Checkout</button>
</a>

<?php
}else{
echo "<p>Your cart is empty</p>";
}
?>

</div>

</body>
</html>