<?php
session_start();

$conn = new mysqli("localhost", "root", "", "amazon_global");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id  = isset($_POST['id']) ? intval($_POST['id']) : 0;
$qty = isset($_POST['qty']) ? intval($_POST['qty']) : 1;

$action = $_POST['action'] ?? 'add';

if ($id <= 0) {
    echo "Invalid product ID!";
    exit;
}

if ($action == "add") {
    $stmt = $conn->prepare("SELECT product_id, title, price, currency, thumbnail FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    if (!$product) {
        echo "Product not found!";
        exit;
    }

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$id] = [
            "id"       => $product['product_id'],
            "title"    => $product['title'],
            "price"    => $product['price'],
            "currency" => $product['currency'],
            "image"    => "/AmazonProject/public/assets/img/products/" . $product['thumbnail'],
            "qty"      => $qty
        ];
    }

    // DEBUG: Print the cart contents and stop
    echo "<pre>";
    print_r($_SESSION['cart']);
    echo "</pre>";
    exit;
}

// باقي الكود زي ما هو ...
