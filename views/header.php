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
                <p><span>Hello,sign in</span></p>
                <p class="nav-second">Account&Lists</p>
            </div>
            <div class="returns border">
                <p><span>Returns</span></p>
                <p class="nav-second">&Orders</p>
            </div>
            <a href="/AmazonProject/views/cart/index.php?page=cart" class="nav-cart border" style="color: white;text-decoration: none;">
                <i class="fa-solid fa-cart-shopping"></i>
                cart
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