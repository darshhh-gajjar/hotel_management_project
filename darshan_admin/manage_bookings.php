<?php include 'sidebar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Bookings</title>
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
  padding: 30px;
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
  max-width: 1200px;
  margin: 0 auto;
  background: var(--card);
  backdrop-filter: blur(15px);
  border-radius: 22px;
  padding: 20px;
  border: 1px solid var(--glass-border);
  box-shadow: var(--shadow-soft);
  transition: .35s;
  overflow-x: auto;
}
.table-box:hover {
  box-shadow: var(--shadow-hover);
}

/* TABLE STYLING */
.table {
  font-size: 13px;
  color: var(--text-dark);
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 6px;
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
  padding: 8px 10px;
  color: var(--text-dark);
  vertical-align: middle;
  background: rgba(255,255,255,0.55);
  border-radius: 12px;
  transition: .25s;
}

.table tbody tr:hover td {
  background: rgba(78,156,255,0.13);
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
    display: none;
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

  <h3 class="page-title">📘 Manage Bookings</h3>

  <div class="table-box">
    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Arrival</th>
          <th>Departure</th>
          <th>Guests</th>
          <th>Rooms</th>
          <th>Type</th>
          <th>Total Cost</th>
          <th>Guest Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Booked On</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>
        <?php foreach($bk_arr as $value){ ?>
        <tr>
          <td data-label="ID"><?php echo $value->booking_id; ?></td>
          <td data-label="Arrival"><?php echo $value->arrival_date; ?></td>
          <td data-label="Departure"><?php echo $value->departure_date; ?></td>
          <td data-label="Guests"><?php echo $value->guest_count; ?></td>
          <td data-label="Rooms"><?php echo $value->room_count; ?></td>
          <td data-label="Type"><?php echo $value->accommodation_type; ?></td>
          <td data-label="Total Cost"><?php echo $value->total_cost; ?></td>
          <td data-label="Guest Name"><?php echo $value->primary_guest; ?></td>
          <td data-label="Email"><?php echo $value->contact_email; ?></td>
          <td data-label="Phone"><?php echo $value->contact_phone; ?></td>
          <td data-label="Booked On"><?php echo $value->booking_date; ?></td>
          <td data-label="Actions">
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
