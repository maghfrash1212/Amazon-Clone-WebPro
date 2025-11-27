<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon Checkout UI</title>
    <link rel="stylesheet" href="/AmazonProject/public/assets/css/header.css">
    <link rel="stylesheet" href="/AmazonProject/public/assets/css/checkout.css">
    <link rel="stylesheet" href="/AmazonProject/public/assets/css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/AmazonProject/views/header.php"; ?>

    <div class="container">

        <!-- Address Section -->
        <div class="section">
            <h2>1. Delivery Address</h2>

            <label for="name">Full name</label>
            <input class="inputcheck" type="text" id="name">

            <label for="address">Address</label>
            <input class="inputcheck" type="text" id="address" placeholder="Street address, city, etc.">

            <label for="phone">Phone number</label>
            <input class="inputcheck" type="text" id="phone">

        </div>

        <!-- Payment Section -->
        <div class="section">
            <h2>2. Payment Method</h2>

            <label for="card-number">Card number</label>
            <input class="inputcheck" type="text" id="card-number">

            <label for="expiry">Expiry date</label>
            <input class="inputcheck" type="text" id="expiry" placeholder="MM/YY">

            <label for="cvv">CVV</label>
            <input class="inputcheck" type="password" id="cvv">
        </div>

        <!-- Items Summary -->
        <div class="section">
            <h2>3. Review items</h2>

            <div class="item">
                <div class="item-info">
                    <p class="item-name">Sample Product Name</p>
                    <p class="item-price">$29.99</p>
                </div>
            </div>

            <div class="item">
                <div class="item-info">
                    <p class="item-name">Another Product Name</p>
                    <p class="item-price">$15.49</p>
                </div>
            </div>
        </div>

        <!-- Place Order -->
        <div class="place-order">
            <button class="order-btn">Place your order</button>
            <p class="terms">
                By placing your order, you agree to Amazon's 
                <a href="#">Conditions of Use</a> and 
                <a href="#">Privacy Notice</a>.
            </p>
        </div>

    </div>
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/AmazonProject/views/footer.php"; ?>
</body>
</html>
