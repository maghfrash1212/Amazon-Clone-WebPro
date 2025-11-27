<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="logo"><img src="./amazon-logo.png" alt="" style="width: 100%;"></div>

    <div class="login-box">
        <h2>Create account</h2>

        <label for="email">Enter mobile phone number or email</label>
        <input type="text" id="email">

        <label for="name">Your name</label>
        <input type="text" id="name">

        <label for="pass">Password (at least 6 characters)</label>
        <input type="password" id="pass">

        <div>
            <i class="fa-solid fa-circle-info"></i>
            <p>Passwords must be at least 6 characters.</p>
        </div>

        <label for="pass">Re-enter password</label>
        <input type="password" id="pass">

        <button class="btn">Verify email</button>

        <div class="sep"></div>

        <div class="login-account">
            <p class="new">Already a customer?</p>
            <a class="help-link" href="#">Sign in instead</a> 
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