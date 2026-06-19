<?php
include "config.php";

$store_id = $_GET['id'];

$store = mysqli_query($conn,"SELECT * FROM stores WHERE id=$store_id");
$store_data = mysqli_fetch_assoc($store);

?>

<!DOCTYPE html>
<html>

<head>
<title><?php echo $store_data['store_name']; ?></title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<h1 class="page-title">
<?php echo $store_data['store_name']; ?>
</h1>

<div class="products">

<?php

$result = mysqli_query($conn,
"SELECT * FROM products WHERE store_id=$store_id");

while($row = mysqli_fetch_assoc($result)){

?>

<div class="product-card">

<img src="<?php echo $row['image']; ?>">

<h3><?php echo $row['name']; ?></h3>

<p>$<?php echo $row['price']; ?></p>

<a href="addToCart.php?id=<?php echo $row['id']; ?>">
<button class="add-btn">Add to Cart</button>
</a>

</div>

<?php } ?>

</div>

</body>
</html>