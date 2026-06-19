<?php
session_start();
include "config.php";
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
$uid = $_SESSION['user_id'];

$orders = mysqli_query($conn,
    "SELECT o.id, o.total, o.address, o.status,
            GROUP_CONCAT(p.name, ' x', oi.quantity SEPARATOR ', ') AS items
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     WHERE o.user_id = '$uid'
     GROUP BY o.id
     ORDER BY o.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders — FoodHouse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="orders-page">

    <h1>📦 My Orders</h1>

    <?php if(mysqli_num_rows($orders) > 0){ ?>

    <?php while($o = mysqli_fetch_assoc($orders)){
        $statusClass = strtolower($o['status']);
    ?>
    <div class="order-card status-<?php echo $statusClass; ?>">
        <div class="order-top">
            <span class="order-id">Order #<?php echo $o['id']; ?></span>
            <span class="badge <?php echo $statusClass; ?>"><?php echo $o['status']; ?></span>
        </div>
        <div class="order-items-text">
            🛒 <?php echo htmlspecialchars($o['items']); ?>
        </div>
        <div class="order-bottom">
            <span class="order-address">📍 <?php echo htmlspecialchars($o['address']); ?></span>
            <span class="order-total">Rs <?php echo number_format($o['total'], 2); ?></span>
        </div>
    </div>
    <?php } ?>

    <?php } else { ?>
    <div style="text-align:center;padding:80px 20px;background:white;border-radius:14px;border:1px solid #dde8df;">
        <div style="font-size:60px;margin-bottom:18px;">📭</div>
        <h3 style="font-family:'Playfair Display',serif;font-size:24px;margin-bottom:10px;">No orders yet</h3>
        <p style="color:#6b7c6e;margin-bottom:28px;">You haven't placed any orders. Start shopping!</p>
        <a href="stores.php" class="btn">🏪 Browse Stores</a>
    </div>
    <?php } ?>

</div>

<footer>
    <p>© 2026 <span>FoodHouse</span>. All rights reserved.</p>
</footer>

</body>
</html>