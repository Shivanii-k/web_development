<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Cart — Martigo</title>
<link rel="stylesheet" href="css/style.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --green-dark: #1b5e20;
  --green-mid:  #2e7d32;
  --green-lite: #43a047;
  --orange:     #f57c00;
  --orange-hover:#e65100;
  --bg:         #f0f4f2;
  --white:      #ffffff;
  --text:       #1a2420;
  --muted:      #5f7a70;
  --border:     #d6e4de;
  --danger:     #c62828;
  --radius:     14px;
  --cod-fee:    20;
}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Sora',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;}

/* ── HEADER ── */
header{
  background:linear-gradient(135deg,var(--green-dark),var(--green-lite));
  padding:18px 32px;
  display:flex;align-items:center;gap:14px;
  box-shadow:0 4px 20px rgba(0,0,0,.18);
}
header .logo{font-size:22px;font-weight:700;color:#fff;letter-spacing:-.3px;}
header .logo span{color:#a5d6a7;}
header .cart-badge{font-size:13px;color:#c8e6c9;margin-left:auto;font-family:'JetBrains Mono',monospace;}

/* ── LAYOUT ── */
.page{max-width:1160px;margin:36px auto;padding:0 20px;display:grid;grid-template-columns:1fr 360px;gap:28px;align-items:start;}

/* ── CART PANEL ── */
.cart-panel{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);overflow:hidden;}
.panel-head{
  padding:22px 28px 18px;
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;gap:12px;
}
.panel-head h2{font-size:18px;font-weight:700;}
.panel-head .item-count{font-size:13px;color:var(--muted);margin-left:auto;font-family:'JetBrains Mono',monospace;}

/* cart table */
.cart-table{width:100%;border-collapse:collapse;}
.cart-table th{
  background:#f8faf9;font-size:12px;color:var(--muted);
  text-transform:uppercase;letter-spacing:.7px;
  padding:14px 20px;text-align:left;
  border-bottom:1px solid var(--border);
}
.cart-table td{padding:18px 20px;border-bottom:1px solid var(--border);vertical-align:middle;}
.cart-table tr:last-child td{border-bottom:none;}
.cart-table tr:hover td{background:#f9fcfa;}

.prod-cell{display:flex;align-items:center;gap:14px;}
.prod-cell img{width:64px;height:64px;border-radius:10px;object-fit:cover;border:1px solid var(--border);}
.prod-name{font-size:14px;font-weight:600;line-height:1.4;}
.prod-cat{font-size:12px;color:var(--muted);margin-top:2px;}

.price-cell{font-family:'JetBrains Mono',monospace;font-size:14px;font-weight:500;color:var(--green-dark);}

/* qty control */
.qty-wrap{display:flex;align-items:center;gap:10px;}
.qty-btn{
  width:30px;height:30px;border-radius:8px;
  border:1px solid var(--border);background:var(--white);
  color:var(--green-dark);font-size:16px;cursor:pointer;
  display:flex;align-items:center;justify-content:center;
  transition:background .15s,border-color .15s;
}
.qty-btn:hover{background:var(--green-dark);color:#fff;border-color:var(--green-dark);}
.qty-num{min-width:24px;text-align:center;font-family:'JetBrains Mono',monospace;font-size:14px;font-weight:600;}

.subtotal-cell{font-family:'JetBrains Mono',monospace;font-size:14px;font-weight:700;color:var(--green-dark);}

.remove-btn{
  width:32px;height:32px;border-radius:8px;
  border:1px solid #ffcdd2;background:#fff5f5;
  color:var(--danger);cursor:pointer;
  display:flex;align-items:center;justify-content:center;
  transition:background .15s;
}
.remove-btn:hover{background:var(--danger);color:#fff;}

/* empty state */
.empty-state{padding:80px 40px;text-align:center;}
.empty-state .icon{font-size:56px;margin-bottom:16px;opacity:.35;}
.empty-state p{color:var(--muted);margin-bottom:24px;font-size:15px;}

/* ── SUMMARY SIDEBAR ── */
.summary-card{background:var(--white);border-radius:var(--radius);border:1px solid var(--border);padding:28px;}
.summary-card h3{font-size:16px;font-weight:700;margin-bottom:22px;}

.summary-line{display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid var(--border);font-size:14px;}
.summary-line:last-of-type{border-bottom:none;}
.summary-line .label{color:var(--muted);}
.summary-line .val{font-family:'JetBrains Mono',monospace;font-weight:600;}
.summary-line.total-line{font-size:18px;margin-top:10px;padding-top:18px;border-top:2px solid var(--green-mid);}
.summary-line.total-line .val{color:var(--green-dark);}

/* COD badge */
.cod-fee-row{display:none;background:#fff8e1;border-radius:8px;padding:10px 14px;font-size:13px;color:#6d4c00;margin:14px 0;align-items:center;gap:8px;}
.cod-fee-row.show{display:flex;}

/* actions */
.continue-btn,.checkout-btn{
  width:100%;padding:14px;border-radius:10px;
  font-family:'Sora',sans-serif;font-size:15px;font-weight:600;
  cursor:pointer;border:none;transition:background .18s,transform .1s;
}
.continue-btn{background:#f0f4f2;color:var(--muted);margin-bottom:12px;}
.continue-btn:hover{background:var(--border);}
.checkout-btn{background:var(--orange);color:#fff;}
.checkout-btn:hover{background:var(--orange-hover);}
.checkout-btn:active{transform:scale(.98);}

/* ══════════════════════════════
   MODAL
══════════════════════════════ */
.modal-overlay{
  display:none;position:fixed;inset:0;
  background:rgba(10,24,18,.65);z-index:900;
  padding:20px;overflow-y:auto;
  align-items:flex-start;justify-content:center;
}
.modal-overlay.open{display:flex;}
.modal-box{
  background:var(--white);border-radius:20px;
  width:100%;max-width:520px;margin:auto;
  padding:32px;position:relative;
  animation:slideUp .25s ease;
}
@keyframes slideUp{from{opacity:0;transform:translateY(24px);}to{opacity:1;transform:translateY(0);}}
.modal-close{
  position:absolute;top:16px;right:16px;
  width:32px;height:32px;border-radius:8px;
  background:#f0f4f2;border:none;cursor:pointer;
  font-size:18px;color:var(--muted);display:flex;align-items:center;justify-content:center;
}
.modal-close:hover{background:var(--border);}
.modal-box h2{font-size:20px;font-weight:700;margin-bottom:6px;}
.modal-box .subtitle{font-size:13px;color:var(--muted);margin-bottom:28px;}

/* form */
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.form-group{margin-bottom:16px;}
.form-group label{display:block;font-size:13px;font-weight:600;color:var(--muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:.5px;}
.form-group input,.form-group textarea,.form-group select{
  width:100%;padding:11px 14px;
  border:1.5px solid var(--border);border-radius:10px;
  font-family:'Sora',sans-serif;font-size:14px;
  background:var(--white);color:var(--text);
  transition:border-color .15s,box-shadow .15s;outline:none;
}
.form-group input:focus,.form-group textarea:focus{
  border-color:var(--green-mid);
  box-shadow:0 0 0 3px rgba(46,125,50,.12);
}
.form-group textarea{resize:vertical;min-height:80px;}

/* payment selector */
.pay-options{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px;}
.pay-option{
  padding:14px 16px;border-radius:12px;
  border:2px solid var(--border);cursor:pointer;
  transition:border-color .15s,background .15s;
  text-align:center;
}
.pay-option:hover{border-color:var(--green-mid);}
.pay-option.selected{border-color:var(--green-mid);background:#f0faf2;}
.pay-option input[type=radio]{display:none;}
.pay-option .pay-icon{font-size:24px;margin-bottom:6px;}
.pay-option .pay-label{font-size:13px;font-weight:600;}
.pay-option .pay-sub{font-size:11px;color:var(--muted);margin-top:2px;}

/* fee notice */
.fee-notice{
  background:#fff8e1;border:1px solid #ffe082;border-radius:10px;
  padding:12px 16px;font-size:13px;color:#5d4037;
  display:none;margin-bottom:16px;gap:8px;align-items:flex-start;
}
.fee-notice.show{display:flex;}

/* QR section */
.qr-section{
  text-align:center;display:none;
  background:#f8faf9;border-radius:12px;padding:22px;
  margin-bottom:16px;
}
.qr-section.show{display:block;}
.qr-section h4{font-size:14px;font-weight:700;margin-bottom:4px;color:var(--green-dark);}
.qr-amount{font-size:24px;font-weight:700;font-family:'JetBrains Mono',monospace;color:var(--green-dark);margin:10px 0;}
.qr-section img{width:180px;height:180px;border-radius:10px;border:1px solid var(--border);}
.upi-id{font-size:12px;color:var(--muted);margin-top:10px;font-family:'JetBrains Mono',monospace;}

/* UPI app buttons */
.upi-apps{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin:14px 0 4px;}
.upi-app-btn{
  padding:9px 16px;border-radius:8px;border:1.5px solid var(--border);
  background:var(--white);font-size:13px;font-weight:600;cursor:pointer;
  display:flex;align-items:center;gap:7px;
  transition:border-color .15s,background .15s;text-decoration:none;color:var(--text);
}
.upi-app-btn:hover{border-color:var(--green-mid);background:#f0faf2;}
.upi-app-btn img{width:20px;height:20px;border-radius:4px;}

/* modal order summary */
.modal-order-summary{background:#f8faf9;border-radius:10px;padding:14px 16px;margin-bottom:20px;font-size:14px;}
.mos-row{display:flex;justify-content:space-between;padding:4px 0;}
.mos-row.total{font-weight:700;font-size:16px;color:var(--green-dark);border-top:1px solid var(--border);margin-top:6px;padding-top:10px;}
.mos-val{font-family:'JetBrains Mono',monospace;}

/* submit */
.place-order-btn{
  width:100%;padding:15px;border-radius:12px;
  background:var(--green-mid);color:#fff;
  font-family:'Sora',sans-serif;font-size:16px;font-weight:700;
  border:none;cursor:pointer;
  transition:background .18s,transform .1s;
  display:flex;align-items:center;justify-content:center;gap:10px;
}
.place-order-btn:hover{background:var(--green-dark);}
.place-order-btn:active{transform:scale(.98);}
.place-order-btn .spinner{display:none;width:18px;height:18px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;}
@keyframes spin{to{transform:rotate(360deg);}}

/* success overlay */
.success-screen{display:none;text-align:center;padding:20px 0;}
.success-screen .check{
  width:72px;height:72px;border-radius:50%;
  background:#e8f5e9;margin:0 auto 20px;
  display:flex;align-items:center;justify-content:center;font-size:34px;
}
.success-screen h3{font-size:20px;font-weight:700;color:var(--green-dark);}
.success-screen p{color:var(--muted);font-size:14px;margin:8px 0 24px;}
.success-screen .order-num{font-family:'JetBrains Mono',monospace;font-size:16px;font-weight:700;color:var(--green-dark);}

/* ── responsive ── */
@media(max-width:800px){
  .page{grid-template-columns:1fr;}
  .form-row{grid-template-columns:1fr;}
  .cart-table th:nth-child(3),.cart-table td:nth-child(3){display:none;}
}
</style>
</head>
<body>

<header>
  <div class="logo">Mart<span>igo</span></div>
  <span class="cart-badge" id="headerBadge"></span>
</header>

<div class="page">
  <!-- CART PANEL -->
  <div class="cart-panel">
    <div class="panel-head">
      <h2>Shopping Cart</h2>
      <span class="item-count" id="itemCount"></span>
    </div>
    <div id="cartBox"></div>
  </div>

  <!-- SUMMARY SIDEBAR -->
  <div id="summaryCard" class="summary-card" style="display:none;">
    <h3>Price Details</h3>
    <div class="summary-line"><span class="label">Subtotal</span><span class="val" id="sSubtotal">₹0</span></div>
    <div class="summary-line"><span class="label">Shipping</span><span class="val" style="color:#2e7d32;">FREE</span></div>
    <div id="codFeeRow" class="cod-fee-row">
      <i class="fa-solid fa-circle-info"></i>
      <span>₹20 Cash Handling fee added for COD</span>
    </div>
    <div class="summary-line total-line"><span class="label">Total</span><span class="val" id="sTotal">₹0</span></div>
    <button class="continue-btn" onclick="window.location.href='index.php'">← Continue Shopping</button>
    <button class="checkout-btn" onclick="openCheckout()">Proceed to Checkout →</button>
  </div>
</div>

<!-- ═══════════════════════════════
     CHECKOUT MODAL
═══════════════════════════════ -->
<div id="checkoutModal" class="modal-overlay">
<div class="modal-box">
  <button class="modal-close" onclick="closeModal()">✕</button>
  
  <!-- FORM VIEW -->
  <div id="formView">
    <h2>Checkout</h2>
    <p class="subtitle">Fill in your details to complete the order</p>

    <!-- Order mini-summary -->
    <div class="modal-order-summary">
      <div class="mos-row"><span>Cart total</span><span class="mos-val" id="mosCart">₹0</span></div>
      <div class="mos-row"><span id="mosFeeLbl" style="display:none;">COD fee</span><span class="mos-val" id="mosFee" style="display:none;">+₹20</span></div>
      <div class="mos-row total"><span>You pay</span><span class="mos-val" id="mosTotal">₹0</span></div>
    </div>

    <!-- payment selection FIRST so fee logic drives total -->
    <div style="margin-bottom:18px;">
      <div style="font-size:13px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;">Payment Method</div>
      <div class="pay-options">
        <label class="pay-option" id="optCOD">
          <input type="radio" name="payment" value="cod" onchange="onPaymentChange()">
          <div class="pay-icon">💵</div>
          <div class="pay-label">Cash on Delivery</div>
          <div class="pay-sub">+₹20 handling fee</div>
        </label>
        <label class="pay-option" id="optUPI">
          <input type="radio" name="payment" value="upi" onchange="onPaymentChange()">
          <div class="pay-icon">📲</div>
          <div class="pay-label">UPI / Online</div>
          <div class="pay-sub">No extra charges</div>
        </label>
      </div>
    </div>

    <!-- COD fee notice -->
    <div class="fee-notice" id="feeNotice">
      <i class="fa-solid fa-triangle-exclamation" style="margin-top:2px;color:#e65100;"></i>
      <span>A ₹20 cash-handling fee is added for Cash on Delivery orders.</span>
    </div>

    <!-- QR / UPI apps -->
    <div class="qr-section" id="qrSection">
      <h4>Scan & Pay</h4>
      <div class="qr-amount" id="qrAmount">₹0</div>
      <img src="image/qr.jpeg" alt="UPI QR Code">
      <div class="upi-id">UPI: 8459112473@axl</div>
      <div class="upi-apps">
        <a id="gpayLink" class="upi-app-btn" href="#" onclick="openUPI('gpay',event)">
          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f2/Google_Pay_Logo.svg/64px-Google_Pay_Logo.svg.png" onerror="this.style.display='none'">
          Google Pay
        </a>
        <a id="phonpeLink" class="upi-app-btn" href="#" onclick="openUPI('phonepe',event)">
          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/71/PhonePe_Logo.svg/64px-PhonePe_Logo.svg.png" onerror="this.style.display='none'">
          PhonePe
        </a>
        <a id="paytmLink" class="upi-app-btn" href="#" onclick="openUPI('paytm',event)">
          <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/4/42/Paytm_logo.png/64px-Paytm_logo.png" onerror="this.style.display='none'">
          Paytm
        </a>
      </div>
      <p style="font-size:12px;color:var(--muted);margin-top:8px;">Or tap an app above to pay directly</p>
    </div>



    <!-- customer details -->
    <div class="form-row">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" id="f_name" placeholder="User name " required>
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="tel" id="f_phone" placeholder="Phone number" required>
      </div>
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="email" id="f_email" placeholder="you@email.com" required>
    </div>
    <div class="form-group">
      <label>Delivery Address</label>
      <textarea id="f_address" placeholder="House No., Street, City, State, PIN" required></textarea>
    </div>

    <button class="place-order-btn" id="placeBtn" onclick="placeOrder()">
      <span id="btnText">Place Order</span>
      <div class="spinner" id="btnSpinner"></div>
    </button>
  </div>

  <!-- SUCCESS VIEW -->
  <div id="successView" class="success-screen">
    <div class="check">✅</div>
    <h3>Order Placed!</h3>
    <p>Thank you. Your order has been confirmed.</p>
    <div class="order-num" id="orderNum"></div>
    <button class="checkout-btn" style="width:100%;margin-top:24px;" onclick="goHome()">Continue Shopping</button>
  </div>
</div>
</div>

<script>
/* ════════════════════════════
   CART STATE
════════════════════════════ */
let cart = JSON.parse(localStorage.getItem("cart")) || [];
const COD_FEE = 20;

function cartTotal(){
  return cart.reduce((s,i)=>s+(i.price*(i.qty||1)),0);
}

/* ════════════════════════════
   RENDER CART
════════════════════════════ */
function renderCart(){
  const box = document.getElementById("cartBox");
  const sumCard = document.getElementById("summaryCard");
  document.getElementById("headerBadge").textContent = cart.length
    ? cart.length+" item"+(cart.length>1?"s":"")+" in cart" : "";
  document.getElementById("itemCount").textContent = cart.length
    ? cart.length+" item"+(cart.length>1?"s":"") : "";

  if(cart.length===0){
    box.innerHTML=`<div class="empty-state">
      <div class="icon">🛒</div>
      <p>Your cart is empty</p>
      <button class="checkout-btn" style="width:200px;margin:0 auto;" onclick="window.location.href='index.php'">Shop Now</button>
    </div>`;
    sumCard.style.display="none";
    return;
  }
  sumCard.style.display="block";

  let rows = cart.map((item,i)=>{
    const sub = item.price*(item.qty||1);
    return `<tr>
      <td>
        <div class="prod-cell">
          <img src="${item.img||'https://via.placeholder.com/64'}" alt="${item.name}">
          <div>
            <div class="prod-name">${item.name}</div>
            <div class="prod-cat">${item.category||''}</div>
          </div>
        </div>
      </td>
      <td><span class="price-cell">₹${item.price}</span></td>
      <td>
        <div class="qty-wrap">
          <button class="qty-btn" onclick="changeQty(${i},-1)">−</button>
          <span class="qty-num">${item.qty||1}</span>
          <button class="qty-btn" onclick="changeQty(${i},1)">+</button>
        </div>
      </td>
      <td><span class="subtotal-cell">₹${sub}</span></td>
      <td>
        <button class="remove-btn" onclick="removeItem(${i})" title="Remove">
          <i class="fa-solid fa-trash" style="font-size:13px;"></i>
        </button>
      </td>
    </tr>`;
  }).join('');

  box.innerHTML=`<table class="cart-table">
    <thead><tr>
      <th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th><th></th>
    </tr></thead>
    <tbody>${rows}</tbody>
  </table>`;

  updateSummary();
}

function updateSummary(){
  const total = cartTotal();
  document.getElementById("sSubtotal").textContent="₹"+total;
  // COD fee shown only if COD selected
  const payment = document.querySelector('input[name="payment"]:checked')?.value;
  const fee = payment==="cod" ? COD_FEE : 0;
  document.getElementById("codFeeRow").classList.toggle("show", fee>0);
  document.getElementById("sTotal").textContent="₹"+(total+fee);
}

function changeQty(i,v){
  if(!cart[i].qty) cart[i].qty=1;
  cart[i].qty+=v;
  if(cart[i].qty<=0) cart.splice(i,1);
  save();
  renderCart();
}
function removeItem(i){ cart.splice(i,1); save(); renderCart(); }
function save(){ localStorage.setItem("cart",JSON.stringify(cart)); }

/* ════════════════════════════
   MODAL
════════════════════════════ */
function openCheckout(){
  if(cart.length===0){alert("Cart is empty.");return;}
  document.getElementById("checkoutModal").classList.add("open");
  document.body.style.overflow="hidden";
  document.getElementById("formView").style.display="block";
  document.getElementById("successView").style.display="none";
  refreshModalSummary();
}
function closeModal(){
  document.getElementById("checkoutModal").classList.remove("open");
  document.body.style.overflow="auto";
}
window.addEventListener("click",e=>{
  if(e.target===document.getElementById("checkoutModal")) closeModal();
});

function refreshModalSummary(){
  const base = cartTotal();
  const payment = document.querySelector('input[name="payment"]:checked')?.value;
  const fee = payment==="cod" ? COD_FEE : 0;
  const total = base + fee;

  document.getElementById("mosCart").textContent="₹"+base;
  document.getElementById("mosFee").textContent="+₹"+COD_FEE;
  const showFee = fee>0;
  document.getElementById("mosFeeLbl").style.display = showFee?"":"none";
  document.getElementById("mosFee").style.display     = showFee?"":"none";
  document.getElementById("mosTotal").textContent="₹"+total;
  document.getElementById("qrAmount").textContent="₹"+total;

  // update UPI deep links
  const upiId = "8459112473@axl";
  const note  = encodeURIComponent("Martigo Order");
  const amt   = total;
  document.getElementById("gpayLink").dataset.url=
    `gpay://upi/pay?pa=${upiId}&pn=Martigo&am=${amt}&cu=INR&tn=${note}`;
  document.getElementById("phonpeLink").dataset.url=
    `phonepe://pay?pa=${upiId}&pn=Martigo&am=${amt}&cu=INR&tn=${note}`;
  document.getElementById("paytmLink").dataset.url=
    `paytmmp://pay?pa=${upiId}&pn=Martigo&am=${amt}&cu=INR&tn=${note}`;

  // UPI intent fallback
  const upiIntent = `upi://pay?pa=${upiId}&pn=Martigo&am=${amt}&cu=INR&tn=${note}`;
  document.getElementById("gpayLink").href    = upiIntent;
  document.getElementById("phonpeLink").href  = upiIntent;
  document.getElementById("paytmLink").href   = upiIntent;
}

function openUPI(app, e){
  e.preventDefault(); // click default रोक

  const base = cartTotal();
  const amt = base; // UPI = no extra fee
  const upiId = "8459112473@axl";
  const note  = encodeURIComponent("Martigo Order");

  // Android intent links (PhonePe, GPay, Paytm)
  const intentLinks = {
    gpay: `intent://upi/pay?pa=${upiId}&pn=Martigo&am=${amt}&cu=INR&tn=${note}#Intent;scheme=gpay;package=com.google.android.apps.nbu.paisa.user;end;`,
    phonepe: `intent://pay?pa=${upiId}&pn=Martigo&am=${amt}&cu=INR&tn=${note}#Intent;scheme=upi;package=com.phonepe.app;end;`,
    paytm: `intent://pay?pa=${upiId}&pn=Martigo&am=${amt}&cu=INR&tn=${note}#Intent;scheme=upi;package=net.one97.paytm;end;`
  };

  // Generic fallback for iOS / unsupported browsers
  const fallback = `upi://pay?pa=${upiId}&pn=Martigo&am=${amt}&cu=INR&tn=${note}`;

  // Open intent link if defined, else fallback
  window.location.href = intentLinks[app] || fallback;
}


/* ════════════════════════════
   PAYMENT SELECTION
════════════════════════════ */


function onPaymentChange(){
  const val = document.querySelector('input[name="payment"]:checked')?.value;
  document.getElementById("optCOD").classList.toggle("selected", val==="cod");
  document.getElementById("optUPI").classList.toggle("selected", val==="upi");
  document.getElementById("feeNotice").classList.toggle("show", val==="cod");
  document.getElementById("qrSection").classList.toggle("show", val==="upi"); // QR shows for UPI
  refreshModalSummary();
  updateSummary();
}

/* ════════════════════════════
   PLACE ORDER → PHP
════════════════════════════ */
function placeOrder(){
  const name    = document.getElementById("f_name").value.trim();
  const phone   = document.getElementById("f_phone").value.trim();
  const email   = document.getElementById("f_email").value.trim();
  const address = document.getElementById("f_address").value.trim();
  const payment = document.querySelector('input[name="payment"]:checked')?.value;

  if(!name||!phone||!email||!address){alert("Please fill all fields.");return;}
  if(!payment){alert("Please select a payment method.");return;}
  if(!/^\d{10}$/.test(phone)){alert("Enter a valid 10-digit phone number.");return;}

  const base  = cartTotal();
  const fee   = payment==="cod" ? COD_FEE : 0;
  const total = base + fee;

  const btn = document.getElementById("placeBtn");
  document.getElementById("btnText").textContent="Placing Order…";
  document.getElementById("btnSpinner").style.display="block";
  btn.disabled=true;

  const fd = new FormData();
  fd.append("name",    name);
  fd.append("phone",   phone);
  fd.append("email",   email);
  fd.append("address", address);
  fd.append("payment", payment);
  fd.append("cart",    JSON.stringify(cart));
  fd.append("subtotal",base);
  fd.append("cod_fee", fee);
  fd.append("total",   total);

  fetch("place_order.php",{method:"POST",body:fd})
  .then(r=>r.json())
  .then(res=>{
    if(res.status==="success"){
      localStorage.removeItem("cart");
      cart=[];
      renderCart();
      document.getElementById("formView").style.display="none";
      document.getElementById("successView").style.display="block";
      document.getElementById("orderNum").textContent="#"+res.order_id;
    }else{
      alert("Error: "+res.message);
    }
  })
  .catch(err=>alert("Network error: "+err))
  .finally(()=>{
    document.getElementById("btnText").textContent="Place Order";
    document.getElementById("btnSpinner").style.display="none";
    btn.disabled=false;
  });
}

function goHome(){
  closeModal();
  window.location.href="index.php";
}

/* ════════════════════════════
   INIT
════════════════════════════ */
renderCart();
</script>

<?php include_once('footer.php'); ?>
</body>
</html>