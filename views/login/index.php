<?php
session_start();

$host = "localhost";
$user = "root";
$pass = "";
$db   = "amazon_global";

// الاتصال بقاعدة البيانات
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// التحقق من إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT user_id, username, email, password_hash, full_name 
            FROM users 
            WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password_hash'])) {
            // تخزين بيانات الجلسة
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];

            // إعادة التوجيه للصفحة الرئيسية
            header("Location: /AmazonProject/public/index.php"); 
            exit(); // مهم بعد header redirect
        } else {
            $message = "❌ Incorrect password";
        }
    } else {
        $message = "❌ No account found with this email";
    }
}

mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Amazon Login UI</title>
<link rel="stylesheet" href="/AmazonProject/public/assets/css/login.css">
</head>
<body>

<div class="logo">
    <img src="/AmazonProject/public/assets/img/amazon-logo.png" alt="Amazon Logo" style="width: 100%;">
</div>

<div class="login-box">
    <h2>Sign in or create account</h2>

    <?php if (!empty($message)): ?>
        <p style="color: <?= strpos($message, '✅') === 0 ? 'green' : 'red' ?>; font-weight:bold;">
            <?= $message ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="email">Enter mobile phone number or email</label>
        <input type="text" id="email" name="email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button class="btn" type="submit">Continue</button>
    </form>

    <p class="terms">
        By continuing, you agree to Amazon's
        <a class="help-link" href="#">Conditions of Use</a> 
        and 
        <a class="help-link" href="#">Privacy Notice</a>.
    </p>

    <a class="help-link" href="#">Need help?</a>

    <div class="sep"></div>

    <div class="create-account">
        <p class="new">New here?</p>
        <a class="help-link" href="/AmazonProject/views/register/index.php?page=login">Create an account</a> 
    </div>
</div>

</body>
</html>
