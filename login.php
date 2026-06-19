<?php
include "config.php";

$error      = "";
$active_tab = isset($_POST['login_type']) ? $_POST['login_type'] : 'customer';

if(isset($_POST['login'])){

    $email      = trim($_POST['email']);
    $password   = $_POST['password'];

    // Email format validation
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Please enter a valid email address.";

    } elseif(!preg_match('/[a-zA-Z]/', explode('@', $email)[0])){
        $error = "Email must contain letters, not just numbers.";

    } else {

        $sql    = "SELECT * FROM users WHERE email='$email' AND password='$password'";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0){

            $user = mysqli_fetch_assoc($result);
            $role = $user['role'];

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['user']    = $user['name'];
            $_SESSION['role']    = $role;

            if($role === 'admin'){
                header("Location: admin/dashboard.php");
                exit();
            } else {
                header("Location: index.php");
                exit();
            }

        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login — FoodHouse</title>
<link rel="stylesheet" href="style.css">

<style>
    .login-wrapper {
        min-height: calc(100vh - 70px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 16px;
        background: #f5f5f5;
    }

    .login-card {
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 4px 24px rgba(0,0,0,0.10);
        width: 100%;
        max-width: 420px;
        overflow: hidden;
    }

    /* ── tabs ── */
    .login-tabs {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .login-tab {
        padding: 18px 10px;
        text-align: center;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        border: none;
        background: #f3f4f6;
        color: #6b7280;
        transition: background 0.2s, color 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-family: Arial, sans-serif;
        text-decoration: none;
    }

    .login-tab.active-customer {
        background: #fff;
        color: #16a34a;
        border-bottom: 3px solid #16a34a;
    }

    .login-tab.active-seller {
        background: #fff;
        color: #d97706;
        border-bottom: 3px solid #d97706;
    }

    .login-tab:hover:not(.active-customer):not(.active-seller) {
        background: #e9eaec;
        color: #374151;
    }

    /* ── form body ── */
    .login-body {
        padding: 32px 32px 28px;
    }

    .login-body h2 {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 4px;
        color: #111;
    }

    .login-subtitle {
        font-size: 13px;
        color: #6b7280;
        margin-bottom: 24px;
    }

    /* ── inputs ── */
    .field-wrap { margin-bottom: 14px; }

    .field-wrap label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .field-wrap input {
        width: 100%;
        padding: 11px 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s;
        box-sizing: border-box;
    }

    .field-wrap input:focus      { border-color: #16a34a; }
    .field-wrap input.input-error { border-color: #ef4444; }
    .field-wrap input.input-ok    { border-color: #16a34a; }

    /* ── password wrap ── */
    .pw-wrap { position: relative; }
    .pw-wrap input { padding-right: 42px; }
    .pw-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        font-size: 15px;
        color: #9ca3af;
        padding: 0;
    }
    .pw-toggle:hover { color: #374151; }

    /* ── errors ── */
    .error-msg {
        color: #ef4444;
        font-size: 12px;
        margin-top: 4px;
        display: none;
    }
    .global-error {
        background: #fee2e2;
        border: 1px solid #fca5a5;
        color: #b91c1c;
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .input-hint {
        font-size: 11px;
        color: #9ca3af;
        margin-top: 3px;
    }

    /* ── submit ── */
    .login-btn {
        width: 100%;
        padding: 13px;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        margin-top: 8px;
        transition: background 0.2s, transform 0.1s;
        color: #fff;
        background: #16a34a;
    }
    .login-btn:hover  { background: #15803d; }
    .login-btn:active { transform: scale(0.98); }

    /* ── footer ── */
    .login-footer {
        text-align: center;
        padding: 0 32px 24px;
        font-size: 13px;
        color: #6b7280;
    }
    .login-footer a {
        color: #16a34a;
        text-decoration: none;
        font-weight: 600;
    }
    .login-footer a:hover { text-decoration: underline; }

    .divider {
        border: none;
        border-top: 1px solid #f3f4f6;
        margin: 0 0 16px;
    }
</style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="login-wrapper">
<div class="login-card">

    <!-- Tabs: Customer stays on this page, Seller links to seller/login.php -->
    <div class="login-tabs">
        <button type="button" class="login-tab active-customer">
            🛒 Customer
        </button>
        <a href="seller/login.php" class="login-tab">
            🏪 Seller
        </a>
    </div>

    <div class="login-body">

        <h2>Welcome Back</h2>
        <p class="login-subtitle">Sign in to your FoodHouse account.</p>

        <?php if($error): ?>
            <div class="global-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" onsubmit="return validateForm()">
            <input type="hidden" name="login_type" value="customer">

            <div class="field-wrap">
                <label for="emailInput">Email</label>
                <input
                    type="email"
                    name="email"
                    id="emailInput"
                    placeholder="yourname@example.com"
                    required
                    oninput="checkEmail(this)"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                >
                <p class="error-msg" id="emailError"></p>
                <p class="input-hint">Must contain letters (e.g. john@example.com)</p>
            </div>

            <div class="field-wrap">
                <label for="passwordInput">Password</label>
                <div class="pw-wrap">
                    <input
                        type="password"
                        name="password"
                        id="passwordInput"
                        placeholder="Enter your password"
                        required
                    >
                    <button type="button" class="pw-toggle" onclick="togglePassword()">👁</button>
                </div>
                <p class="error-msg" id="passwordError"></p>
            </div>

            <button type="submit" name="login" class="login-btn">Login</button>
        </form>

    </div>

    <hr class="divider">
    <div class="login-footer">
        Don't have an account? <a href="signup.php">Sign up</a>
    </div>

</div>
</div>

<script>
function togglePassword(){
    const input = document.getElementById('passwordInput');
    input.type  = input.type === 'password' ? 'text' : 'password';
}

function showError(input, errorEl, msg){
    input.classList.add('input-error');
    input.classList.remove('input-ok');
    errorEl.textContent   = msg;
    errorEl.style.display = 'block';
}

function clearError(input, errorEl){
    input.classList.remove('input-error');
    input.classList.add('input-ok');
    errorEl.style.display = 'none';
}

function checkEmail(input){
    const val     = input.value.trim();
    const errorEl = document.getElementById('emailError');
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    if(val === ''){ input.classList.remove('input-error','input-ok'); errorEl.style.display='none'; return; }

    if(!pattern.test(val)){
        showError(input, errorEl, 'Invalid email format (e.g. name@example.com)');
        return;
    }
    const local = val.split('@')[0];
    if(!/[a-zA-Z]/.test(local)){
        showError(input, errorEl, 'Email must contain letters, not just numbers.');
    } else {
        clearError(input, errorEl);
    }
}

function validateForm(){
    const emailInput = document.getElementById('emailInput');
    const pwInput    = document.getElementById('passwordInput');
    const emailErr   = document.getElementById('emailError');
    const pwErr      = document.getElementById('passwordError');
    const pattern    = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const emailVal   = emailInput.value.trim();
    const local      = emailVal.split('@')[0];
    let valid = true;

    if(!pattern.test(emailVal)){
        showError(emailInput, emailErr, 'Please enter a valid email address.');
        if(valid) emailInput.focus();
        valid = false;
    } else if(!/[a-zA-Z]/.test(local)){
        showError(emailInput, emailErr, 'Email must contain letters, not just numbers.');
        if(valid) emailInput.focus();
        valid = false;
    }

    if(pwInput.value.trim() === ''){
        showError(pwInput, pwErr, 'Please enter your password.');
        if(valid) pwInput.focus();
        valid = false;
    }

    return valid;
}
</script>

</body>
</html>