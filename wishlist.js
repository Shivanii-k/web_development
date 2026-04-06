
function updateWishlistCount(){
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  document.getElementById("wishlistCount").innerText = wishlist.length;
}

function toggleWishlist(icon,name,price,img){
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  let index = wishlist.findIndex(item=>item.name===name);

  if(index>-1){
    wishlist.splice(index,1);
    icon.classList.remove("fa-solid","active");
    icon.classList.add("fa-regular");
  }else{
    wishlist.push({name,price,img});
    icon.classList.remove("fa-regular");
    icon.classList.add("fa-solid","active");
  }

  localStorage.setItem("wishlist",JSON.stringify(wishlist));
  updateWishlistCount();
}

/* Auto fill hearts on reload */
document.querySelectorAll(".wishlist-icon").forEach(icon=>{
  let name = icon.getAttribute("onclick").split("'")[1];
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  if(wishlist.some(item=>item.name===name)){
    icon.classList.remove("fa-regular");
    icon.classList.add("fa-solid","active");
  }
});

updateWishlistCount();




function toggleWishlist(icon,name,price,img){
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  let index = wishlist.findIndex(item=>item.name===name);

  if(index>-1){
    wishlist.splice(index,1);
    icon.classList.remove("fa-solid","active");
    icon.classList.add("fa-regular");
  }else{
    wishlist.push({name,price,img});
    icon.classList.remove("fa-regular");
    icon.classList.add("fa-solid","active");
  }

  localStorage.setItem("wishlist",JSON.stringify(wishlist));
  updateWishlistCount(); // update hearts/count on this page
}

// Notify other pages like index.html
window.dispatchEvent(new Event('storage'));


function toggleWishlist(icon,name,price,img){
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  let index = wishlist.findIndex(item=>item.name===name);

  if(index>-1){
    wishlist.splice(index,1);
    icon.classList.remove("fa-solid","active");
    icon.classList.add("fa-regular");
  }else{
    wishlist.push({name,price,img});
    icon.classList.remove("fa-regular");
    icon.classList.add("fa-solid","active");
  }

  localStorage.setItem("wishlist",JSON.stringify(wishlist));
  updateWishlistCount(); // update hearts/count on this page

  // 🔥 Live update index.html count
  window.dispatchEvent(new Event('storage'));
}


document.querySelectorAll(".wishlist-icon").forEach(icon=>{
  let name = icon.getAttribute("onclick").split("'")[1];
  let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
  if(wishlist.some(item=>item.name===name)){
    icon.classList.remove("fa-regular");
    icon.classList.add("fa-solid","active");
  }
});
