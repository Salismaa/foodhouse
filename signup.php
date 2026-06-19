<?php
include "config.php";

$error = "";

if(isset($_POST['signup'])){

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $city     = trim($_POST['city']);
    $street   = trim($_POST['street_address']);

    // Name: letters, spaces, hyphens, apostrophes only — no numbers
    if(!preg_match('/^[a-zA-Z\s\-\']{2,}$/', $name)){
        $error = "Name must contain letters only — no numbers or symbols.";

    // Email: must pass format check AND local part must contain at least one letter
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Please enter a valid email address.";

    } elseif(!preg_match('/[a-zA-Z]/', explode('@', $email)[0])){
        $error = "Email address must contain letters, not just numbers.";

    // Password
    } elseif(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)){
        $error = "Password must be at least 8 characters and include an uppercase letter, a lowercase letter, a number, and a special character.";

    // City
    } elseif(!preg_match('/^[a-zA-Z\s\-]{2,}$/', $city)){
        $error = "Please enter a valid city name (letters only, at least 2 characters).";

    // Street
    } elseif(!preg_match('/\d/', $street) || strlen($street) < 5){
        $error = "Please enter a valid street address including a house/building number (e.g. 45 Main Street).";

    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if(mysqli_stmt_num_rows($check) > 0){
            $error = "This email is already registered. <a href='login.php'>Login instead?</a>";
        } else {
            $sql = "INSERT INTO users (name,email,password,city,street_address,role)
                    VALUES ('$name','$email','$password','$city','$street','user')";
            mysqli_query($conn, $sql);
            header("Location: login.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Signup</title>
<link rel="stylesheet" href="style.css">

<style>
    .error-msg {
        color: red;
        font-size: 13px;
        margin: 6px 0 4px;
        text-align: left;
    }
    .error-msg a { color: #16a34a; }

    input.input-error { border-color: red; }
    input.input-ok    { border-color: #16a34a; }

    .input-hint {
        font-size: 11px;
        color: #888;
        text-align: left;
        margin-top: -6px;
        margin-bottom: 6px;
    }
    .section-label {
        text-align: left;
        font-size: 14px;
        font-weight: bold;
        margin: 14px 0 6px;
        color: #333;
    }

    /* ── password wrapper ── */
    .pw-wrap {
        position: relative;
        width: 100%;
        margin: 10px 0 0;
    }
    .pw-wrap input {
        width: 100%;
        padding-right: 42px;
        margin: 0;
    }
    .pw-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        font-size: 16px;
        color: #888;
        padding: 0;
        line-height: 1;
    }
    .pw-toggle:hover { color: #333; }

    /* ── strength bar ── */
    .strength-wrap { margin: 8px 0 4px; }
    .strength-track {
        height: 5px;
        background: #e5e7eb;
        border-radius: 99px;
        overflow: hidden;
        margin-bottom: 5px;
    }
    .strength-fill {
        height: 100%;
        border-radius: 99px;
        width: 0%;
        transition: width 0.3s ease, background 0.3s ease;
    }
    .strength-label {
        font-size: 11px;
        font-weight: 600;
        color: #888;
    }

    /* ── checklist ── */
    .pw-rules {
        list-style: none;
        padding: 0;
        margin: 6px 0 10px;
        text-align: left;
    }
    .pw-rules li {
        font-size: 12px;
        color: #999;
        padding: 2px 0;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: color 0.2s;
    }
    .pw-rules li.met { color: #16a34a; }
    .pw-rules li .rule-icon {
        font-size: 12px;
        width: 14px;
        text-align: center;
    }
</style>

</head>
<body>

<?php include "navbar.php"; ?>

<div class="form-container">

<h2>Create Account</h2>

<?php if($error): ?>
    <p class="error-msg"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST" onsubmit="return validateForm()">

    <!-- Full Name -->
    <input
        type="text"
        name="name"
        id="nameInput"
        placeholder="Full Name"
        required
        oninput="checkName(this)"
    >
    <p class="error-msg" id="nameError" style="display:none"></p>
    <p class="input-hint">e.g. John Doe (letters only, no numbers)</p>

    <!-- Email -->
    <input
        type="email"
        name="email"
        id="emailInput"
        placeholder="Email"
        required
        oninput="checkEmail(this)"
    >
    <p class="error-msg" id="emailError" style="display:none"></p>
    <p class="input-hint">e.g. yourname@example.com</p>

    <!-- Password -->
    <div class="pw-wrap">
        <input
            type="password"
            name="password"
            id="passwordInput"
            placeholder="Password"
            required
            oninput="checkPassword(this)"
        >
        <button type="button" class="pw-toggle" onclick="togglePassword()" title="Show/hide password">👁</button>
    </div>

    <div class="strength-wrap">
        <div class="strength-track">
            <div class="strength-fill" id="strengthFill"></div>
        </div>
        <span class="strength-label" id="strengthLabel"></span>
    </div>

    <ul class="pw-rules">
        <li id="rule-len">  <span class="rule-icon">✗</span> At least 8 characters</li>
        <li id="rule-upper"><span class="rule-icon">✗</span> One uppercase letter (A–Z)</li>
        <li id="rule-lower"><span class="rule-icon">✗</span> One lowercase letter (a–z)</li>
        <li id="rule-num">  <span class="rule-icon">✗</span> One number (0–9)</li>
        <li id="rule-spec"> <span class="rule-icon">✗</span> One special character (!@#$…)</li>
    </ul>

    <p class="error-msg" id="passwordError" style="display:none"></p>

    <p class="section-label">Your Location</p>

    <!-- City -->
    <input
        type="text"
        name="city"
        id="cityInput"
        placeholder="City"
        required
        oninput="checkCity(this)"
    >
    <p class="error-msg" id="cityError" style="display:none"></p>
    <p class="input-hint">e.g. Kathmandu</p>

    <!-- Street -->
    <input
        type="text"
        name="street_address"
        id="streetInput"
        placeholder="Street Address"
        required
        oninput="checkStreet(this)"
    >
    <p class="error-msg" id="streetError" style="display:none"></p>
    <p class="input-hint">e.g. 45 Main Street, Thamel</p>

    <button type="submit" name="signup" class="btn">Signup</button>

</form>

</div>

<script>
// ── helpers ───────────────────────────────────────────
function showError(input, errorEl, msg){
    input.classList.add('input-error');
    input.classList.remove('input-ok');
    errorEl.textContent = msg;
    errorEl.style.display = 'block';
}
function clearError(input, errorEl){
    input.classList.remove('input-error');
    input.classList.add('input-ok');
    errorEl.style.display = 'none';
}
function resetField(input, errorEl){
    input.classList.remove('input-error', 'input-ok');
    errorEl.style.display = 'none';
}

// ── toggle password visibility ────────────────────────
function togglePassword(){
    const input = document.getElementById('passwordInput');
    input.type = input.type === 'password' ? 'text' : 'password';
}

// ── name: letters, spaces, hyphens, apostrophes only ──
function checkName(input){
    const val     = input.value.trim();
    const errorEl = document.getElementById('nameError');
    const pattern = /^[a-zA-Z\s\-']{2,}$/;

    if(val === ''){ resetField(input, errorEl); return; }

    if(/\d/.test(val)){
        showError(input, errorEl, 'Name must not contain numbers.');
    } else if(!pattern.test(val)){
        showError(input, errorEl, 'Name can only contain letters, spaces, hyphens, or apostrophes.');
    } else {
        clearError(input, errorEl);
    }
}

// ── email: valid format + local part must have letters ─
function checkEmail(input){
    const val     = input.value.trim();
    const errorEl = document.getElementById('emailError');
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    if(val === ''){ resetField(input, errorEl); return; }

    if(!pattern.test(val)){
        showError(input, errorEl, 'Invalid email format (e.g. name@example.com)');
        return;
    }

    // Local part (before @) must contain at least one letter
    const localPart = val.split('@')[0];
    if(!/[a-zA-Z]/.test(localPart)){
        showError(input, errorEl, 'Email must contain letters, not just numbers (e.g. john123@example.com).');
    } else {
        clearError(input, errorEl);
    }
}

// ── password strength ─────────────────────────────────
function checkPassword(input){
    const val     = input.value;
    const errorEl = document.getElementById('passwordError');

    const rules = {
        len:   val.length >= 8,
        upper: /[A-Z]/.test(val),
        lower: /[a-z]/.test(val),
        num:   /\d/.test(val),
        spec:  /[\W_]/.test(val)
    };

    Object.entries(rules).forEach(([key, met]) => {
        const li   = document.getElementById('rule-' + key);
        const icon = li.querySelector('.rule-icon');
        li.classList.toggle('met', met);
        icon.textContent = met ? '✓' : '✗';
    });

    const score  = Object.values(rules).filter(Boolean).length;
    const fill   = document.getElementById('strengthFill');
    const label  = document.getElementById('strengthLabel');
    const levels = [
        { pct: '0%',   color: '#e5e7eb', text: '' },
        { pct: '20%',  color: '#ef4444', text: 'Very Weak' },
        { pct: '40%',  color: '#f97316', text: 'Weak' },
        { pct: '60%',  color: '#eab308', text: 'Fair' },
        { pct: '80%',  color: '#84cc16', text: 'Strong' },
        { pct: '100%', color: '#16a34a', text: 'Very Strong' },
    ];

    fill.style.width      = levels[score].pct;
    fill.style.background = levels[score].color;
    label.textContent     = val.length ? levels[score].text : '';
    label.style.color     = levels[score].color;

    if(val === ''){ resetField(input, errorEl); return; }
    Object.values(rules).every(Boolean)
        ? clearError(input, errorEl)
        : showError(input, errorEl, 'Password does not meet all requirements below.');
}

// ── city ──────────────────────────────────────────────
function checkCity(input){
    const val     = input.value.trim();
    const errorEl = document.getElementById('cityError');
    const pattern = /^[a-zA-Z\s\-]{2,}$/;
    if(val === ''){ resetField(input, errorEl); return; }
    pattern.test(val)
        ? clearError(input, errorEl)
        : showError(input, errorEl, 'City must contain letters only (min 2 characters).');
}

// ── street ────────────────────────────────────────────
function checkStreet(input){
    const val     = input.value.trim();
    const errorEl = document.getElementById('streetError');
    if(val === ''){ resetField(input, errorEl); return; }

    if(!/\d/.test(val)){
        showError(input, errorEl, 'Must include a house/building number (e.g. 45 Main Street).');
    } else if(val.length < 5){
        showError(input, errorEl, 'Street address is too short.');
    } else {
        clearError(input, errorEl);
    }
}

// ── final submit check ────────────────────────────────
function validateForm(){
    const nameInput     = document.getElementById('nameInput');
    const emailInput    = document.getElementById('emailInput');
    const passwordInput = document.getElementById('passwordInput');
    const cityInput     = document.getElementById('cityInput');
    const streetInput   = document.getElementById('streetInput');

    const namePattern  = /^[a-zA-Z\s\-']{2,}$/;
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const cityPattern  = /^[a-zA-Z\s\-]{2,}$/;
    const pwPattern    = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
    const street       = streetInput.value.trim();
    const nameVal      = nameInput.value.trim();
    const emailVal     = emailInput.value.trim();
    let valid = true;

    // Name
    if(/\d/.test(nameVal) || !namePattern.test(nameVal)){
        showError(nameInput, document.getElementById('nameError'),
            /\d/.test(nameVal) ? 'Name must not contain numbers.' : 'Name can only contain letters, spaces, hyphens, or apostrophes.');
        if(valid) nameInput.focus();
        valid = false;
    }

    // Email
    const localPart = emailVal.split('@')[0];
    if(!emailPattern.test(emailVal)){
        showError(emailInput, document.getElementById('emailError'), 'Please enter a valid email address.');
        if(valid) emailInput.focus();
        valid = false;
    } else if(!/[a-zA-Z]/.test(localPart)){
        showError(emailInput, document.getElementById('emailError'), 'Email must contain letters, not just numbers.');
        if(valid) emailInput.focus();
        valid = false;
    }

    // Password
    if(!pwPattern.test(passwordInput.value)){
        showError(passwordInput, document.getElementById('passwordError'), 'Password does not meet all the requirements.');
        if(valid) passwordInput.focus();
        valid = false;
    }

    // City
    if(!cityPattern.test(cityInput.value.trim())){
        showError(cityInput, document.getElementById('cityError'), 'City must contain letters only (min 2 characters).');
        if(valid) cityInput.focus();
        valid = false;
    }

    // Street
    if(!/\d/.test(street) || street.length < 5){
        showError(streetInput, document.getElementById('streetError'),
            street.length < 5 ? 'Street address is too short.' : 'Must include a house/building number.');
        if(valid) streetInput.focus();
        valid = false;
    }

    return valid;
}
</script>

</body>
</html>