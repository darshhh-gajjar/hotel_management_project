<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sign Up — Green Card Theme</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --green-600:#16a34a;
      --green-500:#22c55e;
      --green-50:#f0fdf4;
      --white:#ffffff;
      --muted:#6b7280;
      --card-radius:18px;
      --glass:rgba(255,255,255,0.6);
      --shadow:0 10px 30px rgba(2,6,23,0.12);
      font-family:'Inter',system-ui,-apple-system,'Segoe UI',Roboto,Arial;
    }

    *{box-sizing:border-box}
    body{
      margin:0;
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      background:linear-gradient(180deg,#ecfdf5 0%, #f0fff4 40%, #ffffff 100%);
      color:#0f172a;
      padding:32px;
    }

    .wrap{
      width:100%;
      max-width:980px;
      display:grid;
      grid-template-columns:1fr 420px;
      gap:32px;
      align-items:center;
    }

    .panel{
      padding:32px;
      border-radius:var(--card-radius);
      background:linear-gradient(135deg,rgba(34,197,94,0.07),rgba(16,163,74,0.03));
      box-shadow:var(--shadow);
      display:flex;
      flex-direction:column;
      gap:20px;
      min-height:320px;
    }

    .logo{
      width:56px;
      height:56px;
      border-radius:12px;
      background:linear-gradient(135deg,var(--green-600),var(--green-500));
      display:grid;
      place-items:center;
      color:var(--white);
      font-weight:700;
      font-size:20px;
      box-shadow:0 8px 20px rgba(16,163,74,0.18);
    }

    .card{
      background:var(--white);
      border-radius:calc(var(--card-radius) - 6px);
      padding:28px;
      box-shadow:0 8px 30px rgba(10,20,15,0.06);
      border:1px solid rgba(16,163,74,0.06);
    }

    h2{margin:0 0 8px 0;font-size:20px}
    .lead{margin:0 0 18px 0;color:var(--muted);font-size:14px}

    .form-group{margin-bottom:14px}
    label{
      display:block;
      font-size:13px;
      color:#0f172a;
      margin-bottom:8px;
      font-weight:600;
    }

    input,textarea,select{
      width:100%;
      padding:12px 14px;
      border-radius:10px;
      border:1px solid rgba(15,23,42,0.06);
      font-size:15px;
      background:linear-gradient(180deg,var(--white),#fbfff9);
      transition:box-shadow .18s,transform .12s,border-color .12s;
      outline:none;
      resize:none;
    }
    input:focus,textarea:focus,select:focus{
      box-shadow:0 6px 20px rgba(34,197,94,0.12);
      border-color:var(--green-500);
      transform:translateY(-1px);
    }

    .btn-primary{
      display:inline-flex;
      justify-content:center;
      padding:10px 14px;
      border-radius:10px;
      border:0;
      font-weight:600;
      font-size:15px;
      width:100%;
      cursor:pointer;
      background:linear-gradient(90deg,var(--green-600),var(--green-500));
      color:var(--white);
      box-shadow:0 8px 20px rgba(34,197,94,0.14);
    }

    @media (max-width:900px){
      .wrap{grid-template-columns:1fr;}
      .panel{order:2;}
    }
  </style>

</head>
<body>

  <main class="wrap">

    <!-- Left panel -->
    <section class="panel">
      <div class="brand" style="display:flex;gap:12px;align-items:center">
        <div class="logo">H</div>
        <div>
          <strong style="font-size:16px;display:block">Hotel Royal Banquet</strong>
          <small style="color:var(--muted)">Create account • Quick & secure</small>
        </div>
      </div>

      <h1>Create your account</h1>
      <p style="color:var(--muted)">Fill your details to continue.</p>

      <div style="margin-top:auto;">
        <p class="small" style="font-size:13px;color:var(--muted)">
          Already have an account? 
          <a href="signup" style="color:var(--green-600);font-weight:600;text-decoration:none">Sign in</a>
        </p>
      </div>
    </section>

    <!-- Right card -->
    <aside class="card">

      <h2>Sign Up</h2>
      <p class="lead">Enter your personal details</p>

      <form action="register" method="post">

        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="full_name" placeholder="Darshan Gajjar" required>
        </div>

        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" placeholder="darshhh1234" required>
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" placeholder="example@gmail.com" required>
        </div>

        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" placeholder="9123456789" required>
        </div>

        <div class="form-group">
          <label>Gender</label>
          <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="other">Other</option>
          </select>
        </div>

        <div class="form-group">
          <label>Address</label>
          <textarea name="address" rows="3" placeholder="Street , Area and House no" required></textarea>
        </div>

        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" placeholder="Make a strong Password" required>
        </div>

        <button type="submit" class="btn-primary" name="submit">Create Account</button>

      </form>
    </aside>

  </main>

</body>
</html>
