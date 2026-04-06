<?php    include_once('header.php');    ?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Wishlist</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">

<style>
body{ font-family:Poppins,sans-serif; background:#f5f5f5; }
.styling  {   margin-left:30px;   }
.wishlist{ display:flex; gap:20px; flex-wrap:wrap; }
.card{ width:220px; background:#fff; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); position:relative; }
.card img{ width:100%; height:200px; object-fit:cover; border-radius:10px 10px 0 0; }
.card h3{ font-size:15px; margin:10px; }
.card p{ margin:0 10px 10px; font-weight:600; }
.card .heart-icon{
  position:absolute;
  top:10px; right:10px;
  font-size:20px;
  color:red;
  cursor:pointer;
}
.empty{ text-align:center; width:100%; margin-top:50px; font-size:18px; color:#777; }
a{ text-decoration:none; color:#555; display:inline-block; margin-bottom:20px; }
</style>
 <!-- css -->
   <link rel="stylesheet" href="css/style.css">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="styling">
    <br><br>

<h2>My Wishlist ❤️</h2>
<a href="index.php">← Back to Products</a>
<div class="wishlist" id="wishlist"></div>

<script>
let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
let box = document.getElementById("wishlist");

/* Update Wishlist Count in Header */
function updateWishlistCount(){
    let headerHeart = document.getElementById("wishlistCount");
    if(headerHeart) headerHeart.innerText = wishlist.length;
}

/* Render Wishlist Products */
function renderWishlist(){
    box.innerHTML = "";

    if(wishlist.length === 0){
        box.innerHTML = `<div class="empty">No products are liked ❤️</div>`;
        updateWishlistCount();
        return;
    }

    wishlist.forEach((item,index)=>{
        box.innerHTML += `
          <div class="card">
            <img src="${item.img}">
            <h3>${item.name}</h3>
            <p>₹${item.price}</p>

            <button class="add-cart-btn"
              onclick="addToCartFromWishlist('${item.name}',${item.price},'${item.img}')">
              Add to Cart
            </button>

            <i class="fa-solid fa-heart heart-icon"
              onclick="removeFromWishlist(${index})"></i>
          </div>
        `;
    });

    updateWishlistCount();
}

/* Remove from Wishlist */
function removeFromWishlist(idx){
    wishlist.splice(idx,1);
    localStorage.setItem("wishlist",JSON.stringify(wishlist));
    renderWishlist();
}

/* Add To Cart From Wishlist */
function addToCartFromWishlist(name,price,img){
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    let existing = cart.find(item => item.name === name);

    if(existing){
        existing.qty += 1;
    } else {
        cart.push({name, price, img, qty:1});
    }

    localStorage.setItem("cart", JSON.stringify(cart));

    alert(name + " added to cart 🛒");
}

/* Initial Load */
renderWishlist();
</script>
<br>
</div>
</body>

<?php    include_once('footer.php');    ?>
