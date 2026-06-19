<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){ header("Location: cart.php"); exit(); }

$user_id = $_SESSION['user_id'];
$user    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));
$address = trim(($user['street_address'] ?? '') . ', ' . ($user['city'] ?? ''));

$total = 0;
$items = [];
foreach($_SESSION['cart'] as $id => $qty){
    $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id='$id'"));
    if($r){
        $qty = is_array($qty) && isset($qty['qty']) ? $qty['qty'] : $qty;
        $items[] = ['product' => $r, 'qty' => $qty];
        $total  += $r['price'] * $qty;
    }
}

if(isset($_POST['place_order'])){
    $safe_addr = mysqli_real_escape_string($conn, $address);
    mysqli_query($conn, "INSERT INTO orders(user_id,total,address,status) VALUES('$user_id','$total','$safe_addr','Pending')");
    $order_id = mysqli_insert_id($conn);
    foreach($items as $item){
        $pid = $item['product']['id'];
        $q   = $item['qty'];
        mysqli_query($conn, "INSERT INTO order_items(order_id,product_id,quantity) VALUES('$order_id','$pid','$q')");
    }
    unset($_SESSION['cart']);
    $order_success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout — FoodHouse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="checkout-page">

<?php if(isset($order_success)){ ?>

    <div class="success-box">
        <span class="success-icon">✅</span>
        <h2>Order Placed!</h2>
        <p>
            Thank you, <strong><?php echo htmlspecialchars($user['name']); ?></strong>!
            Your order has been confirmed and will be delivered to
            <strong><?php echo htmlspecialchars($address); ?></strong>.
        </p>
        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
            <a href="my_orders.php" class="btn">📦 View My Orders</a>
            <a href="index.php"
               style="display:inline-flex; align-items:center; gap:6px;
                      background:#e8f5ee; color:#0f4d25; padding:12px 24px;
                      border-radius:50px; font-weight:700; font-size:14px;
                      font-family:Arial,sans-serif; border:1px solid #b6d9c2;">
                ← Back to Home
            </a>
        </div>
    </div>

<?php } else { ?>

    <h2>Checkout</h2>

    <!-- Delivery Address -->
    <div class="checkout-card">
        <h3>📍 Delivery Address</h3>
        <div class="address-display">
            <span style="font-size:22px; flex-shrink:0;">📍</span>
            <div>
                <strong style="font-size:15px; display:block; margin-bottom:4px;">
                    <?php echo htmlspecialchars($user['name']); ?>
                </strong>
                <span style="color:#3d6b4a;">
                    <?php echo htmlspecialchars($address); ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="checkout-card">
        <h3>🛒 Order Summary</h3>
        <?php foreach($items as $item){
            $p = $item['product'];
        ?>
        <div class="order-line">
            <span>
                <?php echo htmlspecialchars($p['name']); ?>
                <span style="color:#94a3b8; font-size:12px;">× <?php echo $item['qty']; ?></span>
            </span>
            <span style="font-weight:600; color:#1c2b1e;">
                Rs <?php echo number_format($p['price'] * $item['qty'], 2); ?>
            </span>
        </div>
        <?php } ?>
        <div class="order-total-line">
            <span>Total</span>
            <span>Rs <?php echo number_format($total, 2); ?></span>
        </div>
    </div>

    <!-- Place Order -->
    <form method="POST">
        <button name="place_order" class="checkout-btn">
            ✅ Place Order &mdash; Rs <?php echo number_format($total, 2); ?>
        </button>
    </form>

    <a href="cart.php"
       style="display:block; text-align:center; margin-top:14px;
              font-size:13px; color:#6b7c6e; font-family:Arial,sans-serif;">
        ← Back to Cart
    </a>

<?php } ?>
</div>

<footer>
    <p>© 2026 <span>FoodHouse</span>. All rights reserved.</p>
</footer>

</body>
</html>