<?php    include_once('header.php');    ?>

<!-- HERO -->
<section class="about-hero">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>About Martigo</h1>
    <p>Fresh • Trusted • Delivered with Care</p>
  </div>
</section>

<!-- ABOUT -->
<section class="about-section">
  <div class="about-container">

    <div class="about-text">
  <span class="tag">WHO WE ARE</span>
  <h2>Your Daily Grocery Partner</h2>

  <p>
    <strong>Martigo</strong> was created with one simple goal — to make everyday grocery
    shopping faster, easier, and more affordable for modern families.
    We understand that your time matters, and that’s why we bring fresh,
    high-quality essentials straight to your doorstep.
    From farm-fresh vegetables and seasonal fruits to dairy, frozen foods,
    pantry staples, beverages, and household essentials — we carefully
    select every product to ensure freshness, safety, and value.
    We work closely with trusted farmers and suppliers to deliver
    groceries that meet the highest quality standards while supporting
    local communities.
    With easy ordering, secure payments, fast delivery, and friendly
    customer support, Martigo is more than just a grocery store —
    we’re your everyday shopping partner.
  </p>

  <a href="shop.php" class="about-btn">Shop Now</a>
</div>


  </div>
</section>

<div class="Testimonials_title">
  <h1 style="text-align:center;">
    <u class="vmv"><b>Testimonials</b></u>
  </h1>
</div>

<div class="Testimonials">
  <div class="container containerr">
    <div class="slider-wrapper">

      <button id="prev-slide" class="slide-button">❮</button>

      <ul class="image-list">

        <li class="image-item Testimonials_view">
  <img src="https://static.vecteezy.com/system/resources/previews/002/002/257/non_2x/beautiful-woman-avatar-character-icon-free-vector.jpg" class="Testimonials_img">
  <h4>Ankita R., Mumbai</h4>
  <p>Working Professional</p>
  ⭐⭐⭐⭐⭐
  <p>"Martigo makes grocery shopping so easy! Fresh products and super fast delivery."</p>
</li>

<li class="image-item Testimonials_view">
  <img src="https://tse2.mm.bing.net/th/id/OIP.TwnIiXHy-o3JnavMm1uEeQAAAA" class="Testimonials_img">
  <h4>Deepa K.</h4>
  <p>Home Maker</p>
  ⭐⭐⭐⭐⭐
  <p>"I love the variety of products on Martigo. Everything from fruits to snacks in one place."</p>
</li>

<li class="image-item Testimonials_view">
  <img src="https://static.vecteezy.com/system/resources/previews/001/921/774/non_2x/beautiful-woman-red-hair-in-frame-circular-avatar-character-free-vector.jpg" class="Testimonials_img">
  <h4>Kritika V.</h4>
  <p>Student, Pune</p>
  ⭐⭐⭐⭐⭐
  <p>"Affordable prices and quick delivery. Martigo is my go-to site for groceries!"</p>
</li>

<li class="image-item Testimonials_view">
  <img src="https://cdn0.iconfinder.com/data/icons/avatar-78/128/12-512.png" class="Testimonials_img">
  <h4>Aditya S.</h4>
  <p>IT Professional</p>
  ⭐⭐⭐⭐⭐
  <p>"The quality of fruits and vegetables from Martigo is always fresh and reliable."</p>
</li>

<li class="image-item Testimonials_view">
  <img src="https://static.vecteezy.com/system/resources/previews/002/002/257/non_2x/beautiful-woman-avatar-character-icon-free-vector.jpg" class="Testimonials_img">
  <h4>Minal D.</h4>
  <p>Fitness Trainer</p>
  ⭐⭐⭐⭐⭐
  <p>"Martigo saves me so much time. Great products, smooth ordering, and quick service!"</p>
</li>

      </ul>

      <button id="next-slide" class="slide-button">❯</button>

    </div>

    <div class="slider-scrollbar">
      <div class="scrollbar-track">
        <div class="scrollbar-thumb"></div>
      </div>
    </div>
  </div>
</div>



<!-- WHY US -->
<section class="why-section">
  <h2>Why Customers Love Martigo</h2>

  <div class="why-box">

    <div class="why-card">
      <i class="fa-solid fa-leaf"></i>
      <h4>Fresh & Hygienic</h4>
      <p>Direct sourcing from trusted vendors</p>
    </div>

    <div class="why-card">
      <i class="fa-solid fa-truck-fast"></i>
      <h4>Lightning Fast Delivery</h4>
      <p>Same-day delivery available</p>
    </div>

    <div class="why-card">
      <i class="fa-solid fa-wallet"></i>
      <h4>Best Value</h4>
      <p>Affordable pricing every day</p>
    </div>

    <div class="why-card">
      <i class="fa-solid fa-shield-heart"></i>
      <h4>Trusted & Secure</h4>
      <p>Safe payments & easy returns</p>
    </div>

  </div>
</section>

<section class="about-cta">
  <h2>Experience Smart Grocery Shopping</h2>
  <p>Join thousands of happy families using Martigo</p>
  <a href="shop.php" class="cta-btn">Start Shopping</a>
</section>

<br>
<!-- MAP -->
<div>
  <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d7564.785094026015!2d73.93379793662034!3d18.55633313017637!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sgrocey%20mart!5e0!3m2!1sen!2sin!4v1768411351023!5m2!1sen!2sin"
    width="100%" height="450" style="border:0;" allowfullscreen=""
    loading="lazy"></iframe>
</div>

<?php    include_once('footer.php');    ?>

<script>
const initSlider = () => {
  const imageList = document.querySelector(".image-list");
  const slideButtons = document.querySelectorAll(".slide-button");
  const scrollbarThumb = document.querySelector(".scrollbar-thumb");
  const scrollbarTrack = document.querySelector(".scrollbar-track");

  const maxScrollLeft = imageList.scrollWidth - imageList.clientWidth;

  // Button click
  slideButtons.forEach(button => {
    button.addEventListener("click", () => {
      const direction = button.id === "prev-slide" ? -1 : 1;
      imageList.scrollBy({
        left: 350 * direction,
        behavior: "smooth"
      });
    });
  });

  // Show / Hide buttons
  const handleButtons = () => {
    document.getElementById("prev-slide").style.display =
      imageList.scrollLeft <= 0 ? "none" : "block";

    document.getElementById("next-slide").style.display =
      imageList.scrollLeft >= maxScrollLeft ? "none" : "block";
  };

  // Scrollbar update
  const updateThumb = () => {
    const thumbPosition =
      (imageList.scrollLeft / maxScrollLeft) *
      (scrollbarTrack.clientWidth - scrollbarThumb.offsetWidth);

    scrollbarThumb.style.left = thumbPosition + "px";
  };

  imageList.addEventListener("scroll", () => {
    handleButtons();
    updateThumb();
  });
};

window.addEventListener("load", initSlider);
</script>



</body>
</html>