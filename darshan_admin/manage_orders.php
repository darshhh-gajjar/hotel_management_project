<?php include 'sidebar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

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

/* PAGE BACKGROUND */
body {
  background: var(--bg);
  font-family: 'Poppins', sans-serif;
  display: flex;
  margin: 0;
  padding: 0;
  min-height: 100vh;
  color: var(--text-dark);
}

/* FLOATING PASTEL BLOBS */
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

/* CONTENT WRAPPER */
.main-content {
  margin-left: 260px;
  padding: 50px;
  width: calc(100% - 260px);
}

/* TITLE */
.page-title {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 25px;
}

/* GLASS CARD TABLE WRAPPER */
.table-box {
  background: var(--card);
  backdrop-filter: blur(15px);
  border-radius: 22px;
  padding: 25px;
  border: 1px solid var(--glass-border);
  box-shadow: var(--shadow-soft);
  transition: .35s;
}
.table-box:hover {
  box-shadow: var(--shadow-hover);
}

/* TABLE STYLING */
.table {
  font-size: 14px;
  color: var(--text-dark);
}

.table thead th {
  padding: 14px;
  font-weight: 600;
  color: var(--text-dark);
  background: rgba(78,156,255,0.18);
  border-bottom: 2px solid rgba(78,156,255,0.25);
}

.table tbody tr {
  transition: 0.25s;
}
.table tbody tr:hover {
  background: rgba(78,156,255,0.13);
}

.table td {
  padding: 14px;
  color: var(--text-dark);
}

/* STATUS BADGES */
.status {
  padding: 6px 12px;
  border-radius: 8px;
  font-size: 12px;
}
.status.pending {
  background: #fff3cd;
  color: #966c07;
}
.status.completed {
  background: #dafbe1;
  color: #1f7a32;
}
.status.canceled {
  background: #ffe1e1;
  color: #b30000;
}

/* ACTION BUTTONS */
.btn-act {
  padding: 7px 14px;
  border-radius: 8px;
  border: none;
  font-size: 13px;
  transition: .25s;
  cursor: pointer;
}

.btn-edit {
  background: var(--accent1);
  color: #fff;
}
.btn-edit:hover {
  background: #3a8be0;
}

.btn-delete {
  background: #ff6b6b;
  color: #fff;
}
.btn-delete:hover {
  background: #e55555;
}
</style>
</head>

<body>

<!-- BLOBS -->
<div class="shape shape1"></div>
<div class="shape shape2"></div>
<div class="shape shape3"></div>

<div class="main-content">

<h3 class="page-title">Manage Orders</h3>

<div class="table-box">
<table class="table table-hover">
<thead>
<tr>
  <th>Order ID</th>
  <th>Customer ID</th>
  <th>Item</th>
  <th>Quantity</th>
  <th>Price</th>
  <th>Total</th>
  <th>Status</th>
  <th>Action</th>
</tr>
</thead>

<tbody>

<!-- SAMPLE ROW (Replace with PHP Loop) -->
<tr>
  <td>O-101</td>
  <td>C-21</td>
  <td>Veg Sandwich</td>
  <td>2</td>
  <td>₹150</td>
  <td>₹300</td>
  <td><span class="status pending">Pending</span></td>
  <td>
    <button class="btn-act btn-edit">Edit</button>
    <button class="btn-act btn-delete">Delete</button>
  </td>
</tr>

</tbody>
</table>
</div>

</div>
</body>
</html>
