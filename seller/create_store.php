<?php
include "../config.php";
include "sidebar.php";

$success = "";
$error   = "";

if(isset($_POST['save_store'])){
    $store_name_new = mysqli_real_escape_string($conn, $_POST['store_name']);
    $description    = mysqli_real_escape_string($conn, $_POST['description']);

    /* Check if store already exists for this seller */
    $existing = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT id FROM stores WHERE id='$store_id'"));

    if($_FILES['image']['name']){
        $img     = $_FILES['image']['name'];
        $tmp     = $_FILES['image']['tmp_name'];
        $ext     = strtolower(pathinfo($img, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if(!in_array($ext, $allowed)){
            $error = "Only JPG, PNG or WEBP images are allowed.";
        } else {
            $new_name = 'store_' . $store_id . '_' . time() . '.' . $ext;
            move_uploaded_file($tmp, "../images/" . $new_name);

            if($existing){
                mysqli_query($conn,
                    "UPDATE stores SET store_name='$store_name_new',
                     description='$description', image='images/$new_name'
                     WHERE id='$store_id'");
            } else {
                $sid = (int)$_SESSION['seller_id'];
                mysqli_query($conn,
                    "INSERT INTO stores(store_name, description, image, seller_id)
                     VALUES('$store_name_new','$description','images/$new_name','$sid')");
            }
            $success = "Store saved successfully!";

            /* Reload updated store data */
            $store_data = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT * FROM stores WHERE id='$store_id'"));
            $store_name = $store_data['store_name'];
        }

    } else {
        /* No new image — just update name and description */
        if($existing){
            mysqli_query($conn,
                "UPDATE stores SET store_name='$store_name_new',
                 description='$description'
                 WHERE id='$store_id'");
            $success = "Store details updated!";

            $store_data = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT * FROM stores WHERE id='$store_id'"));
            $store_name = $store_data['store_name'];
        } else {
            $error = "Please upload a store image.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Store Settings — <?php echo htmlspecialchars($store_name); ?></title>
    <link rel="stylesheet" href="seller.css">
</head>
<body>

<div class="main-content">

    <div class="pg-head">
        <h1>🏪 Store Settings</h1>
    </div>

    <?php if($success){ echo "<div class='alert-success'>✅ $success</div>"; } ?>
    <?php if($error){   echo "<div class='alert-error'>❌ $error</div>";     } ?>

    <?php if(!empty($store_data['image'])){ ?>
    <div style="margin-bottom:20px;">
        <img src="../<?php echo htmlspecialchars($store_data['image']); ?>"
             style="width:100%; max-width:500px; height:200px; object-fit:cover; border-radius:12px;"
             onerror="this.style.display='none'">
    </div>
    <?php } ?>

    <div class="box">
        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Store Name</label>
                <input type="text" name="store_name"
                       value="<?php echo htmlspecialchars($store_data['store_name'] ?? ''); ?>"
                       placeholder="Your store name" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description"
                          placeholder="Describe your store..."><?php echo htmlspecialchars($store_data['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label>Store Image <?php echo !empty($store_data['image']) ? '(leave empty to keep current)' : ''; ?></label>
                <input type="file" name="image" accept="image/*"
                       <?php echo empty($store_data['image']) ? 'required' : ''; ?>>
            </div>

            <button type="submit" name="save_store" class="btn-full">💾 Save Store</button>

        </form>
    </div>

</div>
</body>
</html>