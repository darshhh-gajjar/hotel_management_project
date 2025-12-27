<?php include 'sidebar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Customers</title>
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
  padding: 30px; /* smaller padding */
  width: calc(100% - 260px);
}

/* PAGE TITLE */
.page-title {
  font-size: 24px;
  font-weight: 700;
  margin-bottom: 20px;
}

/* GLASS TABLE CARD */
.table-box {
  max-width: 1200px; /* limit width */
  margin: 0 auto;    /* center table */
  background: var(--card);
  backdrop-filter: blur(15px);
  border-radius: 22px;
  padding: 20px;
  border: 1px solid var(--glass-border);
  box-shadow: var(--shadow-soft);
  transition: .35s;
  overflow-x: auto;  /* scroll horizontally if needed */
}
.table-box:hover {
  box-shadow: var(--shadow-hover);
}

/* TABLE STYLING */
.table {
  font-size: 13px; /* smaller font */
  color: var(--text-dark);
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 6px; /* smaller spacing */
}

.table thead th {
  padding: 10px 12px;
  font-weight: 600;
  color: var(--text-dark);
  background: rgba(78,156,255,0.18);
  border-bottom: 2px solid rgba(78,156,255,0.25);
  border-radius: 12px;
  text-transform: uppercase;
}

.table tbody td {
  padding: 8px 10px; /* smaller padding */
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
  padding: 6px 12px;
  border-radius: 8px;
  border: none;
  font-size: 12px;
  transition: .25s;
  cursor: pointer;
  margin-right: 6px;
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

/* RESPONSIVE */
@media (max-width: 1400px) {
  .table-box {
    max-width: 95%;
    padding: 15px;
  }
  .main-content {
    padding: 20px;
  }
}
@media (max-width: 768px) {
  .main-content {
    margin-left: 0;
    width: 100%;
    padding: 15px;
  }
  .table thead {
    display: none; /* hide header on small screens */
  }
  .table tbody td {
    display: block;
    width: 100%;
    margin-bottom: 10px;
  }
  .table tbody td::before {
    content: attr(data-label);
    font-weight: 600;
    display: inline-block;
    width: 120px;
  }
}
</style>
</head>

<body>

<!-- Floating blobs -->
<div class="shape shape1"></div>
<div class="shape shape2"></div>
<div class="shape shape3"></div>

<div class="main-content">

<h3 class="h3 mt-3">👥 Manage Customers</h3>

<div class="table-responsive mt-3">
<table class="table">
<thead>
<tr>
  <th>ID</th>
  <th>Username</th>
  <th>Full Name</th>
  <th>Email</th>
  <th>Phone</th>
  <th>Gender</th>
  <th>Address</th>
  <th>Created At</th>
  <th>Action</th>
</tr>
</thead>

<tbody>
<?php foreach($cust_arr as $value){ ?>
<tr>
  <td data-label="ID"><?php echo $value->customer_id?></td>
  <td data-label="Username"><?php echo $value->username?></td>
  <td data-label="Full Name"><?php echo $value->full_name; ?></td>
  <td data-label="Email"><?php echo $value->email; ?></td>
  <td data-label="Phone"><?php echo $value->phone; ?></td>
  <td data-label="Gender"><?php echo $value->gender; ?></td>
  <td data-label="Address"><?php echo $value->address; ?></td>
  <td data-label="Created At"><?php echo $value->created_at; ?></td>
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
