    <header>
        <div class="nav-bar">
            <div class="nav-logo">
                <img src="/AmazonProject/public/assets/img/amazonlogowhite.png" alt="" style="width: 100%;">
            </div>
            <div class="nav-address border">
                <p class="address-first">Deliver to</p>
                <div class="address-icon">
                    <i class="fa-solid fa-location-dot"></i>
                    <p class="address-second">Egypt</p>
                </div>
            </div>
            <div class="nav-search">
                <form action="/AmazonProject/views/products/index.php" method="GET" style="display:flex; width:100%;">
                    <select class="Search-select" name="category">
                        <option value="">All</option>
                        <option value="Laptops">Laptops</option>
                        <option value="Mobiles">Mobiles</option>
                        <option value="Grocery">Grocery</option>
                        <option value="Furniture">Furniture</option>
                    </select>

                    <input name="search" placeholder="Search Amazon" class="search-input">

                    <button class="search-icon" style="border:none; background:#febd69; cursor:pointer;">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </form>
            </div>


            <div class="nav-signin border">
            <?php
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
            ?>

                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="dropdown">
                        <button class="dropbtn">
                            Hello, <?= htmlspecialchars($_SESSION['full_name']) ?>
                        </button>
                        <div class="dropdown-content">
                            <a href="/AmazonProject/views/logout/index.php">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="dropdown">
                        <button class="dropbtn">
                            Hello, sign in
                        </button>
                        <div class="dropdown-content">
                            <a href="/AmazonProject/views/login/index.php">Login</a>
                            <a href="/AmazonProject/views/register/index.php">Register</a>
                        </div>
                    </div>
                <?php endif; ?>

                </div>


                <style>
                /* Dropdown styling */
                .dropdown {
                    position: relative;
                    display: inline-block;
                }

                .dropbtn {
                    background: none;
                    border: none;
                    color: white;
                    cursor: pointer;
                    font-size: 14px;
                }

                .dropdown-content {
                    display: none;
                    position: absolute;
                    background-color: white;
                    min-width: 120px;
                    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
                    z-index: 1;
                    right: 0;
                }

                .dropdown-content a {
                    color: black;
                    padding: 10px 12px;
                    text-decoration: none;
                    display: block;
                    font-size: 14px;
                }

                .dropdown-content a:hover {
                    background-color: #f1f1f1;
                }

                .dropdown:hover .dropdown-content {
                    display: block;
                }
                </style>

            <div class="returns border">
                <p><span>Returns</span></p>
                <p class="nav-second">&Orders</p>
            </div>
            <a href="<?php
                if(isset($_SESSION['user_id'])){
                    echo '/AmazonProject/views/cart/index.php?page=cart';
                } else {
                    echo '#';
                }
            ?>" class="nav-cart border" id="cartLink" style="color: white;text-decoration: none;">
                <i class="fa-solid fa-cart-shopping"></i>
                Cart
            </a>

        </div>
    
        <div class="panel">
            <div class="panel-all border" style="font-weight: bold;">
                <i class="fa-solid fa-bars"></i>
                All
            </div>
            <div class="panel-ops">
                <p class="border">Black Friday</p>
                <p class="border">Prime Video</p>
                <p class="border">Registry</p>
                <p class="border">Gift Cards</p>
                <p class="border">Customer Service</p>
                <p class="border">Sell</p>
            </div>
        </div>
    </header>
    <script>
document.getElementById('cartLink').addEventListener('click', function(e){
    <?php if(!isset($_SESSION['user_id'])): ?>
        e.preventDefault(); // يمنع الانتقال
        alert("Please sign in to access your cart!");
        // أو تقدر توديه على صفحة login مباشرة:
        // window.location.href = "/AmazonProject/views/login/index.php";
    <?php endif; ?>
});
</script>
