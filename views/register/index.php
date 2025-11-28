<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "amazon_global";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Database connection error: " . mysqli_connect_error());
}

$message = ""; // رسالة لعرضها للمستخدم

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $username  = $_POST['username'] ?? '';
    $email     = $_POST['email'] ?? '';
    $phone     = $_POST['phone'] ?? '';
    $password  = $_POST['password'] ?? '';

    // فحص إذا الإيميل موجود بالفعل
    $check = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $check);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $message = "❌ This email is already registered.";
    } else {
        // تشفير كلمة السر
        $hashed_pw = password_hash($password, PASSWORD_DEFAULT);

        // إدخال المستخدم في قاعدة البيانات
        $sql = "INSERT INTO users (username, email, password_hash, full_name, phone) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $username, $email, $hashed_pw, $full_name, $phone);

        if (mysqli_stmt_execute($stmt)) {
            $message = "✔ Account created successfully! You can now sign in.";
        } else {
            $message = "❌ An error occurred while creating your account.";
        }
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Amazon Registration</title>
<link rel="stylesheet" href="/AmazonProject/public/assets/css/register.css">
</head>
<body>

<div class="logo">
    <img src="/AmazonProject/public/assets/img/amazon-logo.png" alt="Amazon Logo" style="width: 100%;">
</div>

<div class="login-box">
    <h2>Create account</h2>

    <?php if (!empty($message)): ?>
        <p style="color: <?= strpos($message, '✔') === 0 ? 'green' : 'red' ?>; font-weight:bold;">
            <?= $message ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="full_name">Your name</label>
        <input type="text" id="full_name" name="full_name" required>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <label for="email">Enter mobile phone number or email</label>
        <input type="text" id="email" name="email" required>

        <label for="phone">Mobile number (optional)</label>
        <input type="text" id="phone" name="phone">

        <label for="password">Password (at least 6 characters)</label>
        <input type="password" id="password" name="password" required>

        <div>
            <i class="fa-solid fa-circle-info"></i>
            <p>Passwords must be at least 6 characters.</p>
        </div>

        <button class="btn" type="submit">Verify email</button>
    </form>

    <div class="sep"></div>

    <div class="login-account">
        <p class="new">Already a customer?</p>
        <a class="help-link" href="/AmazonProject/views/login/index.php?page=login">Sign in instead</a> 
    </div>

    <p class="terms">
        By creating an account, you agree to Amazon's
        <a class="help-link" href="#">Conditions of Use</a> 
        and 
        <a class="help-link" href="#">Privacy Notice</a>.
    </p>
</div>

</body>
</html>
