<?php
include "../config.php";
include "sidebar.php";

$total_products = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) c FROM products WHERE store_id='$store_id'"))['c'];

$order_stats = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(DISTINCT o.id) total_orders,
            COALESCE(SUM(oi.quantity * p.price), 0) revenue
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     WHERE p.store_id = '$store_id'"));

$pending = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(DISTINCT o.id) c
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     WHERE p.store_id = '$store_id' AND o.status = 'Pending'"))['c'];

$recent = mysqli_query($conn,
    "SELECT o.id, o.status, o.total, o.address, u.name AS customer
     FROM orders o
     JOIN users u ON o.user_id = u.id
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     WHERE p.store_id = '$store_id'
     GROUP BY o.id
     ORDER BY o.id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard — <?php echo htmlspecialchars($store_name); ?></title>
    <link rel="stylesheet" href="seller.css">
</head>
<body>

<div class="main-content">

    <div class="topbar">
        <h1>👋 Welcome, <?php echo htmlspecialchars($store_name); ?></h1>
        <span><?php echo date('l, d M Y'); ?></span>
    </div>

    <div class="stats">
        <div class="stat">
            <div class="stat-info">
                <div class="lbl">Total Orders</div>
                <div class="val"><?php echo $order_stats['total_orders']; ?></div>
            </div>
            <div class="ico">📦</div>
        </div>
        <div class="stat orange">
            <div class="stat-info">
                <div class="lbl">Pending Orders</div>
                <div class="val"><?php echo $pending; ?></div>
            </div>
            <div class="ico">⏳</div>
        </div>
        <div class="stat blue">
            <div class="stat-info">
                <div class="lbl">Total Products</div>
                <div class="val"><?php echo $total_products; ?></div>
            </div>
            <div class="ico">🥦</div>
        </div>
    </div>

    <div class="grid2">

        <div class="box">
            <h2>📦 Recent Orders</h2>
            <?php if(mysqli_num_rows($recent) > 0){ ?>
            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Address</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
                <?php while($o = mysqli_fetch_assoc($recent)){ ?>
                <tr>
                    <td>#<?php echo $o['id']; ?></td>
                    <td><?php echo htmlspecialchars($o['customer']); ?></td>
                    <td><?php echo htmlspecialchars($o['address']); ?></td>
                    <td>Rs <?php echo number_format($o['total'], 2); ?></td>
                    <td><span class="badge <?php echo strtolower($o['status']); ?>"><?php echo $o['status']; ?></span></td>
                </tr>
                <?php } ?>
            </table>
            <a href="users.php" class="see-all">View all orders →</a>
            <?php } else { ?>
            <p class="empty">No orders yet.</p>
            <?php } ?>
        </div>

        <div class="box">
            <h2>⚡ Quick Actions</h2>
            <div class="qlinks">
                <a href="products.php"    class="qlink blue">📦 Manage Products</a>
                <a href="add_product.php" class="qlink orange">➕ Add Product</a>
                <a href="users.php"       class="qlink">👥 View Users</a>
            </div>
        </div>

    </div>

</div>
</body>
</html>