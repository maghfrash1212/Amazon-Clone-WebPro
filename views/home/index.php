<?php
// Connect to DB
$servername = "localhost";
$username = "root"; // ضع الباسورد لو فيه
$password = "";
$dbname = "amazon_global";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// جلب أول 15 منتج مع الصورة الرئيسية
$sql = "
SELECT p.product_id, p.title, p.price, p.currency, p.stock, pi.url AS image_url
FROM products p
LEFT JOIN product_images pi ON pi.product_id = p.product_id AND pi.is_primary = 1
LIMIT 15
";
$result = $conn->query($sql);
$products = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Amazon Home</title>
<link rel="stylesheet" href="/AmazonProject/public/assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<style>
/* Carousel styling */
.carousel {
    display: flex;
    overflow-x: auto;
    gap: 20px;
    padding: 20px;
    scroll-behavior: smooth;
}
.carousel::-webkit-scrollbar {
    display: none;
}
.product-card {
    min-width: 200px;
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 10px;
    text-align: center;
    background-color: white;
}
.product-card img {
    width: 100%;
    height: 150px;
    object-fit: contain;
}
.product-title {
    font-weight: bold;
    margin: 10px 0;
}
.product-price {
    color: green;
    font-weight: bold;
}
</style>
</head>
<body>

<!-- Hero Section -->
<div class="hero-section" style="background-image: url(/AmazonProject/public/assets/img/hero_image.jpg);">
</div>

<!-- Featured Products Carousel -->
<div class="featured-header">
    <h2>Featured Products</h2>

    <div class="header-buttons">
        <button class="header-btn" id="leftBtn"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="header-btn" id="rightBtn"><i class="fa-solid fa-chevron-right"></i></button>
    </div>
</div>

<div class="carousel-wrapper">
    <div class="carousel" id="carousel">
        <?php foreach($products as $prod): ?>
            <div class="product-card">
                <img 
                    src="<?= $prod['image_url'] ?>" 
                    alt="Product Image"
                    onerror="this.onerror=null; this.src='/AmazonProject/public/assets/img/amazon_logo1.png';"
                >
                <div class="product-title"><?= htmlspecialchars($prod['title']) ?></div>
                <div class="product-price"><?= $prod['price'] . " " . $prod['currency'] ?></div>
                <div>Stock: <?= $prod['stock'] ?></div>
                <a href="/AmazonProject/public/index.php?page=productdetails&id=<?= $prod['product_id'] ?>">
                    <button class="product-button">View</button>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

</div>


<!-- Shop Sections (static as before) -->
<div class="shop-section">
    <div class="box1 box">
        <div class="box-content">
            <h2>Shop deals in Fashion</h2>
            <div class="box-img">
                <img src="/AmazonProject/public/assets/img/box1_image.jpg" alt="">
            </div>
            <a href="#">see more</a>
        </div>
    </div>
    <div class="box2 box">
        <div class="box-content">
            <h2>Health&Personal Care</h2>
            <div class="box-img">
                <img src="/AmazonProject/public/assets/img/box2_image.jpg" alt="">
            </div>
            <a href="#">see more</a>
        </div>
    </div>
    <div class="box3 box">
        <div class="box-content">
            <h2>Home furniture</h2>
            <div class="box-img">
                <img src="/AmazonProject/public/assets/img/box3_image.jpg" alt="">
            </div>
            <a href="#">see more</a>
        </div>
    </div>
    <div class="box4 box">
        <div class="box-content">
            <h2>Level up your beauty </h2>
            <div class="box-img">
                <img src="/AmazonProject/public/assets/img/box5_image.jpg" alt="">
            </div>
            <a href="#">see more</a>
        </div>
    </div>
</div>

<script>
// Scroll carousel with mouse drag
const carousel = document.querySelector('.carousel');
let isDown = false;
let startX;
let scrollLeft;

carousel.addEventListener('mousedown', (e) => {
  isDown = true;
  startX = e.pageX - carousel.offsetLeft;
  scrollLeft = carousel.scrollLeft;
});
carousel.addEventListener('mouseleave', () => isDown = false);
carousel.addEventListener('mouseup', () => isDown = false);
carousel.addEventListener('mousemove', (e) => {
  if(!isDown) return;
  e.preventDefault();
  const x = e.pageX - carousel.offsetLeft;
  const walk = (x - startX) * 2;
  carousel.scrollLeft = scrollLeft - walk;
});
</script>
<script>
const carouselDiv = document.getElementById("carousel");
const btnLeft = document.getElementById("btnLeft");
const btnRight = document.getElementById("btnRight");

// مقدار الحركة = عرض كارد واحد + المسافة
let cardWidth = 250;  
document.getElementById('leftBtn').addEventListener('click', () => {
    carousel.scrollLeft -= 300;
});

document.getElementById('rightBtn').addEventListener('click', () => {
    carousel.scrollLeft += 300;
});

</script>


</body>
</html>
