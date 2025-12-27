<?php include 'sidebar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Rooms</title>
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
  border-spacing: 0;
}

.table thead th {
  padding: 14px;
  font-weight: 600;
  color: var(--text-dark);
  background: rgba(78,156,255,0.18);
  border-bottom: 2px solid rgba(78,156,255,0.25);
  border-radius: 12px 12px 0 0;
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
  vertical-align: middle;
}

/* STATUS BADGES */
.status {
  padding: 6px 12px;
  border-radius: 8px;
  font-size: 12px;
}
.status.available {
  background: #dafbe1;
  color: #1f7a32;
}
.status.occupied {
  background: #fff3cd;
  color: #966c07;
}
.status.maintenance {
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

<!-- Floating Blobs -->
<div class="shape shape1"></div>
<div class="shape shape2"></div>
<div class="shape shape3"></div>

<div class="main-content">

<h3 class="page-title">Manage Rooms</h3>

<div class="table-box">
<table class="table table-hover">
<thead>
<tr>
  <th>Room ID</th>
  <th>Room Number</th>
  <th>Room Type</th>
  <th>Price/Night</th>
  <th>Status</th>
  <th>Description</th>
  <th>Image</th>
  <th>Action</th>
</tr>
</thead>

<tbody>
<?php
// Your existing PHP backend loop goes here
// Example:
// foreach($rooms as $room){
//   echo "<tr>
//           <td>{$room['id']}</td>
//           <td>{$room['number']}</td>
//           <td>{$room['type']}</td>
//           <td>₹{$room['price']}</td>
//           <td><span class='status {$room['status']}'>{$room['status']}</span></td>
//           <td>{$room['description']}</td>
//           <td><img src='{$room['image']}' width='50' /></td>
//           <td>
//             <button class='btn-act btn-edit'>Edit</button>
//             <button class='btn-act btn-delete'>Delete</button>
//           </td>
//         </tr>";
// }
?>

<!-- Sample Row for Preview -->
<tr>


      
<?php
   foreach($room_arr as $value)
   {
?>
        <tr>
          <td scope="col" class="px-0"><?php echo $value->room_id?></td>
          <td scope="col" class="px-0"><?php echo $value->room_num?></td>
          <td scope="col" class="px-0"><?php echo $value->room_type?></td>
          <td scope="col" class="px-0"><?php echo $value->room_price_per_night?></td>
          <td scope="col" class="px-0"><?php echo $value->room_status?></td>
          <td scope="col" class="px-0"><?php echo $value->room_description?></td>
            <td><img src="assets/rooms/<?php echo $value->room_image?>" width="60"></td>
            <td>
              <a href="edit_rooms?edit_room=<?php echo $value->room_id?>" class="btn btn-sm btn-warning">Edit</a>
              <a href="delete?del_room=<?php echo $value->room_id?>" class="btn btn-danger">Delete</a>
							<a href="status?room_status=<?php echo $value->room_id?>" class="btn btn-success"><?php echo $value->room_status?></a>
            </td>
        </tr>
<?php
   }
?>

</tbody>
</table>
</div>

</div>
</body>
</html>
