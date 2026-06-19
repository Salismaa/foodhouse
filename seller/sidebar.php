<?php
if(session_status() === PHP_SESSION_NONE) session_start();

if(!isset($_SESSION['seller_id'])){
    header("Location: login.php"); exit();
}

$sid        = (int)$_SESSION['seller_id'];
$store_data = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM stores WHERE id='$sid'"));

$store_id   = $store_data['id']         ?? 0;
$store_name = $store_data['store_name'] ?? 'My Store';
$current    = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sb-logo">
        <span>🏪 FoodHouse</span>
        <small><?php echo htmlspecialchars($store_name); ?></small>
    </div>
    <ul>
        <li><a href="dashboard.php"
            class="<?php echo $current == 'dashboard.php' ? 'active' : ''; ?>">
            📊 Dashboard</a></li>
        <li><a href="orders.php"
            class="<?php echo $current == 'orders.php' ? 'active' : ''; ?>">
            📦 Orders</a></li>
        <li><a href="products.php"
            class="<?php echo in_array($current, ['products.php','add_product.php','manage_product.php']) ? 'active' : ''; ?>">
            🥦 Products</a></li>
        <li><a href="users.php"
            class="<?php echo $current == 'users.php' ? 'active' : ''; ?>">
            👥 Users</a></li>
        <li><a href="create_store.php"
            class="<?php echo $current == 'create_store.php' ? 'active' : ''; ?>">
            🏪 Store Settings</a></li>
    </ul>
    <div class="sb-logout">
        <a href="../logout.php">🚪 Logout</a>
    </div>
</div>