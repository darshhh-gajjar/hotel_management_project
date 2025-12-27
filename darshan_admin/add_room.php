<?php include 'sidebar.php'; ?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Add Room</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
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

body {
  background: var(--bg);
  font-family: 'Poppins', sans-serif;
  margin:0;
  display:flex;
  min-height:100vh;
  padding:0;
  position:relative;
}

/* Floating shapes */
.shape {
  position: fixed;
  border-radius: 50%;
  filter: blur(140px);
  opacity: .25;
  z-index: -1;
}
.shape1 { width:300px;height:300px;background:var(--accent1);top:5%;left:10%; }
.shape2 { width:260px;height:260px;background:var(--accent2);bottom:10%;right:10%; }

/* Main Content */
.main-content {
  margin-left: 260px;
  padding: 50px;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
}

/* Glass Form */
.room-form-card {
  max-width: 1100px;
  width: 100%;
  padding: 40px;
  margin: auto;
  background: var(--card);
  border-radius: 22px;
  border: 1px solid var(--glass-border);
  backdrop-filter: blur(12px);
  box-shadow: var(--shadow-soft);
  transition: .3s;
}
.room-form-card:hover {
  transform: translateY(-5px);
  box-shadow: var(--shadow-hover);
}

.form-title {
  font-size: 28px;
  font-weight: 700;
  text-align: center;
  margin-bottom: 25px;
  color: var(--text-dark);
}

.form-control, textarea {
  background: rgba(255,255,255,0.45);
  border: 1px solid rgba(255,255,255,0.65);
  border-radius: 12px;
  padding: 12px;
  color: var(--text-dark);
}

label {
  font-weight: 600;
  color: #333;
}

.btn-submit {
  width: 100%;
  padding: 14px;
  border-radius: 12px;
  background: var(--accent1);
  color:#fff;
  font-weight:600;
  border:none;
  transition:.3s;
  box-shadow: var(--shadow-soft);
}
.btn-submit:hover {
  background: var(--accent2);
  transform: translateY(-3px);
  box-shadow: var(--shadow-hover);
}
</style>
</head>

<body>

<div class="shape shape1"></div>
<div class="shape shape2"></div>

<div class="main-content">
  <div class="room-form-card">
    <h3 class="form-title">Add Room</h3>

    <form action="" method="POST" enctype="multipart/form-data">

      <div class="mb-3">
        <label>Room Number</label>
        <input name="room_num" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Room Type</label>
        <input name="room_type" class="form-control" placeholder="Example: Deluxe Room" required>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label>Price Per Night</label>
          <input type="number" step="0.01" name="room_price_per_night" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label>Status</label>
          <input name="room_status" class="form-control" placeholder="Available / Booked / Maintenance" required>
        </div>
      </div>

      <div class="mb-3">
        <label>Description</label>
        <textarea name="room_description" class="form-control" rows="2" required></textarea>
      </div>

      <div class="mb-3">
        <label>Room Image</label>
        <input type="file" name="room_image" class="form-control" required>
      </div>

      <button type="submit" name="submit" class="btn-submit">Add Room</button>
    </form>

  </div>
</div>

</body>
</html>
