<?php
include "../config.php";
include "sidebar.php";

$success = "";
$error   = "";

if(isset($_POST['add_product'])){
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);

    if($name && $price && $image){
        $result = mysqli_query($conn,
            "INSERT INTO products(name, price, image, store_id)
             VALUES('$name', '$price', '$image', '$store_id')");

        if($result){
            $success = "Product '$name' added successfully!";
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product — <?php echo htmlspecialchars($store_name); ?></title>
    <link rel="stylesheet" href="seller.css">
</head>
<body>

<div class="main-content">

    <div class="pg-head">
        <h1>➕ Add Product</h1>
    </div>

    <?php if($success){ echo "<div class='alert-success'>✅ $success</div>"; } ?>
    <?php if($error){   echo "<div class='alert-error'>❌ $error</div>";     } ?>

    <div class="box">
        <form method="POST">

            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" placeholder="e.g. Fresh Tomatoes" required>
            </div>

            <div class="form-group">
                <label>Price (Rs)</label>
                <input type="number" name="price" placeholder="e.g. 120" step="0.01" min="0" required>
            </div>

            <div class="form-group">
                <label>Image Path</label>
                <input type="text" name="image"
                       placeholder="e.g. images/tomato.jpg"
                       oninput="previewImg(this.value)" required>
                <img id="imgPreview" class="preview-img" src="" alt="Preview"
                     onerror="this.style.display='none'">
            </div>

            <button type="submit" name="add_product" class="btn-full">Add Product</button>

        </form>
        <a href="products.php" class="back-link">← Back to Products</a>
    </div>

</div>

<script>
function previewImg(path){
    var img = document.getElementById('imgPreview');
    if(path){
        img.src = '../' + path;
        img.style.display = 'block';
    } else {
        img.style.display = 'none';
    }
}
</script>

</body>
</html>