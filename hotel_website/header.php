<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - Hotel Royal Banquet Bootstrap Template</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Poppins:wght@300;400;500;600;700&family=Josefin+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- Added CSS for Animated Profile -->
  <style>
      .user-profile-pic {
          width: 40px;
          height: 40px;
          border-radius: 50%;
          overflow: hidden;
          border: 2px solid #0dcaf0;
          margin-left: 15px;
          animation: glow 2s infinite alternate;
      }

      .user-profile-pic img {
          width: 100%;
          height: 100%;
          object-fit: cover;
      }

      @keyframes glow {
          0% { box-shadow: 0 0 5px #0dcaf0; }
          100% { box-shadow: 0 0 15px #0dcaf0; }
      }
  </style>

</head>

<body class="index-page">

  <header id="header" class="header sticky-top">

    <div class="topbar d-flex align-items-center dark-background">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:contact@example.com">darshhhgajjar07@gmail.com</a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span>+1-800-419-6444</span></i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div>

    <div class="branding d-flex align-items-center">
      <div class="container position-relative d-flex align-items-center justify-content-between">

        <a href="index" class="logo d-flex align-items-center">
          <h1 class="sitename">Hotel Royal Banquet</h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="index" class="active">Home</a></li>
            <li><a href="about">About</a></li>
            <li><a href="rooms">Rooms</a></li>
            <li><a href="amenities">Amenities</a></li>
            <li><a href="location">Location</a></li>

            <li class="dropdown">
              <a href="#"><span>Pages</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="room-details">Room Details</a></li>
                <li><a href="restaurant">Restaurant</a></li>
                <li><a href="events">Events</a></li>
                <li><a href="gallery">Gallery</a></li>
                <li><a href="booking">Booking</a></li>
              </ul>
            </li>

            <li><a href="contact">Contact</a></li>

            <li class="dropdown">
              <a href="#english">
                <svg class="icon" viewBox="0 0 16 16"><path fill-rule="evenodd" clip-rule="evenodd" d="M4 0H6V2H10V4H8.86807C8.57073 5.66996 7.78574 7.17117 6.6656 8.35112C7.46567 8.73941 8.35737 8.96842 9.29948 8.99697L10.2735 6H12.7265L15.9765 16H13.8735L13.2235 14H9.77647L9.12647 16H7.0235L8.66176 10.9592C7.32639 10.8285 6.08165 10.3888 4.99999 9.71246C3.69496 10.5284 2.15255 11 0.5 11H0V9H0.5C1.5161 9 2.47775 8.76685 3.33437 8.35112C2.68381 7.66582 2.14629 6.87215 1.75171 6H4.02179C4.30023 6.43491 4.62904 6.83446 4.99999 7.19044C5.88743 6.33881 6.53369 5.23777 6.82607 4H0V2H4V0ZM12.5735 12L11.5 8.69688L10.4265 12H12.5735Z"></path></svg>
                <span>Account</span>
                <i class="bi bi-chevron-down toggle-dropdown"></i>
              </a>

              <ul>
                <?php if (isset($_SESSION['username'])) { ?>
                    <li><a href="profile.php">Hi.. <?php echo $_SESSION['username']; ?></a></li>
                    <li><a href="cust_logout">Logout</a></li>
                <?php } else { ?>
                    <li><a href="signup">Sign In</a></li>
                <?php } ?>
              </ul>
            </li>

               <?php if (isset($_SESSION['username'])) { ?>
    <div class="user-profile-pic" style="
        width:35px;
        height:35px;
        border-radius:50%;
        background:#ffffff;
        border:2px solid #4CAF50;
        display:flex;
        align-items:center;
        justify-content:center;
        overflow:hidden;
    ">
        <svg 
            viewBox="0 0 24 24" 
            width="90%" 
            height="90%" 
            fill="#4CAF50" 
            style="display:block; margin-left: 5px;
"
        >
            <!-- User Icon -->
            <path d="M12 12c2.7 0 4.5-2 4.5-4.5S14.7 3 12 3 7.5 5 7.5 7.5 9.3 12 12 12zm0 2c-3 0-9 1.5-9 4.5V21h18v-2.5c0-3-6-4.5-9-4.5z"/>
        </svg>
    </div>
<?php } ?>



          </ul>

          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

      </div>
    </div>
  </header>
