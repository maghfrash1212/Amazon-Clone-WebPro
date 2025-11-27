<style>
  a {
    text-decoration: none;
  }
  a:hover {
    text-decoration: underline;
  }
</style>

    <footer>
        <div class="foot-panel1">
            <a href="#">Back To Top</a>
        </div>
        <!-- Panel 2 (4 Columns) -->
        <div class="foot-panel2">
            <ul>
                <p>Get to Know Us </p>
                <a href="#">Careers</a>
                <a href="#">Blog</a>
                <a href="#">About Amazon</a>
                <a href="#">Investor Relations</a>
                <a href="#">Amazon Devices</a>
                <a href="#">Amazon Science</a>
            </ul>

            <ul>
                <p>Make Money with Us</p>
                <a href="#">Sell products on Amazon</a>
                <a href="#">Sell on Amazon Business</a>
                <a href="#">Sell apps on Amazon</a>
                <a href="#">Become an Affiliate</a>
                <a href="#">Advertise Your Products</a>
                <a href="#">Self-Publish with Us</a>
                <a href="#">Host an Amazon Hub</a>
            </ul>

            <ul>
                <p>Amazon Payment Products</p>
                <a href="#">Amazon Business Card</a>
                <a href="#">Shop with Points</a>
                <a href="#">Reload Your Balance</a>
                <a href="#">Amazon Currency Converter</a>
            </ul>

            <ul>
                <p>Let Us Help You</p>
                <a href="#">Amazon and COVID-19</a>
                <a href="#">Your Account</a>
                <a href="#">Your Orders</a>
                <a href="#">Shipping Rates & Policies</a>
                <a href="#">Returns & Replacements</a>
                <a href="#">Manage Your Content and Devices</a>
                <a href="#">Help</a>
            </ul>
        </div>

        <!-- Panel 3 (Logo) -->
        <div class="foot-panel3">
            <img src="/AmazonProject/public/assets/img//amazon_logo.png" alt="" class="logo">
        </div>
        

        <!-- Panel 4 (Service Grid + Footer Bottom Links) -->
        <div class="foot-panel4">
            <div class="footer-container">
                <div id="foot4" class="foot4"></div>
        
                <div style="text-align: center;">
                    <div class="pages">
                        <a href="#">Conditions of Use & Sale</a>
                        <a href="#">Privacy Notice</a>
                        <a href="#">Consumer Health Data Privacy Disclosure</a>
                        <a href="#">Your Ads Privacy Choices</a>
                    </div>
            
                    <div class="copyright">
                        © 1996-2025, Amazon.com, Inc. or its affiliates
                    </div>
                </div>
            </div>
        </div>
        
    </footer>
    <script>
        const amazonServices = 
        [
            // Column 1 (3 items)
            [
                { name: "Amazon Music", desc: "Stream millions of songs" },
                { name: "Amazon Business", desc: "Everything For Your Business" },
                { name: "IMDbPro", desc: "Get Info Entertainment Professionals Need" }
            ],
    
            // Column 2 (4 items)
            [
                { name: "Amazon Ads", desc: "Reach customers wherever they spend their time" },
                { name: "AmazonGlobal", desc: "Ship Orders Internationally" },
                { name: "Kindle Direct Publishing", desc: "Indie Digital & Print Publishing Made Easy" },
                { name: "eero WiFi", desc: "Stream 4K Video in Every Room" }
            ],
    
            // Column 3
            [
                { name: "6pm", desc: "Score deals on fashion brands" },
                { name: "Amazon Web Services", desc: "Scalable Cloud Computing Services" },
                { name: "Prime Video Direct", desc: "Video Distribution Made Easy" },
                { name: "Blink", desc: "Smart Security for Every Home" }
            ],
    
            // Column 4
            [
                { name: "AbeBooks", desc: "Books, art & collectibles" },
                { name: "Audible", desc: "Listen to Books & Original Audio Performances" },
                { name: "Shopbop", desc: "Designer Fashion Brands" },
                { name: "Neighbors App", desc: "Real-Time Crime & Safety Alerts" }
            ],
    
            // Column 5
            [
                { name: "ACX", desc: "Audiobook Publishing Made Easy" },
                { name: "Box Office Mojo", desc: "Find Movie Box Office Data" },
                { name: "Woot!", desc: "Deals and Shenanigans" },
                { name: "Amazon Subscription Boxes", desc: "Top subscription boxes – right to your door" }
            ],
    
            // Column 6
            [
                { name: "Sell on Amazon", desc: "Start a Selling Account" },
                { name: "Goodreads", desc: "Book reviews & recommendations" },
                { name: "Zappos", desc: "Shoes & Clothing" },
                { name: "PillPack", desc: "Pharmacy Simplified" }
            ],
    
            // Column 7 (3 items)
            [
                { name: "Veeqo", desc: "Shipping Software • Inventory Management" },
                { name: "IMDb", desc: "Movies, TV & Celebrities" },            
                { name: "Ring", desc: "Smart Home Security Systems" }
            ]
        ];
    
        const footer = document.getElementById("foot4");

        amazonServices.forEach(column => {
        const colDiv = document.createElement("div");
        colDiv.classList.add("foot-column");

        column.forEach(item => {
            const itemDiv = document.createElement("div");
            itemDiv.classList.add("foot-item");

            const h4 = document.createElement("h4");
            h4.textContent = item.name;

            const p = document.createElement("p");
            p.textContent = item.desc;

            itemDiv.appendChild(h4);
            itemDiv.appendChild(p);
            colDiv.appendChild(itemDiv);
        });

        footer.appendChild(colDiv);
    });

    </script>