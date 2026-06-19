<?php 
if(session_status() === PHP_SESSION_NONE){ 
session_start(); 
} 
?>

<nav class="navbar">

<div class="logo">
<a href="index.php">FoodHouse</a>
</div>

<ul class="nav-links">

<li><a href="index.php">Home</a></li>
<li><a href="stores.php">Stores</a></li>

<li>
<a href="cart.php">
Cart (
<?php

$count = 0;

if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])){

foreach($_SESSION['cart'] as $item){

/* if cart item is stored as number */
if(is_numeric($item)){
$count += $item;
}

/* if cart item is stored as array with qty */
elseif(is_array($item) && isset($item['qty'])){
$count += $item['qty'];
}

}

}

echo $count;

?>
)
</a>
</li>

<?php if(isset($_SESSION['user_id'])){ ?>

Hi <?php echo htmlspecialchars($_SESSION['name'] ?? $_SESSION['user_name'] ?? 'User'); ?>

<li><a href="profile.php">Profile</a></li>

<li><a href="logout.php">Logout</a></li>

<?php } else { ?>

<li><a href="login.php">Login</a></li>
<li><a href="signup.php" class="signup-btn">Signup</a></li>

<?php } ?>

</ul>

<form action="search.php" method="GET" class="search-bar">

<input type="text" name="search" placeholder="Search groceries..." required>

<button type="submit">Search</button>

</form>

</nav>