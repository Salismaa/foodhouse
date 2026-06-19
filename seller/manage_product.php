<?php
include "../config.php";
include "sidebar.php";

$success = "";
$product = null;

if(isset($_GET['id'])){
    $pid     = (int)$_GET['id'];
    $product = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM products WHERE id='$pid' AND store_id='$store_id'"));
    if(!$product){ echo "Product not found."; exit(); }
}

if(isset($_POST['update'])){
    $pid   = (int)$_POST['product_id'];
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);

    mysqli_query($conn,
        "UPDATE products SET name='$name', price='$price', image='$image'
         WHERE id='$pid' AND store_id='$store_id'");

    $success = "Product updated!";
    $product = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT * FROM products WHERE id='$pid' AND store_id='$store_id'"));
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product — <?php echo htmlspecialchars($store_name); ?></title>
    <link rel="stylesheet" href="seller.css">
</head>
<body>

<div class="main-content">

    <div class="pg-head">
        <h1>✏️ Edit Product</h1>
    </div>

    <?php if(!$product){ ?>

    <div class="box">
        <h2>Select a product to edit:</h2>
        <?php $all = mysqli_query($conn,
            "SELECT * FROM products WHERE store_id='$store_id' ORDER BY name ASC");
        if(mysqli_num_rows($all) > 0){ ?>
        <table>
            <tr><th>Name</th><th>Price</th><th>Action</th></tr>
            <?php while($p = mysqli_fetch_assoc($all)){ ?>
            <tr>
                <td><?php echo htmlspecialchars($p['name']); ?></td>
                <td>Rs <?php echo number_format($p['price'], 2); ?></td>
                <td><a href="manage_product.php?id=<?php echo $p['id']; ?>" class="btn-blue">✏️ Edit</a></td>
            </tr>
            <?php } ?>
        </table>
        <?php } else { echo "<p class='empty'>No products yet.</p>"; } ?>
    </div>

    <?php } else { ?>

    <?php if($success){ echo "<div class='alert-success'>✅ $success</div>"; } ?>

    <div class="box">
        <form method="POST">
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name"
                       value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Price (Rs)</label>
                <input type="number" name="price"
                       value="<?php echo $product['price']; ?>" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Image Path</label>
                <input type="text" name="image" id="imgPath"
                       value="<?php echo htmlspecialchars($product['image']); ?>"
                       oninput="updatePreview(this.value)" required>
                <img id="imgPreview" class="preview-img"
                     src="../<?php echo htmlspecialchars($product['image']); ?>"
                     style="display:block;"
                     onerror="this.style.display='none'">
            </div>

            <button type="submit" name="update" class="btn-full">💾 Save Changes</button>
        </form>
        <a href="products.php" class="back-link">← Back to Products</a>
    </div>

    <?php } ?>

</div>

<script>
function updatePreview(path){
    var img = document.getElementById('imgPreview');
    img.src = '../' + path;
    img.style.display = 'block';
}
</script>

</body>
</html>