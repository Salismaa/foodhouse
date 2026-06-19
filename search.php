<?php
include "config.php";

$search = "";

if(isset($_GET['search'])){
$search = $_GET['search'];
}

$sql = "SELECT * FROM products WHERE name LIKE '%$search%'";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>

<head>
<title>Search</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<h2 class="page-title">Search Results</h2>

<div class="products">

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

?>

<div class="product-card">

<img src="<?php echo $row['image']; ?>">

<h3><?php echo $row['name']; ?></h3>

<p>Rs <?php echo $row['price']; ?></p>

<a href="addToCart.php?id=<?php echo $row['id']; ?>" class="add-btn">
Add to Cart
</a>

</div>

<?php
}

}else{

echo "<p style='text-align:center;'>No products found</p>";

}
?>

</div>

</body>
</html>