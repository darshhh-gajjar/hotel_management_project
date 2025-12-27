<?php include 'sidebar.php'; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Hotel Dashboard</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root {
  --bg: #f4f7fb;
  --card: rgba(255, 255, 255, 0.55);
  --glass-border: rgba(255,255,255,0.35);
  --text-dark: #1d1f23;
  --text-muted: #6f7782;

  --accent1: #4e9cff;
  --accent2: #6dd5fa;
  --accent3: #a4e3ff;

  --shadow-soft: 0 4px 25px rgba(0,0,0,0.08);
  --shadow-hover: 0 10px 45px rgba(0,0,0,0.15);
}

body {
  background: var(--bg);
  font-family: 'Poppins', sans-serif;
  display: flex;
  margin: 0;
  padding: 0;
  min-height: 100vh;
  color: var(--text-dark);
}

/* Floating Pastel Blobs */
.shape {
  position: fixed;
  border-radius: 50%;
  filter: blur(140px);
  opacity: 0.25;
  z-index: -1;
}
.shape1 { width:350px; height:350px; background: var(--accent1); top:5%; left:10%; }
.shape2 { width:300px; height:300px; background: var(--accent2); bottom:10%; right:12%; }
.shape3 { width:280px; height:280px; background: var(--accent3); top:40%; right:30%; opacity:0.18; }

/* Page */
.content {
  margin-left: 260px;
  padding: 50px;
}

/* Title */
.content h2 {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 25px;
}

/* Glass Cards with Floating Icons */
.stats {
  display: flex;
  flex-wrap: wrap;
  gap: 25px;
}

.stat {
  flex: 1;
  min-width: 230px;
  padding: 25px;
  background: var(--card);
  border-radius: 20px;
  backdrop-filter: blur(12px);
  border: 1px solid var(--glass-border);
  box-shadow: var(--shadow-soft);
  position: relative;
  transition:.35s;
}
.stat:hover {
  transform: translateY(-6px);
  box-shadow: var(--shadow-hover);
}

/* Floating Icon */
.icon {
  position: absolute;
  top: -18px;
  right: -18px;
  background: var(--accent1);
  width: 55px;
  height: 55px;
  border-radius: 50%;
  display:flex;
  justify-content:center;
  align-items:center;
  color:#fff;
  font-size:25px;
  box-shadow:0 6px 20px rgba(0,0,0,0.2);
}

/* Counter Text */
.stat h3 {
  font-size: 16px;
  font-weight: 600;
  color: var(--text-muted);
}
.stat p {
  margin-top: 12px;
  font-size: 34px;
  font-weight: 700;
}

/* Glass Widget Cards */
.card-box {
  background: var(--card);
  border-radius: 22px;
  padding: 30px;
  backdrop-filter: blur(15px);
  border: 1px solid var(--glass-border);
  box-shadow: var(--shadow-soft);
  transition: .35s;
}
.card-box:hover {
  box-shadow: var(--shadow-hover);
}
.card-box h3 {
  font-size: 20px;
  font-weight: 700;
  margin-bottom: 15px;
}

/* Chart Glow */
canvas {
  filter: drop-shadow(0px 8px 18px rgba(78,156,255,0.3));
}
</style>
</head>

<body>

<!-- Floating Blobs -->
<div class="shape shape1"></div>
<div class="shape shape2"></div>
<div class="shape shape3"></div>

<div class="content">

<h2>Dashboard</h2>

<!-- STAT CARDS WITH FLOATING ICONS -->
<div class="stats mb-4">

  <div class="stat">
    <div class="icon">📘</div>
    <h3>Total Bookings</h3>
    <p class="counter" data-target="128">0</p>
  </div>

  <div class="stat">
    <div class="icon">🛏️</div>
    <h3>Available Rooms</h3>
    <p class="counter" data-target="42">0</p>
  </div>

  <div class="stat">
    <div class="icon">🔑</div>
    <h3>Today's Checkins</h3>
    <p class="counter" data-target="16">0</p>
  </div>

  <div class="stat">
    <div class="icon">💰</div>
    <h3>Revenue (This Month)</h3>
    <p class="counter" data-target="14250">0</p>
  </div>

</div>

<!-- CHARTS -->
<div class="row g-4">
  <div class="col-lg-6">
    <div class="card-box">
      <h3>Monthly Revenue</h3>
      <canvas id="revenueChart" height="150"></canvas>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card-box">
      <h3>Room Occupancy</h3>
      <canvas id="roomChart" height="150"></canvas>
    </div>
  </div>
</div>

</div>

<script>
/* -------------------------
     ANIMATED COUNTERS
-------------------------- */
const counters = document.querySelectorAll('.counter');

counters.forEach(counter => {
  const update = () => {
    const target = +counter.getAttribute("data-target");
    const current = +counter.innerText;
    const increment = target / 70;

    if (current < target) {
      counter.innerText = Math.ceil(current + increment);
      requestAnimationFrame(update);
    } else {
      counter.innerText = target.toLocaleString();
    }
  };

  update();
});

/* -------------------------
     PREMIUM REVENUE CHART
-------------------------- */
new Chart(document.getElementById('revenueChart'), {
  type:'line',
  data:{
    labels:['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
    datasets:[{
      label:'Revenue ($)',
      data:[8000,9500,10000,11550,13000,12500,14500,16000,15500,17000,18000,20000],
      borderColor:'#4e9cff',
      borderWidth:3,
      pointRadius:4,
      pointBackgroundColor:"#4e9cff",
      fill:true,
      backgroundColor:'rgba(78,156,255,0.12)',
      tension:0.45,
    }]
  },
  options:{
    plugins:{ legend:{display:false} },
    scales:{
      y:{ ticks:{ color:'#333' }, grid:{ color:'#ddd' }},
      x:{ ticks:{ color:'#333' }, grid:{ display:false }}
    }
  }
});

/* -------------------------
     PREMIUM OCCUPANCY BAR
-------------------------- */
new Chart(document.getElementById('roomChart'), {
  type:'bar',
  data:{
    labels:['Deluxe','Suite','Standard','Family','Executive'],
    datasets:[{
      label:'Occupied Rooms',
      data:[32,20,50,18,28],
      backgroundColor:['#4e9cff','#6dd5fa','#a4e3ff','#5bb7ff','#4e9cff'],
      borderRadius:10
    }]
  },
  options:{
    plugins:{ legend:{display:false} },
    scales:{
      y:{ ticks:{ color:'#333' }, grid:{ color:'#ddd' }},
      x:{ ticks:{ color:'#333' }, grid:{ display:false }}
    }
  }
});
</script>

</body>
</html>
