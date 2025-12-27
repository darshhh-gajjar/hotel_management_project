<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Create Account — Admin Portal</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* Dashboard Color Theme */
:root {
  --bg: #f4f7fb;
  --card: rgba(255, 255, 255, 0.55);
  --glass-border: rgba(255,255,255,0.35);

  --accent1: #4e9cff;
  --accent2: #6dd5fa;
  --accent3: #a4e3ff;

  --text-dark: #1d1f23;
  --text-muted: #6f7782;

  --shadow-soft: 0 4px 25px rgba(0,0,0,0.08);
  --shadow-hover: 0 10px 45px rgba(0,0,0,0.15);
}

body{
  font-family:Poppins, sans-serif;
  height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  overflow:hidden;
  margin:0;
  background: var(--bg);
  position:relative;
}

/* Floating Pastel Blobs (Dashboard theme) */
.shape{
  position:absolute; border-radius:50%; filter:blur(120px); opacity:.28;
}
.shape1{width:300px; height:300px; background:var(--accent1); bottom:10%; left:10%;}
.shape2{width:250px; height:250px; background:var(--accent2); top:12%; right:12%;}
.shape3{width:260px; height:260px; background:var(--accent3); top:40%; right:30%; opacity:.18;}

/* Glass Box */
.glass-box{
  width:460px; padding:32px; border-radius:22px;
  backdrop-filter: blur(14px);
  background: var(--card);
  border:1px solid var(--glass-border);
  box-shadow: var(--shadow-soft);
  animation: fadeIn .9s ease;
  color: var(--text-dark);
}

/* Inputs */
.glass-box input{
  background: rgba(255,255,255,0.25);
  border: 1px solid var(--glass-border);
  color: #000;
}
.glass-box input::placeholder{
  color: var(--text-muted);
}

/* Title Colors */
h3, p { color: var(--text-dark); }

/* Button Theme */
.btn-custom{
  background: var(--accent1);
  color:#fff;
  font-weight:600;
  border-radius:12px;
  transition:.3s;
}
.btn-custom:hover{
  background: var(--accent2);
  box-shadow: var(--shadow-hover);
  transform: translateY(-3px);
}

/* Social Buttons */
.social-btn{
  background:#fff;
  color:#333;
  border-radius:10px;
  width:100%;
  padding:10px;
  font-weight:500;
  border:none;
  transition:.3s;
}
.social-btn:hover{
  background:#f3f3f3;
}

/* Links */
a{
  color:var(--accent1);
  text-decoration:none;
}
a:hover{
  color:var(--accent2);
  text-decoration:underline;
}

@keyframes fadeIn {
  from{opacity:0; transform:translateY(20px);}
  to{opacity:1; transform:translateY(0);}
}
</style>
</head>

<body>

<!-- Dashboard Theme Blobs -->
<div class="shape shape1"></div>
<div class="shape shape2"></div>
<div class="shape shape3"></div>

<div class="glass-box shadow">
  <div class="illustration mb-2 text-center">
    <img src="images/img10.jpg" style="width:40px;height:40px;border-radius:6px;">
  </div>

  <h3 class="text-center fw-bold">Create Account</h3>
  <p class="text-center mb-4">Join our portal</p>

  <form>
    <div class="mb-3"><input type="text" class="form-control" placeholder="Full Name"></div>
    <div class="mb-3"><input type="email" class="form-control" placeholder="Email"></div>
    <div class="mb-3"><input type="text" class="form-control" placeholder="Phone"></div>

    <div class="mb-3" style="color:var(--text-dark);">
      Gender<br>
      <label><input type="radio" name="gender" value="Male"> Male</label>
      <label class="ms-2"><input type="radio" name="gender" value="Female"> Female</label>
      <label class="ms-2"><input type="radio" name="gender" value="Other"> Other</label>
    </div>

    <div class="mb-3"><input type="password" class="form-control" placeholder="Password"></div>
    <div class="mb-3"><input type="password" class="form-control" placeholder="Confirm Password"></div>

    <button class="btn btn-custom w-100 py-2 mb-3">Sign Up</button>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<button type="button" class="social-btn mb-2">
  <i class="fab fa-google"></i> Continue with Google
</button>

<button type="button" class="social-btn mb-3">
  <i class="fab fa-facebook-f"></i> Continue with Facebook
</button>

<small class="d-block text-center text-muted">Already have an account?
  <a href="index">Login</a></small>

  </form>
</div>

</body>
</html>
