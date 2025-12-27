<!<?php
	include_once('header.php');
	?>

<body class="booking-page">

  <!-- HEADER MENU SAME AS YOUR ORIGINAL -->
  <!-- Your header code remains unchanged -->

  <main class="main">

    <div class="page-title light-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Booking</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Booking</li>
          </ol>
        </nav>
      </div>
    </div>

    <!-- Booking Section -->
    <section id="booking" class="booking section">

      <div class="container">

        <div class="reservation-wrapper">

          <div class="reservation-header text-center">
            <h2>Reserve Your Stay</h2>
            <p class="lead">Experience unmatched hospitality with our streamlined booking process</p>
          </div>

          <div class="booking-grid">

            <div class="booking-form-section">
              <div class="form-container">

               <form class="reservation-form" action="booking" method="POST">


                  <!-- Booking Details -->
                  <div class="form-section">
                    <h4>Booking Details</h4>
                    <div class="form-grid">
                      <div class="form-group">
                        <label for="arrival-date" class="form-label">Arrival Date</label>
                        <input type="date" class="form-control" id="arrival-date" name="arrival_date" required>
                      </div>

                      <div class="form-group">
                        <label for="departure-date" class="form-label">Departure Date</label>
                        <input type="date" class="form-control" id="departure-date" name="departure_date" required>
                      </div>

                      <div class="form-group">
                        <label for="guest-count" class="form-label">Total Guests</label>
                        <select class="form-select" id="guest-count" name="guest_count" required>
                          <option value="">Choose guests</option>
                          <option value="1">1 Guest</option>
                          <option value="2">2 Guests</option>
                          <option value="3">3 Guests</option>
                          <option value="4">4 Guests</option>
                          <option value="5">5+ Guests</option>
                        </select>
                      </div>

                      <div class="form-group">
                        <label for="room-count" class="form-label">Total Rooms</label>
                        <select class="form-select" id="room-count" name="room_count" required>
                          <option value="">Choose rooms</option>
                          <option value="1">1 Room</option>
                          <option value="2">2 Rooms</option>
                          <option value="3">3 Rooms</option>
                          <option value="4">4+ Rooms</option>
                        </select>
                      </div>

                      <!-- Total Cost Field -->
                      <div class="form-group">
                        <label for="total-cost" class="form-label">Total Cost (₹)</label>
                        <input type="text" class="form-control" id="total-cost" name="total_cost" readonly>
                      </div>
                    </div>
                  </div>

                  <!-- Room Preferences -->
                  <div class="form-section">
                    <h4>Room Preferences</h4>
                    <div class="form-group">
                      <label for="accommodation-type" class="form-label">Accommodation Type</label>
                      <select class="form-select" id="accommodation-type" name="accommodation_type" required>
                        <option value="" data-price="0">Select Room Type</option>
                        <option value="classic" data-price="3000">Classic Room - ₹3000/night</option>
                        <option value="premium" data-price="5000">Premium Room - ₹5000/night</option>
                        <option value="junior-suite" data-price="8000">Junior Suite - ₹8000/night</option>
                        <option value="luxury-suite" data-price="12000">Luxury Suite - ₹12000/night</option>
                        <option value="penthouse" data-price="20000">Penthouse Suite - ₹20000/night</option>
                      </select>
                    </div>
                  </div>

                  <!-- Guest Info -->
                  <div class="form-section">
                    <h4>Guest Information</h4>
                    <div class="form-grid">
                      <div class="form-group full-width">
                        <label for="primary-guest" class="form-label">Primary Guest Name</label>
                        <input type="text" name="primary_guest" class="form-control" id="primary-guest" required>
                      </div>
                      <div class="form-group">
                        <label for="contact-email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="contact-email" name="contact_email" required>
                      </div>
                      <div class="form-group">
                        <label for="contact-phone" class="form-label">Phone</label>
                        <input type="tel" class="form-control" id="contact-phone" name="contact_phone" required>
                      </div>
                    </div>
                  </div>

                  <!-- Submit Button -->
                  <div class="form-actions">
                    <input type="submit" name="Submit" class="btn btn-primary">
                      <i class="bi bi-calendar-plus me-2"></i>Submit 
                    </button>
                  </div>
                </form>

              </div>
            </div>

            <!-- Right side showcase unchanged -->
            <div class="hotel-showcase">
              <img src="assets/img/hotel/showcase-1.webp" class="img-fluid" alt="">
            </div>

          </div>
        </div>

      </div>

    </section>
  </main>

  <!-- FOOTER SAME AS ORIGINAL -->

  <!-- JS -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/js/main.js"></script>

  <!-- Automatic Cost Calculation Script -->
  <script>
  function calculateTotalCost() {
      let arrival = document.getElementById("arrival-date").value;
      let departure = document.getElementById("departure-date").value;
      let roomType = document.getElementById("accommodation-type");
      let roomPrice = roomType.options[roomType.selectedIndex].getAttribute("data-price");
      let rooms = document.getElementById("room-count").value;

      roomPrice = parseInt(roomPrice) || 0;
      rooms = parseInt(rooms) || 0;

      if(arrival && departure && roomPrice > 0 && rooms > 0) {
          let date1 = new Date(arrival);
          let date2 = new Date(departure);
          let diff = (date2 - date1) / (1000 * 3600 * 24);

          if(diff > 0) {
              let totalCost = diff * roomPrice * rooms;
              document.getElementById("total-cost").value = totalCost;
          } else {
              document.getElementById("total-cost").value = "";
          }
      }
  }

  document.getElementById("arrival-date").addEventListener("change", calculateTotalCost);
  document.getElementById("departure-date").addEventListener("change", calculateTotalCost);
  document.getElementById("accommodation-type").addEventListener("change", calculateTotalCost);
  document.getElementById("room-count").addEventListener("change", calculateTotalCost);
  </script>

</body>
</html>
