<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hotel Admin Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ================================
   ROOT COLORS + BODY
================================ */
:root {
  --sidebar-bg: rgba(255, 255, 255, 0.35);
  --sidebar-border: rgba(255,255,255,0.45);
  --text-color: #1d1f23;
  --hover-bg: rgba(0,0,0,0.05);
  --active-glow: #4e9cff;
  --body-bg: #f4f7fb;
}

body{
  margin:0;
  font-family:'Poppins',sans-serif;
  display:flex;
  background:var(--body-bg);
  color:var(--text-color);
  transition: .35s ease-in-out;
}

/* ================================
   SIDEBAR
================================ */
.sidebar{
  width:280px;
  height:100vh;
  background:var(--sidebar-bg);
  padding:25px 20px;
  position:fixed;
  left:0;
  top:0;
  border-right:2px solid var(--sidebar-border);
  backdrop-filter:blur(25px);
  box-shadow:0 8px 25px rgba(0,0,0,0.2);
  border-radius:0 20px 20px 0;
  overflow:hidden;
  transform:translateX(-50px);
  opacity:0;
  animation:slideIn .8s forwards ease-out;
}

/* Slide-in animation */
@keyframes slideIn {
  to { transform:translateX(0); opacity:1; }
}

/* Floating glowing particles */
.sidebar::after{
  content:"";
  position:absolute;
  width:200%;
  height:200%;
  top:-30%;
  left:-50%;
  background: radial-gradient(circle, rgba(78,156,255,0.25), transparent 70%);
  filter:blur(80px);
  animation:floating 8s infinite alternate ease-in-out;
  z-index:-1;
}

@keyframes floating {
  0% { transform: translateY(0px) }
  100% { transform: translateY(50px) }
}

/* ================================
   BRAND
================================ */
.sidebar .brand{
  display:flex;
  align-items:center;
  gap:15px;
  margin-bottom:40px;
}

.sidebar .brand img{
  width:50px;
  height:50px;
  border-radius:15px;
  border:3px solid var(--sidebar-border);
  transition: transform .3s ease;
}

.sidebar .brand img:hover{
  transform: rotate(15deg) scale(1.1);
}

.sidebar .brand h2{
  margin:0;
  font-size:22px;
  font-weight:700;
  letter-spacing:1px;
}

/* ================================
   LINKS
================================ */
.sidebar a,
.dropdown-btn{
  color:var(--text-color);
  display:flex;
  align-items:center;
  gap:15px;
  padding:12px 16px;
  border-radius:12px;
  text-decoration:none;
  margin-bottom:12px;
  font-size:15px;
  transition: all .25s ease;
  cursor:pointer;
  position:relative;
  perspective:600px;
}

/* Hover & glowing effect */
.sidebar a:hover,
.dropdown-btn:hover{
  background:var(--hover-bg);
  transform: translateX(10px) rotateY(8deg) scale(1.02);
  box-shadow: 0 5px 15px rgba(78,156,255,0.25);
}

/* Active glowing bar */
.sidebar a.active::before{
  content:"";
  position:absolute;
  left:-6px;
  top:0;
  height:100%;
  width:5px;
  background:var(--active-glow);
  border-radius:5px;
  box-shadow: 0 0 12px var(--active-glow);
}

/* Dropdown menu */
.dropdown-content{
  display:none;
  padding-left:25px;
}
.dropdown-content a{
  font-size:14px;
  padding:10px 12px;
}

/* ================================
   PROFILE MINI
================================ */
.profile-mini{
  position:absolute;
  bottom:25px;
  left:20px;
  right:20px;
  padding:10px 12px;
  display:flex;
  align-items:center;
  gap:12px;
  border-radius:15px;
  background:var(--hover-bg);
  cursor:pointer;
  transition:.3s;
}

.profile-mini img{
  width:40px;
  height:40px;
  border-radius:50%;
  object-fit:cover;
  border:2px solid var(--active-glow);
}

.profile-mini:hover{
  transform:scale(1.05);
  box-shadow:0 5px 20px rgba(78,156,255,0.3);
}

#profileMenu{
  display:none;
  position:absolute;
  bottom:85px;
  left:20px;
  right:20px;
  background:var(--hover-bg);
  padding:12px;
  border-radius:15px;
  box-shadow:0 6px 15px rgba(0,0,0,0.25);
  animation:fadeIn 0.5s ease forwards;
}

@keyframes fadeIn{
  from {opacity:0; transform:translateY(10px);}
  to {opacity:1; transform:translateY(0);}
}

#profileMenu a{
  display:block;
  padding:10px;
  border-radius:12px;
  text-decoration:none;
  color:var(--text-color);
  margin-bottom:8px;
  transition:.25s;
}

#profileMenu a.logout{
  background:#ff4d4d;
  color:white !important;
}

#profileMenu a.login{
  background:#4e9cff;
  color:white !important;
}

#profileMenu a:hover{
  transform:scale(1.02);
  box-shadow:0 4px 12px rgba(78,156,255,0.2);
}

/* ================================
   ICONS FLOAT
================================ */
.sidebar a i,
.dropdown-btn i{
  font-size:18px;
  transition:.25s;
}

.sidebar a:hover i,
.dropdown-btn:hover i{
  color:var(--active-glow);
  transform:translateX(3px) rotate(10deg) scale(1.1);
}

/* MOBILE TOGGLE */
@media(max-width:992px){
  .sidebar{
    transform:translateX(-300px);
    position:fixed;
    z-index:999;
  }
}
</style>

<script>
function toggleMenu(id){
  const m=document.getElementById(id);
  m.style.display = m.style.display === "block" ? "none" : "block";
}
</script>

</head>

<body>

<div class="sidebar">

 <div class="brand">
  <img src="images/img4.jpg">
  <h2>Hotel Admin</h2>
 </div>

 <a href="dashboard"><i class="fa fa-home"></i> Dashboard</a>

 <div class="dropdown">
   <div class="dropdown-btn" onclick="toggleMenu('roomsMenu')"><i class="fa fa-bed"></i> Rooms</div>
   <div id="roomsMenu" class="dropdown-content">
     <a href="add_room">Add Room</a>
     <a href="manage_rooms">Manage Rooms</a>
   </div>
 </div>

 <a href="manage_orders"><i class="fa fa-cart-shopping"></i> Manage Orders</a>
 <a href="manage_bookings"><i class="fa fa-calendar-check"></i> Manage Bookings</a>
 <a href="manage_customers"><i class="fa fa-users"></i> Manage Customers</a>
 <a href="contact"><i class="fa fa-envelope"></i> Contact Reports</a>

 <!-- PROFILE MINI -->
 <div class="profile-mini" onclick="toggleMenu('profileMenu')">
     <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['admin_login'] ?? 'Guest'; ?>&background=4e9cff&color=fff&rounded=true" alt="Profile">


      <span>
        <?php echo $_SESSION['admin_login'] ?? "Guest"; ?>
      </span>
 </div>

 <div id="profileMenu">
      <!-- <a href="profile.php">My Profile</a>/ -->
      <?php if(isset($_SESSION['admin_login'])){ ?>
          <a href="logout" class="logout">Logout</a>
      <?php } else { ?>
          <a href="index" class="login">Login</a>
      <?php } ?>
 </div>

</div>

</body>
</html>
