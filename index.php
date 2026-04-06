

<?php
session_start();
?>

<?php    
include_once('header.php'); 
include("config/db.php");
   ?>

<!-- ================= HERO SECTION ================= -->

<div class="slider">

  <div class="slide active">
    <img class="slide_img" src="image/slr1.jpg">
    <div class="slide-text">
      <h1 class="slider_text_main">Welcome to Martigo</h1>
      <p class="slider_text">Your Trusted Online Grocery Store</p>
    </div>
  </div>

  <div class="slide">
    <img class="slide_img" src="image/slr2.jpg">
    <div class="slide-text">
      <h1 class="slider_text_main">Fresh Groceries Everyday</h1>
      <p class="slider_text">Vegetables • Fruits • Dairy • More</p>
    </div>
  </div>

  <div class="slide">
    <img class="slide_img" src="image/slr3.jpg">
    <div class="slide-text">
      <h1 class="slider_text_main">Best Quality Products</h1>
      <p class="slider_text">From Trusted Brands</p>
    </div>
  </div>

  <div class="slide">
    <img class="slide_img" src="image/slr4.jpg">
    <div class="slide-text">
      <h1 class="slider_text_main">Fast Home Delivery</h1>
      <p class="slider_text">Right at Your Doorstep</p>
    </div>
  </div>

  <div class="slide">
    <img class="slide_img" src="image/slr5.jpeg">
    <div class="slide-text">
      <h1 class="slider_text_main">Daily Needs Made Easy</h1>
      <p class="slider_text">Shop Smart with Martigo</p>
    </div>
  </div>

</div>

<!-- ================= / HERO SECTION ================= -->


<!-- =================   ================= -->

<section class="feature-strip" id="featureStrip">
  <div class="feature-box">
    <i class="fa-solid fa-rotate-left"></i>
    <span>7 Days Easy Return</span>
  </div>

  <div class="divider"></div>

  <div class="feature-box">
    <i class="fa-solid fa-money-bill-wave"></i>
    <span>Cash on Delivery</span>
  </div>

  <div class="divider"></div>

  <div class="feature-box">
    <i class="fa-solid fa-tags"></i>
    <span>Lowest Prices</span>
  </div>

  <div class="feature-box">
    <i class="fa-solid fa-rotate-left"></i>
    <span>No Return for Vegitables,Fruits & Dairy Products</span>
  </div>
</section>

<!-- ================= /  ================= -->




<!-- ================= CATEGORIES ================= -->
<section class="categories">
  <h2 id="section_title">Groceries & Foods</h2>

<div class="category-box">

  <div class="category-card">
    <div class="offer">60% Off</div>
    <a href="Grains.php">
      <img src="image/cat1.jpg" alt="Grains & Flour"></a>
    <h3>Grains & Flour</h3>
  </div>

  <div class="category-card">
        <div class="offer">80% Off</div>
    <a href="oils.php"><img src="image/cat2.jpg" alt="Oil & ghee"></a>
    <h3>Oil & ghee</h3>
  </div>

<div class="category-card">
        <div class="offer">40% Off</div>
    <a href="noodles.php"><img src="image/cat7.png" alt="Noodles & pasta"></a>
    <h3>Noodles & pasta</h3>
  </div>

  <div class="category-card">
    <div class="offer">90% Off</div>
    <a href="sugar.php"><img src="image/cat3.jpg" alt="Suger & spices"></a>
    <h3>Suger & spices</h3>
  </div>

   <div class="category-card">
    <div class="offer">92% Off</div>
    <a href="sauces.php"><img src="image/cat10.jpg" alt="Sauces & spread"></a>
    <h3>Sauces & spread</h3>
  </div>

<div class="category-card">
  <div class="offer">60% Off</div>
    <a href="dals.php"><img src="image/cat9.webp" alt="Dals & pulses"></a>
    <h3>Dals & pulses</h3>
  </div>

  <div class="category-card">
    <div class="offer">50% Off</div>
    <a href="dryfruits.php"><img src="image/cat5.jpg" alt="Dry Fruits & Nuts"></a>
    <h3>Dry Fruits</h3>
  </div>

  <div class="category-card">
    <div class="offer">76% Off</div>
    <a href="colddrink.php"><img src="image/cat8.png" alt="Juice & cold drink"></a>
    <h3>Juice & cold drink</h3>
  </div>

  <div class="category-card">
    <div class="offer">72% Off</div>
    <a href="snakes.php"><img src="image/cat6.webp" alt="Snakes & biscuits"></a>
    <h3>Snakes & biscuits</h3>
  </div>

  <div class="category-card">
    <div class="offer">80% Off</div>
    <a href="sweets.php"><img src="image/cat4.webp" alt="Chocolate & sweets"></a>
    <h3>Chocolate & sweets</h3>
  </div>

  </div>
</section>

<!-- ================= /CATEGORIES ================= -->


<!-- ===== BRAND SLIDER ===== -->

<section class="brand-slider">
  <div class="brand-track">

    <!-- 15 BRANDS -->

    <!-- Aashirvad  -->
    <div class="brand-card">
      <a href="b1.php"><img src="image/b1.jpg"></a>
    </div>
    <!--  Fortune -->
    <div class="brand-card">
      <a href="b2.php"><img src="image/b2.png"></a>
    </div>
    <!-- Saffola  -->
    <div class="brand-card">
      <a href="b3.php"><img src="image/b3.webp"></a>
    </div>
    <!-- Gemini  -->
    <div class="brand-card">
      <a href="b4.php"><img src="image/b4.webp"></a>
    </div>
    <!-- Amul  -->
    <div class="brand-card">
      <a href="b5.php"><img src="image/b5.webp"></a>
    </div>
    <!-- India Gate  -->
    <div class="brand-card">
      <a href="b6.php"><img src="image/b6.png"></a>
    </div>
    <!-- Tata Sampann  -->
    <div class="brand-card">
      <a href="b7.php"><img src="image/b7.jpg"></a>
    </div>
    <!-- Patanjali  -->
    <div class="brand-card">
      <a href="b8.php"><img src="image/b8.png"></a>
    </div>
    <!-- Everast  -->
    <div class="brand-card">
      <a href="b9.php"><img src="image/b9.webp"></a>
    </div>
    <!-- Red Bull   -->
    <div class="brand-card">
      <a href="b11.php"><img src="image/b11.jpg"></a>
    </div>
    <!-- Catch  -->
    <div class="brand-card">
      <a href="b12.php"><img src="image/b12.png"></a>
    </div>
    <!-- Maggi  -->
    <div class="brand-card">
      <a href="b13.php"><img src="image/b13.png"></a>
    </div>
    <!-- Chings  -->
    <div class="brand-card">
      <a href="b14.php"><img src="image/b14.png"></a>
    </div>
    <!--  Balaji -->
    <div class="brand-card">
      <a href="b15.php"><img src="image/b16.png"></a>
    </div>
    <!--  Parle -->
    <div class="brand-card">
      <a href="b16.php"><img src="image/b17.jpg"></a>
    </div>
    <!-- Catbory  -->
    <div class="brand-card">
      <a href="b17.php"><img src="image/b18.png"></a>
    </div>
    <div class="brand-card"><img src="image/b19.png"></div>
    <div class="brand-card"><img src="image/b20.png"></div>
    <div class="brand-card"><img src="image/b21.png"></div>
    <div class="brand-card"><img src="image/b22.png"></div>
    <div class="brand-card"><img src="image/b23.png"></div>  

  </div>
</section>

<!-- ===== / BRAND SLIDER ===== -->


<!-- ================= HOME CATEGORIES ================= -->
<section class="home-categories"> 
  <h2 id="section_title">Fresh Categories</h2>

  <div class="home-category-box">

    <!-- Vegetables -->
    <div class="home-category-card">
      <a href="vegetable.php">
        <img src="image/catt1.webp" alt="Vegetables">
      </a>
      <h3>Fresh Vegetables</h3>
      <p>Daily farm fresh vegetables</p>
    </div>


    <!-- Fruits -->
    <div class="home-category-card">
      <a href="fruit.php">
        <img src="image/catt2.webp" alt="Fruits">
      </a>
      <h3>Fresh Fruits</h3>
      <p>Seasonal & imported fruits</p>
    </div>

  </div>
</section>
<!-- ================= / HOME CATEGORIES ================= -->


<!--   Extra categories         -->

<h2 class="section-title" id="section_title">Fresh Picks for You</h2>
<p class="section-subtitle">Daily essentials, fresh & frozen — all in one place</p>

<section class="glass-categories">

  <a href="frozen.php" class="glass-card">
    <img src="image/catt5.jpg" alt="Frozen Foods">
    <div class="glass-content">
      <h3>Frozen Foods</h3>
      <span>Fresh • Ready • Quick</span>
    </div>
  </a>

  <a href="bakery.php" class="glass-card">
    <img src="image/catt3.jpg" alt="Bakery">
    <div class="glass-content">
      <h3>Bakery</h3>
      <span>Warm • Soft • Delicious</span>
    </div>
  </a>

  <a href="dairy.php" class="glass-card">
    <img src="image/catt4.jpg" alt="Dairy & Eggs">
    <div class="glass-content">
      <h3>Dairy & Eggs</h3>
      <span>Pure • Daily • Fresh</span>
    </div>
  </a>

</section>
<!--  / Extra categories         -->


<!--  Section6 -contact -->

   <div class='contact_us_background2 '>
      <p><center>
        <span id='contact_title'><b>Get in Touch</b></span><br><br>
        <span id='contact_intro'>We're here to help! Reach out to us anytime with your questions or feedback.</span><br>
        <span><b><a href='contact.php'><input type='submit' value='Contact Us' class='contact_us_button'></a></b></span>
      </center></p> 
   </div>

<!--  /Section6 -contact -->


<!-- ================= FEATURES ================= -->
<section class="features">
  <div class="feature">
    <i class="fa-solid fa-truck-fast"></i>
    <h4>Fast Delivery</h4>
    <p>secure delivery available</p>
  </div>

  <div class="feature">
    <i class="fa-solid fa-shield-halved"></i>
    <h4>Secure Payment</h4>
    <p>100% safe online payments</p>
  </div>

  <div class="feature">
    <i class="fa-solid fa-leaf"></i>
    <h4>Fresh Products</h4>
    <p>Direct from trusted vendors</p>
  </div>
</section>

<!-- ================= / FEATURES ================= -->


<br>
<!-- ================= FOOTER ================= -->
<?php    include_once('footer.php');    ?>


<script>
const products = {
  fruits: ["Apple","Banana","Mango","Orange","Grapes","Watermelon","Papaya","Pineapple","Pomegranate","Kiwi","Strawberry","Cherry","Guava","Musk Melon","Sapota","Jackfruit","Lychee","Muskmelon","Lemon","Coconut"],
  vegetables: ["Potato","Onion","Tomato","Cabbage","Cauliflower","Brinjal","Lady Finger","Carrot","Beetroot","Green Chilli","Ginger","Garlic","Spinach","Coriander","Methi","Green Peas","Capsicum","Pumpkin","Radish","Sweet Corn","Bottle Gourd","Ridge Gourd","Bitter Gourd","Cluster Beans","French Beans","Drumstick","Broccoli","Yam","Banana Flower","Green Chilli","Red Chilli","Dill Leaves","Parsley","Oyster Mushroom"],
  frozen: ["Shrikhand","Curd","Frozen Peas","Paneer","Butter","Malai","Yogurt","Amrakhand","Ice Cream","Frozen Mixed Veg"],
  dairy: ["Full Cream Milk","Skimmed Milk","Butter","Cheese","Curd","Yogurt","Fresh Cream","Ice Cream","Condensed Milk","Ghee"],
  bakery: ["Bread","Brown Bread","Buns","Cake","Cookies","Rusk","Doughnut","Muffin","Croissant","Bakery Rolls"],
  dals:["Toor Dal","Moong Dal Split","Moong Dal Whole","Masoor Dal","Masoor Dal Whole","Chana Dal","Urad Dal Split","Urad Dal Whole","Kabuli Chana","Kala Chana","Rajma Red","Rajma Chitra","Lobia (Chawli)","Green Peas Dry","Yellow Peas","Horse Gram","Black eyed Beans","Soyabean","Moth Beans","Mixed Dal"],
dryfruits: ["Almonds","Cashews Nuts","Raisins Black","Raisins Green","Pistachios","Walnuts","Dates","Anjeer","Apricot","Mixed Dry Fruits","Roasted Almonds","Salted Cashews","Honey Dates","Seedless Dates","Dry Coconut","Dry Cranberries","Fox Nuts (Makhana)","Flavored Pistachios","Premium Dry fruits Box","Gift Pack Dry Fruits"],
  grains: ["Wheat Atta","Multigrain Atta","MP Wheat Atta","Chakki Fresh Atta","Basmati Rice","Kolam Rice","Indrayani Rice","Sona Masoori Rice","Steam Rice","Jowar Flour","Bajra Flour","Ragi Flour","Maize (Makka)","Barley Flour","Rice Flour","Poha Thin","Poha Thick","Suji (Rava)","Daliya","Gram Flour"],
  noodles:["Instant Noodles","Cup Noodles","Masala Noodles","Veg Hakka Noodles","Egg Noodles","Vermicelli","Macaroni","Spaghetti","Penne Pasta","Fusilli Pasta","Spiral Pasta","Lasagna Sheets","Cheese Pasta","White Sauce Pasta","Red Sauce Pasta","Ready Pasta Bowl","Wheat Pasta","Gluten Free Pasta","Millet Pasta","Instant Pasta"],
  oils: ["Sunflower Oil","Groundnut Oil","Soybean Oil","Mustard Oil","Rice Bran Oil","Coconut Oil","Sesame Oil","Olive Oil","Palm Oil","Cottonseed Oil","Desi Cow Ghee","Buffalo Ghee","Organic Ghee","Vanaspati","Cold Pressed Groundnut Oil","Cold Pressed Coconut Oil","Blended Cooking Oil","Amul Ghee","Refined Oil","Premium Cooking Oil"],
  sauces: ["Tomato Ketchup","Chilli Sauce","Green Chilli Sauce","Soy Sauce","Schezwan Sauce","Pizza Sauce","Pasta Sauce","Mayonnaise","Eggless Mayonnaise","Garlic Spread","Peanut Butter Crunchy","Peanut Butter Creamy","Chocolate Spread","Strawberry Jam","Mixed Fruit Jam","Honey","Salad Dressing","Cheese Spread","Sandwich Spread","Tandoori Sauce"],
  snakes: ["Cream Biscuits","Marie Biscuits","Potato Chips","Kurkure","Namkeen Mix","Khari Biscuit","Rusk Toast","Popcorn","Nachos","Pretzels"],
  sugar: ["White Sugar","Brown Sugar (Gud)","Powder Sugar","Jaggery Solid","Jaggery Powder","Turmeric Powder","Red Chilli Powder","Coriander Powder","Cumin Seeds","Mustard Seeds","Garam Masala","Sambhar Masala","Kitchen King Masala","Black Pepper","Cloves","Cardamom","Cinnamon","Bay Leaf","Asafoetida (Hing)","Chat Masala"],
  sweets: ["Milk Chocolate","Dark Chocolate","White Chocolate","Chocolate Bar","Chocolate Wafer","Chocolate Truffles","Chocolate Gift Pack","Candies","Toffees","Lollipops","Gummies","Jelly Beans","Ladoo","Barfi","Peda","Rasgulla Tin","Gulab Jamun Tin","Soan Papdi","Halwa Pack","Sweet Combo Box"],
  colddrink: ["Orange Juice","Mango Juice","Apple Juice","Mixed Fruit Juice","Pineapple Juice","Grape Juice","Pomegranate Juice","Soft Drink Cola","Lemon Drink","Orange Soft Drink","Soda","Energy Drink","Sports Drink","Iced Tea Lemon","Iced Tea Peach","Coconut Water","Flavoured Water","Diet Soft Drink","Cold Coffee","Milkshake"],
 
};

const megaMenu = document.getElementById("megaMenu");
const list = document.getElementById("productList");
const categories = document.querySelectorAll(".menu-left li");
const shopBtn = document.getElementById("shopBtn");

/* SHOW MEGA MENU ON SHOP NOW HOVER */
shopBtn.addEventListener("mouseenter", ()=>{
  megaMenu.classList.add("active");
});

/* HIDE MENU WHEN CURSOR LEAVES MEGA MENU */
megaMenu.addEventListener("mouseleave", ()=>{
  megaMenu.classList.remove("active");
  megaMenu.classList.remove("show-products"); // hide right side
  categories.forEach(c=>c.classList.remove("active"));
  list.innerHTML="";
});

/* CATEGORY HOVER → SHOW PRODUCTS */
categories.forEach(cat=>{
  cat.addEventListener("mouseenter", ()=>{
    categories.forEach(c=>c.classList.remove("active"));
    cat.classList.add("active");

    // add right side
    megaMenu.classList.add("show-products");

    // load products
    list.innerHTML="";
    products[cat.dataset.category].forEach(item=>{
      const li = document.createElement("li");
      li.textContent = item;
      list.appendChild(li);
    });
  });
});
</script>

<script>
function updateWishlistCount() {
    let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
    document.getElementById("wishlistCount").innerText = wishlist.length;
}

// Call initially
updateWishlistCount();

// Listen for storage changes from other pages (grains.php)
window.addEventListener('storage', () => {
    updateWishlistCount();
});
</script>
<script>
        function searchProduct() {
            const searchValue = document
                .getElementById("searchInput")
                .value
                .toLowerCase()
                .trim();

            const products = document.querySelectorAll(".category-card");
            const notFoundMsg = document.getElementById("notFoundMsg");

            let found = false;

            products.forEach(product => {
                const name = product.querySelector("h3").innerText.toLowerCase();

                if (name.includes(searchValue)) {
                    product.style.display = "block";
                    found = true;
                } else {
                    product.style.display = "none";
                }
            });

            notFoundMsg.style.display = found ? "none" : "block";
        }


function goBackProducts() {
  document.getElementById("searchInput").value = "";

  let products = document.querySelectorAll(".category-card");
  products.forEach(product => {
    product.style.display = "block";
  });

  document.getElementById("notFoundMsg").style.display = "none";
}
</script>

<script src="js/script1.js"></script>


</body>
</html>
