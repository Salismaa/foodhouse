<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$id = $_SESSION['user_id'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>
<title>My Profile</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<?php include "navbar.php"; ?>

<div class="form-container">

<h2>My Profile</h2>

<p><b>Name:</b> <?php echo $user['name']; ?></p>

<p><b>Email:</b> <?php echo $user['email']; ?></p>

<p><b>City:</b> <?php echo $user['city']; ?></p>

<p><b>Address:</b> <?php echo $user['street_address']; ?></p>

</div>

</body>
</html>