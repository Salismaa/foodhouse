<?php
include "../config.php";
include "sidebar.php";

if(isset($_POST['update_status'])){
    $oid = (int)$_POST['order_id'];
    $st  = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE orders SET status='$st' WHERE id='$oid'");
}

$orders = mysqli_query($conn,
    "SELECT o.id, o.status, o.total, o.address,
            u.name AS customer, u.email,
            GROUP_CONCAT(p.name, ' x', oi.quantity SEPARATOR ', ') AS items
     FROM orders o
     JOIN users u ON o.user_id = u.id
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     WHERE p.store_id = '$store_id'
     GROUP BY o.id
     ORDER BY o.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Users & Orders — <?php echo htmlspecialchars($store_name); ?></title>
    <link rel="stylesheet" href="seller.css">
</head>
<body>

<div class="main-content">

    <div class="pg-head">
        <h1>👥 Users & Orders</h1>
        <span><?php echo mysqli_num_rows($orders); ?> total orders</span>
    </div>

    <div class="box">
        <?php if(mysqli_num_rows($orders) > 0){ ?>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Address</th>
                <th>Total</th>
                <th>Status</th>
                <th>Update</th>
            </tr>
            <?php while($o = mysqli_fetch_assoc($orders)){ ?>
            <tr>
                <td><b>#<?php echo $o['id']; ?></b></td>
                <td>
                    <span class="avatar"><?php echo strtoupper(substr($o['customer'], 0, 1)); ?></span>
                    <?php echo htmlspecialchars($o['customer']); ?><br>
                    <small style="color:#9ca3af;"><?php echo htmlspecialchars($o['email']); ?></small>
                </td>
                <td class="items-txt"><?php echo htmlspecialchars($o['items']); ?></td>
                <td><?php echo htmlspecialchars($o['address']); ?></td>
                <td><b>Rs <?php echo number_format($o['total'], 2); ?></b></td>
                <td><span class="badge <?php echo strtolower($o['status']); ?>"><?php echo $o['status']; ?></span></td>
                <td>
                    <form method="POST" style="display:flex; align-items:center; gap:5px;">
                        <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                        <select name="status" class="status-select">
                            <option value="Pending"   <?php if($o['status']=='Pending')   echo 'selected'; ?>>Pending</option>
                            <option value="Delivered" <?php if($o['status']=='Delivered') echo 'selected'; ?>>Delivered</option>
                            <option value="Cancelled" <?php if($o['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
                        </select>
                        <button type="submit" name="update_status" class="btn-small">Save</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>
        <?php } else { ?>
        <p class="empty">No orders yet for your store.</p>
        <?php } ?>
    </div>

</div>
</body>
</html>