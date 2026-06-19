<?php
include "../config.php";
include "sidebar.php";

if(isset($_GET['delete'])){
    $pid = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id='$pid' AND store_id='$store_id'");
    header("Location: products.php"); exit();
}

$products = mysqli_query($conn,
    "SELECT * FROM products WHERE store_id='$store_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products — <?php echo htmlspecialchars($store_name); ?></title>
    <link rel="stylesheet" href="seller.css">
</head>
<body>

<div class="main-content">

    <div class="pg-head">
        <h1>📦 Products</h1>
        <a href="add_product.php" class="btn-green">➕ Add Product</a>
    </div>

    <div class="box">
        <?php if(mysqli_num_rows($products) > 0){ ?>
        <table>
            <tr>
                <th>Image</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
            <?php while($p = mysqli_fetch_assoc($products)){ ?>
            <tr>
                <td><img src="../<?php echo htmlspecialchars($p['image']); ?>"
                         class="prod-img"
                         onerror="this.src='https://placehold.co/54x54?text=?'"></td>
                <td><b><?php echo htmlspecialchars($p['name']); ?></b></td>
                <td>Rs <?php echo number_format($p['price'], 2); ?></td>
                <td>
                    <a href="manage_product.php?id=<?php echo $p['id']; ?>" class="btn-blue">✏️ Edit</a>
                    <a href="products.php?delete=<?php echo $p['id']; ?>"
                       class="btn-red"
                       onclick="return confirm('Delete this product?')">🗑️ Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
        <?php } else { ?>
        <p class="empty">No products yet. <a href="add_product.php" style="color:#16a34a;">Add your first →</a></p>
        <?php } ?>
    </div>

</div>
</body>
</html>