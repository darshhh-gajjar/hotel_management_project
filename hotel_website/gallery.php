<?php
	include_once('header.php');
	?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Gallery</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Gallery</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Gallery Section -->
    <section id="gallery" class="gallery section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
          <ul class="hotel-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
            <li data-filter="*" class="filter-active">All Photos</li>
            <li data-filter=".filter-rooms">Rooms</li>
            <li data-filter=".filter-amenities">Amenities</li>
            <li data-filter=".filter-dining">Dining</li>
            <li data-filter=".filter-exterior">Exterior</li>
          </ul><!-- End Hotel Gallery Filters -->

          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
            <div class="col-lg-4 col-md-6 gallery-item isotope-item filter-rooms">
              <div class="gallery-wrapper">
                <img src="assets/img/hotel/room-1.webp" class="img-fluid" alt="Deluxe Room">
                <div class="gallery-overlay">
                  <a href="assets/img/hotel/room-1.webp" class="glightbox" title="Deluxe Room with City View">
                    <i class="bi bi-eye"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Gallery Item -->

            <div class="col-lg-8 col-md-6 gallery-item isotope-item filter-amenities">
              <div class="gallery-wrapper">
                <img src="assets/img/hotel/amenities-1.webp" class="img-fluid" alt="Swimming Pool">
                <div class="gallery-overlay">
                  <a href="assets/img/hotel/amenities-1.webp" class="glightbox" title="Outdoor Swimming Pool with Deck">
                    <i class="bi bi-eye"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Gallery Item -->

            <div class="col-lg-4 col-md-6 gallery-item isotope-item filter-dining">
              <div class="gallery-wrapper">
                <img src="assets/img/hotel/dining-2.webp" class="img-fluid" alt="Restaurant">
                <div class="gallery-overlay">
                  <a href="assets/img/hotel/dining-2.webp" class="glightbox" title="Fine Dining Restaurant">
                    <i class="bi bi-eye"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Gallery Item -->

            <div class="col-lg-4 col-md-6 gallery-item isotope-item filter-rooms">
              <div class="gallery-wrapper">
                <img src="assets/img/hotel/room-5.webp" class="img-fluid" alt="Executive Suite">
                <div class="gallery-overlay">
                  <a href="assets/img/hotel/room-5.webp" class="glightbox" title="Executive Suite with Ocean View">
                    <i class="bi bi-eye"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Gallery Item -->

            <div class="col-lg-8 col-md-6 gallery-item isotope-item filter-exterior">
              <div class="gallery-wrapper">
                <img src="assets/img/hotel/showcase-3.webp" class="img-fluid" alt="Hotel Exterior">
                <div class="gallery-overlay">
                  <a href="assets/img/hotel/showcase-3.webp" class="glightbox" title="Hotel Exterior at Sunset">
                    <i class="bi bi-eye"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Gallery Item -->

            <div class="col-lg-4 col-md-6 gallery-item isotope-item filter-amenities">
              <div class="gallery-wrapper">
                <img src="assets/img/hotel/amenities-3.webp" class="img-fluid" alt="Spa">
                <div class="gallery-overlay">
                  <a href="assets/img/hotel/amenities-3.webp" class="glightbox" title="Luxury Spa Treatment Room">
                    <i class="bi bi-eye"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Gallery Item -->

            <div class="col-lg-4 col-md-6 gallery-item isotope-item filter-dining">
              <div class="gallery-wrapper">
                <img src="assets/img/hotel/dining-4.webp" class="img-fluid" alt="Bar Lounge">
                <div class="gallery-overlay">
                  <a href="assets/img/hotel/dining-4.webp" class="glightbox" title="Rooftop Bar &amp; Lounge">
                    <i class="bi bi-eye"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Gallery Item -->

            <div class="col-lg-4 col-md-6 gallery-item isotope-item filter-rooms">
              <div class="gallery-wrapper">
                <img src="assets/img/hotel/room-8.webp" class="img-fluid" alt="Presidential Suite">
                <div class="gallery-overlay">
                  <a href="assets/img/hotel/room-8.webp" class="glightbox" title="Presidential Suite Living Area">
                    <i class="bi bi-eye"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Gallery Item -->

            <div class="col-lg-4 col-md-6 gallery-item isotope-item filter-amenities">
              <div class="gallery-wrapper">
                <img src="assets/img/hotel/amenities-7.webp" class="img-fluid" alt="Fitness Center">
                <div class="gallery-overlay">
                  <a href="assets/img/hotel/amenities-7.webp" class="glightbox" title="State-of-the-Art Fitness Center">
                    <i class="bi bi-eye"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Gallery Item -->

            <div class="col-lg-4 col-md-6 gallery-item isotope-item filter-exterior">
              <div class="gallery-wrapper">
                <img src="assets/img/hotel/location-2.webp" class="img-fluid" alt="Garden View">
                <div class="gallery-overlay">
                  <a href="assets/img/hotel/location-2.webp" class="glightbox" title="Hotel Gardens &amp; Landscaping">
                    <i class="bi bi-eye"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Gallery Item -->

            <div class="col-lg-4 col-md-6 gallery-item isotope-item filter-dining">
              <div class="gallery-wrapper">
                <img src="assets/img/hotel/dining-7.webp" class="img-fluid" alt="Breakfast Area">
                <div class="gallery-overlay">
                  <a href="assets/img/hotel/dining-7.webp" class="glightbox" title="Continental Breakfast Dining Area">
                    <i class="bi bi-eye"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Gallery Item -->

            <div class="col-lg-4 col-md-6 gallery-item isotope-item filter-rooms">
              <div class="gallery-wrapper">
                <img src="assets/img/hotel/room-12.webp" class="img-fluid" alt="Junior Suite">
                <div class="gallery-overlay">
                  <a href="assets/img/hotel/room-12.webp" class="glightbox" title="Junior Suite with Modern Amenities">
                    <i class="bi bi-eye"></i>
                  </a>
                </div>
              </div>
            </div><!-- End Gallery Item -->

          </div><!-- End Hotel Gallery Items Container -->

        </div>

      </div>

    </section><!-- /Gallery Section -->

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