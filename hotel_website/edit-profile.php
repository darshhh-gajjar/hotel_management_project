<?php include_once('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Profile - VegFoods</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* ==============================
   GLASSMORPHISM THEME
   ============================== */

body {
    background: linear-gradient(135deg, #e8f5ee, #f6fff9);
    min-height: 100vh;
    overflow-x: hidden;
}

/* Navbar */
.navbar {
    background: rgba(255,255,255,0.75);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(47,143,91,0.2);
}

.navbar-brand {
    color: #2f8f5b !important;
    font-weight: 700;
    letter-spacing: 1px;
}

/* Card - Glass Effect */
.card {
    background: rgba(255,255,255,0.55);
    backdrop-filter: blur(18px);
    border-radius: 18px;
    border: 1px solid rgba(255,255,255,0.35);
    animation: fadeUp 0.8s ease;
}

.card-body {
    padding: 32px;
}

/* Heading */
h3 {
    color: #2f8f5b;
    font-weight: 600;
}

/* Labels */
.form-label {
    color: #3b6f52;
    font-weight: 500;
}

/* Inputs */
.form-control {
    background: rgba(255,255,255,0.7);
    border-radius: 12px;
    border: 1px solid #cfe6d8;
    padding: 11px;
    transition: all 0.3s ease;
}

.form-control:focus {
    background: #ffffff;
    border-color: #2f8f5b;
    box-shadow: 0 0 0 0.2rem rgba(47,143,91,0.25);
    transform: scale(1.02);
}

/* Radio Buttons */
input[type="radio"] {
    accent-color: #2f8f5b;
    margin-left: 8px;
    margin-right: 15px;
}

/* Gradient Button */
.btn-primary {
    background: linear-gradient(135deg, #34c17b, #2f8f5b);
    border: none;
    border-radius: 14px;
    padding: 12px;
    font-weight: 600;
    letter-spacing: 0.5px;
    transition: all 0.4s ease;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2f8f5b, #24945b);
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 10px 25px rgba(47,143,91,0.35);
}

/* Profile Button */
.btn-outline-primary {
    color: #2f8f5b;
    border-color: #2f8f5b;
}

.btn-outline-primary:hover {
    background: #2f8f5b;
    color: #fff;
}

/* Alert */
.alert-danger {
    border-radius: 12px;
}

/* ==============================
   MOBILE ANIMATIONS
   ============================== */

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Mobile Optimization */
@media (max-width: 768px) {
    .card {
        animation: slideUp 0.7s ease;
    }
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index">VEGFOODS</a>
    <div class="d-flex ms-auto">
      <a href="profile" class="btn btn-outline-primary">Profile</a>
    </div>+
  </div>
</nav>

<!-- Edit Profile -->
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow-lg">
        <div class="card-body">

          <h3 class="text-center mb-4">Edit Profile</h3>

          <?php if (!empty($error)) { ?>
            <div class="alert alert-danger text-center">
              <?php echo $error; ?>
            </div>
          <?php } ?>

          <form method="POST" action="">

            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="full_name" class="form-control"
                     value="<?php echo $fetch->full_name; ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control"
                     value="<?php echo $fetch->username; ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control"
                     value="<?php echo $fetch->email; ?>">
            </div>

            <div class="mb-3">
              <label class="form-label">Phone</label>
              <input type="number" name="phone" class="form-control"
                     value="<?php echo $fetch->phone; ?>">
            </div>

            <?php $gender = $fetch->gender; ?>
            <div class="mb-3">
              <label class="form-label">Gender</label><br>
              Male
              <input type="radio" name="gender" value="Male"
                <?php if ($gender=="Male") { echo "checked"; } ?>>
              Female
              <input type="radio" name="gender" value="Female"
                <?php if ($gender=="Female") { echo "checked"; } ?>>
            </div>

            <div class="mb-3">
              <label class="form-label">Address</label>
              <input type="text" name="address" class="form-control"
                     value="<?php echo $fetch->address; ?>">
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100">
              Save Changes
            </button>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
