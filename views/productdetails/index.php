<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$conn = new mysqli("localhost", "root", "", "amazon_global");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// جلب بيانات المنتج مع البراند والبائع
$sql = "SELECT p.*, b.name AS brand_name, s.seller_name, s.email, s.company_name, s.rating, s.verified, s.created_at
        FROM products p
        LEFT JOIN brands b ON b.brand_id = p.brand_id
        LEFT JOIN sellers s ON s.seller_id = p.seller_id
        WHERE p.product_id = $product_id";
$res = $conn->query($sql);
$product = $res->fetch_assoc();

// جلب الصور
$sql_imgs = "SELECT url FROM product_images WHERE product_id = $product_id";
$res_imgs = $conn->query($sql_imgs);
$images = [];
if ($res_imgs->num_rows > 0) {
    while($row = $res_imgs->fetch_assoc()){
        $images[] = $row['url'];
    }
}

// جلب المراجعات مع اسم اليوزر
$sql_reviews = "SELECT r.*, u.username, ri.url AS review_img
                FROM reviews r
                LEFT JOIN users u ON r.user_id = u.user_id
                LEFT JOIN review_images ri ON ri.review_id = r.review_id
                WHERE r.product_id = $product_id";
$res_reviews = $conn->query($sql_reviews);
$reviews = [];
if($res_reviews->num_rows > 0){
    while($row = $res_reviews->fetch_assoc()){
        $reviews[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($product['title']) ?></title>
<link rel="stylesheet" href="/AmazonProject/public/assets/css/productdetails.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
<div class="container">

  <div class="breadcrumb">
    <a href="#">Home</a> › <a href="#"><?= htmlspecialchars($product['brand_name']) ?></a> › <span><?= htmlspecialchars($product['title']) ?></span>
  </div>

  <div class="product-details-grid">

    <div class="left-column">
      <div class="main-image">
          <img 
              id="mainImg" 
              src="<?= $images[0] ?? '/AmazonProject/public/assets/img/amazon_logo1.png' ?>" 
              alt="Product Image"
              onerror="this.onerror=null; this.src='/AmazonProject/public/assets/img/amazon_logo1.png';"
          >
      </div>
      <div class="thumbs">
          <?php foreach($images as $img): ?>
              <img 
                  onclick="changeImg(this)" 
                  src="<?= $img ?>" 
                  onerror="this.onerror=null; this.src='/AmazonProject/public/assets/img/amazon_logo2.png';"
                  alt="Thumbnail"
              >
          <?php endforeach; ?>
      </div>
    </div>

    <div class="middle-column">
      <h1 class="title"><?= htmlspecialchars($product['title']) ?></h1>
      <div class="rating">⭐⭐⭐⭐☆</div>
      <div class="price"><?= $product['price'] . ' ' . $product['currency'] ?> <span class="old-price"><?= $product['old_price'] ?? '' ?></span></div>

      <div class="highlights">
        <h3>Product Highlights</h3>
        <ul>
          <?php
          $conn2 = new mysqli("localhost", "root", "", "amazon_global");
          $sql_specs = "SELECT spec_name, spec_value FROM product_specifications WHERE product_id = $product_id";
          $res_specs = $conn2->query($sql_specs);
          if($res_specs->num_rows > 0){
              while($row = $res_specs->fetch_assoc()){
                  echo "<li>".htmlspecialchars($row['spec_name']).": ".htmlspecialchars($row['spec_value'])."</li>";
              }
          }
          $conn2->close();
          ?>
        </ul>
      </div>

      <div class="description">
        <h3>Description</h3>
        <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
      </div>

      <div class="reviews">
        <h3>Customer Reviews</h3>

        <?php if(count($reviews) > 0): ?>
            <?php foreach($reviews as $r): ?>
                <div class="review">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <?php if($r['review_img']): ?>
                            <img src="<?= $r['review_img'] ?>"
                                style="max-width:30px;max-height:30px;border-radius:50px"
                                onerror="this.onerror=null; this.src='/AmazonProject/public/assets/img/amazon_logo1.png';">
                        <?php endif; ?>
                        <strong><?= htmlspecialchars($r['username']) ?></strong>
                    </div>

                    <div style="display:flex; align-items:center; gap:10px; margin-top:3px;">
                        <?php
                        $rating = intval($r['rating']);
                        $date = date("M d, Y", strtotime($r['created_at']));
                        ?>
                        <div>
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <?php if($i <= $rating): ?>
                                    <span style="color: gold; font-size: 18px;">★</span>
                                <?php else: ?>
                                    <span style="color: #ccc; font-size: 18px;">☆</span>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        <strong><?= htmlspecialchars($r['title']) ?></strong>
                    </div>

                    <p style="color:#555; font-size:14px; margin:3px 0;">
                        Reviewed on <?= $date ?>
                    </p>

                    <p><?= htmlspecialchars($r['comment']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No reviews yet.</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="buy-column">
  <div class="buy-box">
    <div class="buy-price"><?= $product['price'] . ' ' . $product['currency'] ?></div>
        <div class="stock"><?= $product['stock'] > 0 ? 'In Stock' : 'Unavailable' ?></div>

            <!-- Quantity -->
            <label for="qty">Quantity:</label>
            <select id="qty" class="qty-select" <?= $product['stock'] == 0 ? 'disabled' : '' ?>>
                <?php 
                if ($product['stock'] > 0) {
                    for ($i = 1; $i <= $product['stock']; $i++): 
                ?>
                    <option value="<?= $i ?>"><?= $i ?></option>
                <?php 
                    endfor;
                } else {
                    echo '<option>0</option>';
                }
                ?>
            </select>

            <a href="/AmazonProject/views/checkout/index.php?page=checkout">
                <button class="btn-buy">Buy Now</button>
            </a>
            <button class="btn-cart" onclick="addToCart(<?= $product['product_id'] ?>, '<?= addslashes($product['title']) ?>')">Add to Cart</button>
        </div>
        </div>

        <script>
        function addToCart(id, title){
            const qty = document.getElementById("qty").value;

            fetch("/AmazonProject/public/cart_action.php", {
                method: "POST",
                headers: {"Content-Type": "application/x-www-form-urlencoded"},
                body: "action=add&id=" + id + "&qty=" + qty
            })
            .then(res => res.text())
            .then(data => {
                alert(`✅ ${title} (Qty: ${qty}) added to cart!`);
            })
            .catch(err => {
                alert("Error contacting server");
            });
        }
        </script>
      </div>
    </div>

  </div>
</div>

<script>
function changeImg(smallImg){
    document.getElementById("mainImg").src = smallImg.src;
}
</script>
</body>
</html>
