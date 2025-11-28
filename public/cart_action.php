<?php
session_start();

$action = $_POST['action'] ?? '';
$id = intval($_POST['id'] ?? 0);
$qty = intval($_POST['qty'] ?? 1);

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// ========== ADD ITEM ==========
if ($action === 'add') {

    $conn = new mysqli("localhost", "root", "", "amazon_global");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $sql = "SELECT product_id, title, price, currency, 
                   (SELECT url FROM product_images WHERE product_id=p.product_id AND is_primary=1 LIMIT 1) AS image
            FROM products p
            WHERE product_id = $id";
    $res = $conn->query($sql);

    if($res->num_rows > 0){
        $product = $res->fetch_assoc();
        $product['qty'] = $qty;
    
        // نحدد انه selected افتراضياً
        $product['selected'] = true;
    
        // لو المنتج موجود بالفعل في الكارت، نجمع الكميات
        $found = false;
        foreach($_SESSION['cart'] as &$item){
            if($item['product_id'] == $id){
                $item['qty'] += $qty;
    
                // لو رجع يضيفه → خليه selected بردو
                $item['selected'] = true;
    
                $found = true;
                break;
            }
        }
    
        if(!$found){
            $_SESSION['cart'][] = $product;
        }
    

        echo "added";
    } else {
        echo "not_found";
    }
    $conn->close();
}


// ========== UPDATE QTY ==========
if ($action === 'update') {
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty'] = max(1, $qty);
    }
    echo "updated";
}


// ========== REMOVE ITEM ==========
if ($action === 'remove') {
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // ترتيب من جديد
    }
    echo "removed";
}


// ========== SELECT / UNSELECT ITEM ==========
if ($action === 'select') {
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['selected'] = 
            !($_SESSION['cart'][$id]['selected'] ?? false);
    }
    exit;
}
