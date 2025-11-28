<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

$cart = $_SESSION['cart'] ?? [];

$total = 0;
foreach($cart as $item){
    if (!empty($item['selected'])) {
        $total += $item['price'] * $item['qty'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Shopping Cart - Amazon Style</title>
<link rel="stylesheet" href="/AmazonProject/public/assets/css/header.css" />
<link rel="stylesheet" href="/AmazonProject/public/assets/css/cart.css" />
<link rel="stylesheet" href="/AmazonProject/public/assets/css/footer.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . "/AmazonProject/views/header.php"; ?>

<div class="cart-container">

    <div class="cart-left">
        <h2>Shopping Cart</h2>

        <?php if(count($cart) > 0): ?>
            <?php foreach($cart as $key => $item): ?>
                <div class="cart-item">
                    <div class="item-checkbox">
                    <input 
                        type="checkbox" 
                        <?= $item['selected'] ? 'checked' : '' ?>
                        onclick="toggleSelect(<?= $key ?>, this.checked)"
                    >
                    </div>

                    <div class="item-image">
                        <img src="<?= htmlspecialchars($item['image']) ?>"
                             onerror="this.src='/AmazonProject/public/assets/img/amazon_logo2.png'" />
                    </div>

                    <div class="item-info">
                        <h3><?= htmlspecialchars($item['title']) ?></h3>

                        <div class="price">
                            <span class="item-price"><?= $item['price'] ?> <?= $item['currency'] ?></span>
                        </div>

                        <div class="item-actions">
                            <div class="qty-box">
                                <button onclick="updateQty(<?= $key ?>, <?= $item['qty'] - 1 ?>)">-</button>
                                <span><?= $item['qty'] ?></span>
                                <button onclick="updateQty(<?= $key ?>, <?= $item['qty'] + 1 ?>)">+</button>
                            </div>

                            <button class="remove-btn" onclick="removeItem(<?= $key ?>)">Delete</button>

                            <span class="subtotal">
                                Subtotal: <?= $item['price'] * $item['qty'] ?> <?= $item['currency'] ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>
    </div>

    <div class="cart-right">
        <div class="summary-box">
            <div class="summary-text">
                Subtotal (<?= count($cart) ?> items):
                <span class="summary-price"><?= $total ?> USD</span>
            </div>

            <a href="/AmazonProject/views/checkout/index.php"><button class="checkout-btn">Proceed to checkout</button></a>
        </div>
    </div>

</div>

<script>
function toggleSelect(key, checked) {
    fetch('/AmazonProject/public/cart_action.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=select&id=' + key + '&selected=' + (checked ? 1 : 0)
    }).then(() => location.reload());
}

function updateQty(key, qty) {
    if (qty < 1) qty = 1;
    fetch('/AmazonProject/public/cart_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=update&id=' + key + '&qty=' + qty
    }).then(() => location.reload());
}

function removeItem(key) {
    fetch('/AmazonProject/public/cart_action.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=remove&id=' + key
    }).then(() => location.reload());
}
</script>

<?php include $_SERVER['DOCUMENT_ROOT'] . "/AmazonProject/views/footer.php"; ?>
</body>
</html>
