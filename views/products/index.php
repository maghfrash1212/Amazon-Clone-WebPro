<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "amazon_global";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// جلب القيم من GET
$category = isset($_GET['category']) ? $_GET['category'] : 'All';
$price = isset($_GET['price']) ? $_GET['price'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// بناء الاستعلام
$sql = "
SELECT p.product_id, p.title, p.price, p.currency, p.stock, pi.url AS image_url
FROM products p
LEFT JOIN product_images pi ON pi.product_id = p.product_id AND pi.is_primary = 1
LEFT JOIN product_category pc ON pc.product_id = p.product_id
LEFT JOIN categories c ON c.category_id = pc.category_id
WHERE 1
";

// فلاتر حسب الكاتجوري
if ($category != '' && $category != 'All') {
    $category_safe = $conn->real_escape_string($category);
    $sql .= " AND c.name = '$category_safe'";
}

// فلاتر السعر
if ($price != '') {
    if ($price == 'under25') $sql .= " AND p.price < 25";
    elseif ($price == '25to50') $sql .= " AND p.price BETWEEN 25 AND 50";
    elseif ($price == '50to100') $sql .= " AND p.price BETWEEN 50 AND 100";
    elseif ($price == 'above100') $sql .= " AND p.price > 100";
}

// لو فيه سيرش
if ($search != '') {
    $search_safe = $conn->real_escape_string($search);
    $sql .= " AND p.title LIKE '%$search_safe%'";
}

$sql .= " ORDER BY p.product_id DESC LIMIT 50";
$result = $conn->query($sql);

$products = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) $products[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products | Amazon</title>
<link rel="stylesheet" href="/AmazonProject/public/assets/css/header.css">
<link rel="stylesheet" href="/AmazonProject/public/assets/css/products.css">
<link rel="stylesheet" href="/AmazonProject/public/assets/css/footer.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<?php include $_SERVER['DOCUMENT_ROOT'] . "/AmazonProject/views/header.php"; ?>

<div style="display:flex; gap:20px; padding:20px;">

    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Filter</h3>

        <p class="filter-title">Category</p>
        <ul>
            <li><a href="?category=All" <?= $category=='All'?'style="font-weight:bold;"':'' ?>>All</a></li>
            <li><a href="?category=Laptops" <?= $category=='Laptops'?'style="font-weight:bold;"':'' ?>>Laptops</a></li>
            <li><a href="?category=Mobiles" <?= $category=='Mobiles'?'style="font-weight:bold;"':'' ?>>Mobiles</a></li>
            <li><a href="?category=Grocery" <?= $category=='Grocery'?'style="font-weight:bold;"':'' ?>>Grocery</a></li>
            <li><a href="?category=Furniture" <?= $category=='Furniture'?'style="font-weight:bold;"':'' ?>>Furniture</a></li>
        </ul>

        <p class="filter-title">Price</p>
        <ul>
            <li><a href="?category=<?= urlencode($category) ?>&price=under25" <?= $price=='under25'?'style="font-weight:bold;"':'' ?>>Under $25</a></li>
            <li><a href="?category=<?= urlencode($category) ?>&price=25to50" <?= $price=='25to50'?'style="font-weight:bold;"':'' ?>>$25 to $50</a></li>
            <li><a href="?category=<?= urlencode($category) ?>&price=50to100" <?= $price=='50to100'?'style="font-weight:bold;"':'' ?>>$50 to $100</a></li>
            <li><a href="?category=<?= urlencode($category) ?>&price=above100" <?= $price=='above100'?'style="font-weight:bold;"':'' ?>>$100 & above</a></li>
        </ul>
    </div>

    <!-- Products -->
    <div class="products">
        <?php if(count($products) > 0): ?>
            <?php foreach($products as $prod): ?>
                <div class="product">
                    <img 
                        src="<?= $prod['image_url'] ?>" 
                        alt="Product Image"
                        onerror="this.onerror=null; this.src='/AmazonProject/public/assets/img/amazon_logo1.png';"
                    >
                    <h4><?= htmlspecialchars($prod['title']) ?></h4>
                    <p class="price"><?= $prod['price'] . " " . $prod['currency'] ?></p>
                    <p>Stock: <?= $prod['stock'] ?></p>
                    <a href="/AmazonProject/public/index.php?page=productdetails&id=<?= $prod['product_id'] ?>">
                        <button>View</button>
                    </a>


                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>
    </div>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . "/AmazonProject/views/footer.php"; ?>
</body>
</html>
