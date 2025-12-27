<?php
	include_once('header.php');
	?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Restaurant</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Restaurant</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

  
       

    <!-- Menu Section -->
    <section id="menu" class="menu section">
                 
				 <?php
include_once('header.php');

// Define menu items array (ensure it's defined before using)
$menu_items = [
    'starter' => [
        ['name' => 'Bruschetta Trio', 'price' => 299],
        ['name' => 'Calamari Fritti', 'price' => 149]
    ],
    'main' => [
        ['name' => 'Margherita Pizza', 'price' => 239],
        ['name' => 'Spaghetti Carbonara', 'price' => 699],
        ['name' => 'Wild Mushroom Risotto', 'price' => 499],
        ['name' => 'Braised Lamb Shank', 'price' => 599]
    ],
    'dessert' => [
        ['name' => 'Chocolate Lava Cake', 'price' => 99],
        ['name' => 'Tiramisu', 'price' => 149]
    ],
    'drinks' => [
        ['name' => 'Signature Cocktail', 'price' => 79],
        ['name' => 'Berry Smoothie', 'price' => 49]
    ]
];
?>


  <!-- Order Food Form -->

  <section id="order-food" class="order-food section">
    <div class="container" data-aos="fade-up">
      <div class="section-title">
        <span class="description-title">Order Now</span>
        <h2>Order Your Favorite Dish</h2>
        <p>Select your food items from our menu and place your order easily.</p>
      </div>

      <!-- Order Form -->
<form action="process_order.php" method="POST" class="order-form mx-auto" style="max-width: 900px;">
  <div class="row g-2">

    <div class="col-md-6">
      <input type="text" name="name" class="form-control" placeholder="Your Name" required>
    </div>

    <div class="col-md-6">
      <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>

    <div class="col-md-6">
      <input type="text" name="phone" class="form-control" placeholder="Phone" required>
    </div>

    <div class="col-md-6">
      <input type="text" name="address" class="form-control" placeholder="Address" required>
    </div>

    <!-- STATIC DROPDOWNS (NO PHP) -->

    <!-- Starter -->
    <div class="col-md-6">
      <select name="starter" class="form-select item-select">
        <option value="" data-price="0">Select Starter</option>
        <option value="Bruschetta Trio" data-price="299">Bruschetta Trio - ₹299</option>
        <option value="Calamari Fritti" data-price="149">Calamari Fritti - ₹149</option>
      </select>
    </div>

    <!-- Main Course -->
    <div class="col-md-6">
      <select name="main" class="form-select item-select">
        <option value="" data-price="0">Select Main</option>
        <option value="Margherita Pizza" data-price="239">Margherita Pizza - ₹239</option>
        <option value="Spaghetti Carbonara" data-price="699">Spaghetti Carbonara - ₹699</option>
        <option value="Wild Mushroom Risotto" data-price="499">Wild Mushroom Risotto - ₹499</option>
        <option value="Braised Lamb Shank" data-price="599">Braised Lamb Shank - ₹599</option>
      </select>
    </div>

    <!-- Dessert -->
    <div class="col-md-6">
      <select name="dessert" class="form-select item-select">
        <option value="" data-price="0">Select Dessert</option>
        <option value="Chocolate Lava Cake" data-price="99">Chocolate Lava Cake - ₹99</option>
        <option value="Tiramisu" data-price="149">Tiramisu - ₹149</option>
      </select>
    </div>

    <!-- Drinks -->
    <div class="col-md-6">
      <select name="drinks" class="form-select item-select">
        <option value="" data-price="0">Select Drink</option>
        <option value="Signature Cocktail" data-price="79">Signature Cocktail - ₹79</option>
        <option value="Berry Smoothie" data-price="49">Berry Smoothie - ₹49</option>
      </select>
    </div>

    <div class="col-12">
      <textarea name="notes" class="form-control" rows="2" placeholder="Any special requests?"></textarea>
    </div>

    <div class="col-12 text-end">
      <h5>Total: ₹<span id="total-cost">0.00</span></h5>
    </div>

    <div class="col-12 text-center">
      <button type="submit" class="btn btn-primary">Place Order</button>
    </div>

  </div>
</form>

<!-- SAFE CSS (AFFECTS ONLY .order-form) -->
<style>
  .order-form .form-control,
  .order-form .form-select,
  .order-form textarea {
    font-size: 0.9rem;
    padding: 0.45rem 0.65rem;
    background: #fafffa;
    border: 1px solid #b7e4c7;
    border-radius: 8px;
  }

  .order-form .form-control:focus,
  .order-form .form-select:focus {
    border-color: #52b788;
    box-shadow: 0 0 5px rgba(82,183,136,0.5);
  }

  .order-form textarea {
    height: 80px;
  }

  .order-form .btn {
    padding: 0.45rem 1.2rem;
    background: #52b788;
    border: none;
    border-radius: 8px;
  }

  .order-form .btn:hover {
    background: #40916c;
  }
</style>

<!-- PRICE CALCULATOR -->
<script>
  const selects = document.querySelectorAll('.item-select');
  const totalCostEl = document.getElementById('total-cost');

  function calculateTotal() {
    let total = 0;
    selects.forEach(sel => {
      total += parseFloat(sel.selectedOptions[0].dataset.price || 0);
    });
    totalCostEl.textContent = total.toFixed(2);
  }

  selects.forEach(sel => sel.addEventListener('change', calculateTotal));
</script>





				 
				 
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span class="description-title">Menu</span>
        <h2>Menu</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <div class="menu-filters isotope-filters mb-5">
            <ul>
              <li data-filter="*" class="filter-active">All</li>
              <li data-filter=".filter-starters">Starters</li>
              <li data-filter=".filter-main">Main Courses</li>
              <li data-filter=".filter-dessert">Desserts</li>
              <li data-filter=".filter-drinks">Drinks</li>
            </ul>
          </div>

          <div class="menu-container isotope-container row gy-4">

            <!-- Regular Menu Items -->
            <div class="col-lg-6 isotope-item filter-starters">
              <div class="menu-item d-flex align-items-center gap-4">
                <img src="assets/img/restaurant/starter-2.webp" alt="Starter" class="menu-img img-fluid rounded-3">
                <div class="menu-content">
                  <h5>Bruschetta Trio <span class="menu-tag">Vegetarian</span></h5>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit curabitur sed.</p>
                  <div class="price">$8.95</div>
                </div>
              </div>
            </div>

            <div class="col-lg-6 isotope-item filter-starters">
              <div class="d-flex menu-item align-items-center gap-4">
                <img src="assets/img/restaurant/starter-5.webp" alt="Starter" class="menu-img img-fluid rounded-3">
                <div class="menu-content">
                  <h5>Calamari Fritti <span class="menu-tag">Seafood</span></h5>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit curabitur sed.</p>
                  <div class="price">$10.95</div>
                </div>
              </div>
            </div>

            <div class="col-lg-6 isotope-item filter-main">
              <div class="d-flex menu-item align-items-center gap-4">
                <img src="assets/img/restaurant/main-1.webp" alt="Main Course" class="menu-img img-fluid rounded-3">
                <div class="menu-content">
                  <h5>Wild Mushroom Risotto <span class="menu-tag">Vegetarian</span></h5>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit curabitur sed.</p>
                  <div class="price">₹499</div>
                </div>
              </div>
            </div>

            <div class="col-lg-6 isotope-item filter-main">
              <div class="d-flex menu-item align-items-center gap-4">
                <img src="assets/img/restaurant/main-4.webp" alt="Main Course" class="menu-img img-fluid rounded-3">
                <div class="menu-content">
                  <h5>Braised Lamb Shank <span class="menu-tag">Chef's Choice</span></h5>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit curabitur sed.</p>
                  <div class="price">$26.95</div>
                </div>
              </div>
            </div>

            <div class="col-lg-6 isotope-item filter-dessert">
              <div class="d-flex menu-item align-items-center gap-4">
                <img src="assets/img/restaurant/dessert-2.webp" alt="Dessert" class="menu-img img-fluid rounded-3">
                <div class="menu-content">
                  <h5>Chocolate Lava Cake <span class="menu-tag">Gluten Free</span></h5>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit curabitur sed.</p>
                  <div class="price">$9.95</div>
                </div>
              </div>
            </div>

            <div class="col-lg-6 isotope-item filter-dessert">
              <div class="d-flex menu-item align-items-center gap-4">
                <img src="assets/img/restaurant/dessert-7.webp" alt="Dessert" class="menu-img img-fluid rounded-3">
                <div class="menu-content">
                  <h5>Tiramisu <span class="menu-tag">Classic</span></h5>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit curabitur sed.</p>
                  <div class="price">$8.95</div>
                </div>
              </div>
            </div>

            <div class="col-lg-6 isotope-item filter-drinks">
              <div class="d-flex menu-item align-items-center gap-4">
                <img src="assets/img/restaurant/drink-3.webp" alt="Drink" class="menu-img img-fluid rounded-3">
                <div class="menu-content">
                  <h5>Signature Cocktail <span class="menu-tag">Alcoholic</span></h5>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit curabitur sed.</p>
                  <div class="price">$12.95</div>
                </div>
              </div>
            </div>

            <div class="col-lg-6 isotope-item filter-drinks">
              <div class="d-flex menu-item align-items-center gap-4">
                <img src="assets/img/restaurant/drink-8.webp" alt="Drink" class="menu-img img-fluid rounded-3">
                <div class="menu-content">
                  <h5>Berry Smoothie <span class="menu-tag">Non-Alcoholic</span></h5>
                  <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit curabitur sed.</p>
                  <div class="price">$7.95</div>
                </div>
              </div>
            </div>
          </div>

        </div>

        <div class="text-center mt-5" data-aos="fade-up">
          <a href="#" class="download-menu">
            <i class="bi bi-file-earmark-pdf"></i> Download Full Menu
          </a>
        </div>

        <!-- Chef's Specials -->
        <div class="col-12 mt-5" data-aos="fade-up">
          <div class="specials-badge">
            <span><i class="bi bi-award"></i> Chef's Specials</span>
          </div>
          <div class="specials-container">
            <div class="row g-4">
              <div class="col-md-6">
                <div class="menu-item special-item">
                  <div class="menu-item-img">
                    <img src="assets/img/restaurant/main-3.webp" alt="Special Dish" class="img-fluid">
                    <div class="menu-item-badges">
                      <span class="badge-special">Special</span>
                      <span class="badge-vegan">Vegan</span>
                    </div>
                  </div>
                  <div class="menu-item-content">
                    <h4>Mediterranean Grilled Salmon</h4>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent ut aliquam metus. Vivamus fermentum magna quis.</p>
                    <div class="menu-item-price">$24.99</div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="menu-item special-item">
                  <div class="menu-item-img">
                    <img src="assets/img/restaurant/main-7.webp" alt="Special Dish" class="img-fluid">
                    <div class="menu-item-badges">
                      <span class="badge-special">Special</span>
                      <span class="badge-spicy">Spicy</span>
                    </div>
                  </div>
                  <div class="menu-item-content">
                    <h4>Signature Ribeye Steak</h4>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam accumsan risus ut dui pretium, eget elementum nisi.</p>
                    <div class="menu-item-price">$32.99</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Menu Section -->

  </main>

  <footer id="footer" class="footer position-relative dark-background">

    <div class="footer-top">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-4 col-md-6 footer-about">
            <a href="index.php" class="logo d-flex align-items-center">
              <span class="sitename">Hotel Hotel Royal Banquet</span>
            </a>
            <div class="footer-contact pt-3">
              <p>A108 Adam Street</p>
              <p>New York, NY 535022</p>
              <p class="mt-3"><strong>Phone:</strong> <span>+1 5589 55488 55</span></p>
              <p><strong>Email:</strong> <span>info@example.com</span></p>
            </div>
          </div>

          <div class="col-lg-2 col-md-3 footer-links">
            <h4>Useful Links</h4>
            <ul>
              <li><a href="#">Home</a></li>
              <li><a href="#">About us</a></li>
              <li><a href="#">Services</a></li>
              <li><a href="#">Terms of service</a></li>
              <li><a href="#">Privacy policy</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-md-3 footer-links">
            <h4>Our Services</h4>
            <ul>
              <li><a href="#">Web Design</a></li>
              <li><a href="#">Web Development</a></li>
              <li><a href="#">Product Management</a></li>
              <li><a href="#">Marketing</a></li>
              <li><a href="#">Graphic Design</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-md-3 footer-links">
            <h4>Hic solutasetp</h4>
            <ul>
              <li><a href="#">Molestiae accusamus iure</a></li>
              <li><a href="#">Excepturi dignissimos</a></li>
              <li><a href="#">Suscipit distinctio</a></li>
              <li><a href="#">Dilecta</a></li>
              <li><a href="#">Sit quas consectetur</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-md-3 footer-links">
            <h4>Nobis illum</h4>
            <ul>
              <li><a href="#">Ipsam</a></li>
              <li><a href="#">Laudantium dolorum</a></li>
              <li><a href="#">Dinera</a></li>
              <li><a href="#">Trodelas</a></li>
              <li><a href="#">Flexo</a></li>
            </ul>
          </div>

        </div>
      </div>
    </div>

    <div class="copyright text-center">
      <div class="container d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center">

        <div class="d-flex flex-column align-items-center align-items-lg-start">
          <div>
            © Copyright <strong><span>MyWebsite</span></strong>. All Rights Reserved
          </div>
          <div class="credits">
            <!-- All the links in the footer should remain intact. -->
            <!-- You can delete the links only if you purchased the pro version. -->
            <!-- Licensing information: https://bootstrapmade.com/license/ -->
            <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/herobiz-bootstrap-business-template/ -->
            Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
          </div>
        </div>

        <div class="social-links order-first order-lg-last mb-3 mb-lg-0">
          <a href=""><i class="bi bi-twitter-x"></i></a>
          <a href=""><i class="bi bi-facebook"></i></a>
          <a href=""><i class="bi bi-instagram"></i></a>
          <a href=""><i class="bi bi-linkedin"></i></a>
        </div>

      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>