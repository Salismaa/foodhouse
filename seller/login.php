<?php
session_start();
include "../config.php";

/* Already logged in */
if(isset($_SESSION['seller_id']) || (isset($_SESSION['role']) && $_SESSION['role'] == 'seller')){
    header("Location: dashboard.php"); exit();
}

$error = "";

/* DFD 1.1 - Login: Verify Login Credentials against D3 Seller (stores table) */
if(isset($_POST['login'])){

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    /* Verify against stores table (D3 - Seller data store) */
    $result = mysqli_query($conn,
        "SELECT * FROM stores WHERE seller_email='$email' AND seller_password='$password'");

    if($result && mysqli_num_rows($result) == 1){

        $store = mysqli_fetch_assoc($result);
        $_SESSION['seller_id']   = $store['id'];
        $_SESSION['seller_name'] = $store['store_name'];
        $_SESSION['role']        = 'store_owner';

        /* Login Response — redirect to dashboard */
        header("Location: dashboard.php");
        exit();

    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Seller Login - FoodHouse</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        body { background: #f0fdf4; }

        .seller-login-wrap {
            width: 400px;
            margin: 80px auto;
            background: white;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.1);
            text-align: center;
        }

        .seller-login-wrap .brand {
            font-size: 26px;
            font-weight: bold;
            color: #16a34a;
            margin-bottom: 4px;
        }

        .seller-login-wrap .subtitle {
            color: #9ca3af;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .seller-login-wrap input {
            width: 100%;
            padding: 12px 14px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .seller-login-wrap input:focus {
            outline: none;
            border-color: #16a34a;
        }

        .seller-login-wrap button {
            width: 100%;
            padding: 13px;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .seller-login-wrap button:hover { background: #15803d; }

        .error { color: red; font-size: 13px; margin-bottom: 10px; }

        .back-link {
            display: block;
            margin-top: 20px;
            color: #16a34a;
            font-size: 13px;
            text-decoration: none;
        }

        .dfd-note {
            font-size: 11px;
            color: #d1d5db;
            margin-top: 24px;
        }
    </style>
</head>
<body>

<div class="seller-login-wrap">

    <div class="brand">🏪 FoodHouse</div>
    <div class="subtitle">Store Owner Portal</div>

    <h2 style="margin-bottom:20px; font-size:20px;">Sign In</h2>

    <?php if($error){ echo "<p class='error'>$error</p>"; } ?>

    <form method="POST">
        <input type="email"    name="email"    placeholder="Store Email"    required>
        <input type="password" name="password" placeholder="Store Password" required>
        <button type="submit" name="login">Login to Dashboard</button>
    </form>

    <a href="../login.php" class="back-link">← Back to main login</a>

    <div class="dfd-note">Process 1.1 — Login | Verifies against Seller data store</div>

</div>

</body>
</html>