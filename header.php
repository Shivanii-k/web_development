<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Martigo | Online Grocery Mart</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- CSS -->
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="css/about.css">

<!-- js   -->
<script src="js/search_script.js"></script>
<script src="js/wishlist.js"></script>
<script src="js/cart.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- Font style -->
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Devanagari&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Roboto&family=Poppins&family=Montserrat&family=Playfair+Display&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lato&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

</head>
<body>

<div class="top-bar">
  <div class="scroll-text">
    🛒 Welcome to Martigo Grocery Mart | 🔥 Daily Fresh Products Available | 🥦 Farm Fresh Vegetables & Quality Grains | 💰 Best Price Guarantee | 🚚 Free Delivery Above ₹500 | 💳 Cash on Delivery Available | 🔒 100% Secure Payments | 📦 Easy Returns | 📞 Customer Support: +91 9172285537
  </div>
</div>

<header class="main-header">



<div class="mobile-menu-toggle" id="mobileMenuToggle">
  <i class="fa-solid fa-bars"></i>
</div>



  <div class="logo">
    <img src="image/logo.png" alt="Martigo">
  </div>

<nav class="menu" id="mainMenu">
    <a href="index.php"><b>Home</b></a>
    <a href="about.php"><b>About</b></a>
    <a href="shop.php"><b>Products</b></a>
    <a href="contact.php"><b>Contact</b></a>
</nav>   
   <?php if(isset($_SESSION['user_name'])){ ?>
                <div class="user-profile">
                    <div class="user-btn" onclick="toggleProfile()">
                        <i class="fa-solid fa-user"></i>
                        <?php echo $_SESSION['user_name']; ?>
                        <i class="fa-solid fa-chevron-down"></i>
                    </div>

                    <div class="profile-dropdown" id="profileDropdown">
                        <a href="profile.php">
                            <i class="fa-solid fa-id-card"></i> My Profile
                        </a>
                        <a href="my_orders.php">
                            <i class="fa-solid fa-box"></i> My Orders
                        </a>
                        <a href="../index.php" onclick="resetTranslate()">
                            <i class="fa-solid fa-right-from-bracket"></i> Logout
                        </a>
                    </div>
                </div>
            <?php } else { ?>
                <a href="login.php" class="shop-btn">Login</a>
            <?php } ?>





<form action="search.php" method="GET" class="search-form" id="searchForm" style="display:flex; align-items:center;">
    <input type="text" name="query" placeholder="Search products..."
        style="padding:8px 12px; border:1px solid #ccc; border-radius:5px 0 0 5px; width:150px;" required>

    <button type="submit"
        style="padding:8px 12px; background:#2e7d32; color:white; border:none; border-radius:0 5px 5px 0; cursor:pointer;">
        <i class="fas fa-search"></i>
    </button>


</form>

<div class="language-dropdown" id="languageDropdown">

  <select onchange="changeLanguage(this.value)" 
        style="padding:10px 14px; border:1px solid #ccc; border-radius:5px 0 0 5px;">
  <option value="">🌐 Language</option>
  <option value="en">English</option>
  <option value="hi">हिंदी</option>
  <option value="mr">मराठी</option>
  <option value="bn">বাংলা</option>
  <option value="gu">ગુજરાતી</option>
  <option value="kn">ಕನ್ನಡ</option>
  <option value="ml">മലയാളം</option>
  <option value="ta">தமிழ்</option>
  <option value="te">తెలుగు</option>
  <option value="pa">ਪੰਜਾਬੀ</option>
  <option value="or">ଓଡ଼ିଆ</option>
  <option value="as">অসমীয়া</option>
  <option value="sd">سنڌي</option>
  <option value="ks">कश्मीरी</option>
  <option value="ne">नेपाली</option>
  <option value="sa">संस्कृतम्</option>
  <option value="kok">कोंकणी</option>
  <option value="doi">डोगरी</option>
  <option value="bodo">बोडो</option>
  <option value="san">संस्कृत</option>
  <option value="maithili">मैथिली</option>
  <option value="sylheti">সিলেটি</option>
</select>
</div>

<div id="google_translate_element" style="display:none;"></div>

<div class="header-right">
    <a href="wishlist.php" class="wishlist-header">
    <i class="fa-solid fa-heart"></i>
    <span id="wishlistCount">0</span>
  </a>
    <a href="cart.php">
      <i class="fa-solid fa-cart-shopping"></i>
    </a>
    <button class="shop-btnn" id="shopBtn">Shop Now</button>
</div>

</header>

<!-- MEGA MENU -->
<div class="mega-menu" id="megaMenu">

  <!-- LEFT CATEGORIES -->
  <div class="menu-left">
<ul>
  <li data-category="fruits"><a href="fruit.php">🍎 Fruits</a></li>
  <li data-category="vegetables"><a href="vegetable.php">🥬 Vegetables</a></li>
  <li data-category="frozen"><a href="frozen.php">❄️ Frozen Foods</a></li>
  <li data-category="dairy"><a href="dairy.php">🥛 Dairy & Eggs</a></li>
  <li data-category="bakery"><a href="bakery.php">🍞 Bakery</a></li>
  <li data-category="dals"><a href="dals.php">🫘 Dals & Pulses</a></li>
  <li data-category="dryfruits"><a href="dryfruits.php">🥜 Dry Fruits & Nuts</a></li>
  <li data-category="grains"><a href="grains.php">🌾 Grains & Flour</a></li>
  <li data-category="noodles"><a href="noodles.php">🍝 Noodles & Pasta</a></li>
  <li data-category="oils"><a href="oils.php">🛢️ Oils & Ghee</a></li>
  <li data-category="sauces"><a href="sauces.php">🫙 Sauces & Spread</a></li>
  <li data-category="snakes"><a href="snakes.php">🍪 Snacks & Biscuits</a></li>
  <li data-category="sugar"><a href="sugar.php">🍬 Sugar & Spices</a></li>
  <li data-category="sweets"><a href="sweets.php">🍫 Chocolate & Sweets</a></li>
  <li data-category="colddrink"><a href="colddrink.php">🥤 Juice & Cold Drink</a></li>
</ul>
  </div>

  <!-- RIGHT PRODUCTS -->
  <div class="menu-right">
    <ul id="productList"></ul>
  </div>

</div>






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


function addToCart(name, price, image) {

  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  let existing = cart.find(item => item.name === name);

  if(existing){
    existing.quantity += 1;
  } else {
    cart.push({
      name: name,
      price: price,
      image: image,
      quantity: 1
    });
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  alert("Product added to cart!");
}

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

<script src="js/script1.js"></script>


<script>
function toggleProfile(){
    var menu = document.getElementById("profileDropdown");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

window.onclick = function(event){
    if(!event.target.closest('.user-profile')){
        var dropdown = document.getElementById("profileDropdown");
        if(dropdown){
            dropdown.style.display = "none";
        }
    }
}
</script>

<script>
document.getElementById("searchInput").addEventListener("keyup", function(){
    let query = this.value;

    if(query.length > 1){
        fetch("search.php?q=" + query)
        .then(response => response.text())
        .then(data => {
            document.getElementById("suggestions").style.display = "block";
            document.getElementById("suggestions").innerHTML = data;
        });
    } else {
        document.getElementById("suggestions").style.display = "none";
    }
});
</script>




<!-- GOOGLE TRANSLATE -->
<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: 'en'
  }, 'google_translate_element');
}

function changeLanguage(lang) {
  var select = document.querySelector(".goog-te-combo");
  if (select) {
    select.value = lang;
    select.dispatchEvent(new Event("change"));
  }
}
</script>

<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<!-- ✅ FIXED RESET FUNCTION -->
<script>
function resetTranslate() {
    // Remove all translate cookies properly
    document.cookie = "googtrans=;path=/;domain=" + location.hostname + ";expires=Thu, 01 Jan 1970 00:00:00 GMT";
    document.cookie = "googtrans=;path=/;expires=Thu, 01 Jan 1970 00:00:00 GMT";

    // Force English
    document.cookie = "googtrans=/auto/en;path=/";

    // Reload
    location.reload();
}
</script>

<!-- ✅ DEFAULT ENGLISH ON LOAD -->
<script>
window.addEventListener("load", function () {
    if (!document.cookie.includes("googtrans")) {
        document.cookie = "googtrans=/auto/en;path=/";
    }
});

// MOBILE MENU TOGGLE
const mobileToggle = document.getElementById('mobileMenuToggle');
const mainHeader = document.querySelector('.main-header');

mobileToggle.addEventListener('click', () => {
    // Toggle active class
    mainHeader.classList.toggle('active');

    // Show/hide menu, search, language
    const menu = document.getElementById('mainMenu');
    const searchForm = document.getElementById('searchForm');
    const langDropdown = document.getElementById('languageDropdown');

    if(mainHeader.classList.contains('active')){
        menu.style.display = 'flex';
        searchForm.style.display = 'flex';
        langDropdown.style.display = 'block';
    } else {
        menu.style.display = 'none';
        searchForm.style.display = 'none';
        langDropdown.style.display = 'none';
    }
});

if(window.innerWidth <= 1024){
    document.getElementById("megaMenu").style.display = "none";
}

</script>
