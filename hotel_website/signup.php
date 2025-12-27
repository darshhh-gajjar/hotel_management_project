<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login — Green Card Theme</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --green-600:#16a34a;
      --green-500:#22c55e;
      --green-50:#f0fdf4;
      --white:#ffffff;
      --muted:#6b7280;
      --card-radius:18px;
      --glass: rgba(255,255,255,0.6);
      --shadow: 0 10px 30px rgba(2,6,23,0.12);
      font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Arial;
    }

    *{box-sizing:border-box}
    body{
      margin:0;
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      background: linear-gradient(180deg, #ecfdf5 0%, #f0fff4 40%, #ffffff 100%);
      color:#0f172a;
      padding:32px;
    }

    .wrap{
      width:100%;
      max-width:980px;
      display:grid;
      grid-template-columns: 1fr 420px;
      gap:32px;
      align-items:center;
    }

    .panel{
      padding:32px;
      border-radius:var(--card-radius);
      background: linear-gradient(135deg, rgba(34,197,94,0.07), rgba(16,163,74,0.03));
      box-shadow:var(--shadow);
      display:flex;
      flex-direction:column;
      gap:20px;
      min-height:320px;
    }

    .panel .brand{display:flex;gap:12px;align-items:center}
    .logo{
      width:56px;height:56px;border-radius:12px;
      background:linear-gradient(135deg,var(--green-600),var(--green-500));
      display:grid;place-items:center;color:var(--white);
      font-weight:700;font-size:20px;
      box-shadow:0 8px 20px rgba(16,163,74,0.18);
    }

    .panel h1{margin:0;font-size:22px}
    .panel p{margin:0;color:var(--muted)}

    .card{
      background:var(--white);
      border-radius:calc(var(--card-radius) - 6px);
      padding:28px;
      box-shadow:0 8px 30px rgba(10,20,15,0.06);
      border:1px solid rgba(16,163,74,0.06);
    }

    .card h2{margin:0 0 8px;font-size:20px}
    .card p.lead{margin:0 0 18px;color:var(--muted);font-size:14px}

    .form-group{margin-bottom:14px}
    label{display:block;font-size:13px;color:#0f172a;margin-bottom:8px;font-weight:600}

    input[type="email"],input[type="password"]{
      width:100%;padding:12px 14px;border-radius:10px;
      border:1px solid rgba(15,23,42,0.06);font-size:15px;
      background:linear-gradient(180deg,var(--white),#fbfff9);
      transition:box-shadow .18s,border-color .12s,transform .12s;
      outline:none;
    }

    input:focus{
      box-shadow:0 6px 20px rgba(34,197,94,0.12);
      border-color:var(--green-500);
      transform:translateY(-1px);
    }

    .row{display:flex;gap:12px;align-items:center;justify-content:space-between}
    .remember{display:flex;align-items:center;gap:8px;font-size:14px;color:var(--muted)}

    .btn{
      display:inline-flex;align-items:center;gap:10px;
      padding:10px 14px;border-radius:10px;border:0;
      font-weight:600;font-size:15px;cursor:pointer;
    }

    .btn-primary{
      background:linear-gradient(90deg,var(--green-600),var(--green-500));
      color:var(--white);
      box-shadow:0 8px 20px rgba(34,197,94,0.14);
      width:100%;
    }

    .divider{height:1px;background:linear-gradient(90deg,transparent,#eef2ff,transparent);margin:18px 0}

    .socials{display:flex;gap:10px}
    .socials button{
      flex:1;border-radius:10px;padding:10px 12px;
      border:1px solid rgba(15,23,42,0.06);
      background:var(--green-50);font-weight:600;
      cursor:pointer;
    }

    .small{font-size:13px;color:var(--muted)}

    .toggle-pass{background:none;border:0;color:var(--muted);cursor:pointer;font-weight:600}

    @media (max-width:900px){
      .wrap{grid-template-columns:1fr;}
      .panel{order:2}
    }
  </style>
</head>
<body>

<main class="wrap" aria-labelledby="loginTitle">

  <section class="panel">
    <div class="brand">
      <div class="logo">H</div>
      <div>
        <strong style="font-size:16px;display:block">Hotel Royal Banquet</strong>
        <small style="color:var(--muted)">Secure access</small>
      </div>
    </div>

    <h1 id="loginTitle">Welcome back 👋</h1>
    <p>Sign in to continue. Fast, secure, and accessible.</p>

    <div style="margin-top:auto;">
      <p class="small">New here?
        <a href="register" style="color:var(--green-600);font-weight:600;text-decoration:none">Create an account</a>
      </p>
    </div>
  </section>

  <aside class="card" aria-label="Login Form">
    <h2>Sign in</h2>
    <p class="lead">Use your email and password to sign in</p>

    <!-- ❗ FIXED: ACTION SET TO YOUR ROUTE -->
    <form method="post" action="signup">

      <div class="form-group">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required placeholder="you@example.com">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div style="display:flex;gap:8px;align-items:center">
          <input id="password" name="password" type="password" required placeholder="Enter your password">
          <button type="button" class="toggle-pass" id="togglePass">Show</button>
        </div>
      </div>

      <div class="form-group row">
        <label class="remember">
          <input type="checkbox"> Remember me
        </label>
        <a href="#" class="small" style="color:var(--green-600);text-decoration:none">Forgot password?</a>
      </div>

      <button type="submit" name="submit" class="btn btn-primary">Sign in</button>

      <div class="divider"></div>

      <div class="socials">
        <button type="button">Google</button>
        <button type="button">GitHub</button>
      </div>

      <p class="small" style="margin-top:12px">
        By continuing you agree to our <a href="#" style="color:var(--green-600)">Terms</a> and
        <a href="#" style="color:var(--green-600)">Privacy Policy</a>.
      </p>

    </form>
  </aside>

</main>

<script>
  // PASSWORD SHOW/HIDE (WORKING)
  const pass = document.getElementById('password');
  const toggle = document.getElementById('togglePass');

  toggle.addEventListener('click', () => {
    const show = pass.type === "password";
    pass.type = show ? "text" : "password";
    toggle.textContent = show ? "Hide" : "Show";
  });
</script>

</body>
</html>
