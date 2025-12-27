<?php include 'sidebar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Contact Messages</title>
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

/* PAGE TITLE */
.page-title {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 25px;
}

/* GLASS TABLE CARD */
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
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 8px;
}

.table thead th {
  padding: 14px;
  font-weight: 600;
  color: var(--text-dark);
  background: rgba(78,156,255,0.18);
  border-bottom: 2px solid rgba(78,156,255,0.25);
  border-radius: 12px;
  text-transform: uppercase;
}

.table tbody td {
  padding: 12px;
  color: var(--text-dark);
  vertical-align: middle;
  background: rgba(255,255,255,0.55);
  border-radius: 12px;
  transition: .25s;
}

.table tbody tr:hover td {
  background: rgba(78,156,255,0.13);
}

/* ACTION BUTTONS */
.btn-act {
  padding: 7px 14px;
  border-radius: 8px;
  border: none;
  font-size: 13px;
  transition: .25s;
  cursor: pointer;
  margin-right: 6px;
}

.btn-view {
  background: var(--accent2);
  color: #fff;
}
.btn-view:hover {
  background: #4ccfff;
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

<!-- Floating blobs -->
<div class="shape shape1"></div>
<div class="shape shape2"></div>
<div class="shape shape3"></div>

<div class="main-content">

<h3 class="page-title">📩 Manage Contact Messages</h3>

<div class="table-responsive mt-3">
<table class="table">
<thead>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Email</th>
  <th>Subject</th>
  <th>Message</th>
  <th>Submitted At</th>
  <th>Action</th>
</tr>
</thead>

 <tbody>
<?php

  foreach ($con_arr as $value) {
?>
<tr>
  <td data-label="Message_ID"><?php echo $value->message_id ?></td>
  <td data-label="Name"><?php echo $value->name; ?></td>
  <td data-label="Email"><?php echo $value->email; ?></td>
  <td data-label="Subject"><?php echo $value->subject; ?></td>
  <td data-label="Message"><?php echo $value->message; ?></td>
  <td data-label="Submitted At"><?php echo $value->submitted_at; ?></td>
  <td class="px-0" data-label="Action">
    <button class="btn btn-primary">Edit</button>
    <button class="btn btn-danger">Delete</button>
  </td>
</tr>

  
<?php } ?>
</tbody>



</table>
</div>

</div>
</body>
</html>
