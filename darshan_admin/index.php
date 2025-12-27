            <!doctype html>
            <html lang="en">
            <head>
            <meta charset="utf-8">
            <title>Login — Admin Portal</title>
            <meta name="viewport" content="width=device-width,initial-scale=1">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

            <style>
            body{
              font-family:Poppins,sans-serif;
              height:100vh;
              display:flex;
              align-items:center;
              justify-content:center;
              overflow:hidden;
              margin:0;

              /* White pastel gradient */
              background: linear-gradient(180deg, #ffffff 0%, #f6f7f8 50%, #e9ecef 100%);
              position:relative;
            }

            /* Soft pastel glow */
            .wave{
              position:absolute;
              width:150%;
              height:130%;
              top:-20%;
              left:-25%;
              background:radial-gradient(circle, rgba(0, 180, 255, 0.2) 0%, rgba(255,255,255,0) 70%);
              filter:blur(90px);
            }

            /* Curved soft waves */
            .bg-curves{
              position:absolute;
              width:100%;
              height:100%;
              top:0;
              left:0;
              pointer-events:none;
              opacity:0.23;
            }
            .bg-curves path{
              fill:rgba(100,180,255,0.18);
            }

            /* Floating neon blue shapes */
            .shape{
            position:absolute;
            border-radius:50%;
            opacity:0.2;
            animation:float 6s infinite ease-in-out;
            box-shadow:0 0 30px rgba(0, 150, 255,0.6), 0 0 60px rgba(0, 150, 255,0.4);
            }
            .shape1{
            width:180px;
            height:180px;
            background:#00aaff; /* Neon blue */
            top:5%;
            left:10%;
            }
            .shape2{
            width:120px;
            height:120px;
            background:#00ccff; /* Bright neon cyan */
            bottom:8%;
            right:15%;
            }

            @keyframes float{
            0%,100%{transform:translateY(0);}
            50%{transform:translateY(-20px);}
            }

            /* Glass card */
            .glass-box{
            width:430px;
            padding:32px;
            border-radius:20px;
            backdrop-filter:blur(20px);
            background:rgba(255,255,255,0.65);
            border:1px solid rgba(200,200,200,0.4);
            color:#333;
            animation:fadeIn 0.9s ease;
            }
            .glass-box input{
            background:rgba(255,255,255,0.6);
            border:1px solid rgba(180,180,180,0.4);
            color:#333;
            }
            .glass-box input::placeholder{color:#777;}

            /* Buttons soft pastel */
            .btn-custom{
            background:#e6d7a9;
            color:#333;
            font-weight:600;
            border-radius:10px;
            border:none;
            }
            .btn-custom:hover{
            background:#d8c896;
            }

            /* Links pastel gold */
            a{color:#c8b477;}
            a:hover{text-decoration:underline;color:#b29d55;}

            /* Social buttons */
            .social-btn{
            background:#ffffff;
            color:#333;
            border-radius:8px;
            width:100%;
            padding:8px;
            font-weight:500;
            border:1px solid #ddd;
            }
            .social-btn:hover{background:#f5f5f5;}

            @keyframes fadeIn{
            from{opacity:0;transform:translateY(20px);}
            to{opacity:1;transform:translateY(0);}
            }

            .illustration img{
            width:40px;
            height:40px;
            border-radius:6px;
            margin:auto;
            display:block;
            }
            </style>
            </head>

            <body>

            <div class="wave"></div>

            <svg class="bg-curves" viewBox="0 0 1920 1080" preserveAspectRatio="none">
              <path d="M0,700 C500,500 900,900 1920,400 L1920,1080 L0,1080 Z"/>
              <path d="M0,800 C600,600 1200,1000 1920,500 L1920,1080 L0,1080 Z" fill="rgba(100,180,255,0.15)"/>
            </svg>

            <!-- Floating neon blue shapes -->
            <div class="shape shape1"></div>
            <div class="shape shape2"></div>

            <div class="glass-box shadow">
              <div class="illustration mb-2">
                <img src="images/img10.jpg" alt="">
              </div>

              <h3 class="text-center fw-bold">Welcome Back</h3>
              <p class="text-center mb-4">Login to continue</p>

              <form method="post" action="index" enctype="multipart/form-data">
                <div class="mb-3"><input type="email" name="aemail" class="form-control" placeholder="Email" required></div>
                <div class="mb-3"><input type="password" name="apassword" class="form-control" placeholder="Password" required></div>

                <button type="submit" name="submit" class="btn btn-custom w-100 py-2 mb-3">
                  Login
                </button>

                <button type="button" class="social-btn mb-2">
                  <i class="fab fa-google"></i> Continue with Google
                </button>

                <button type="button" class="social-btn mb-3">
                  <i class="fab fa-facebook-f"></i> Continue with Facebook
                </button>

              </form>
            </div>

            </body>
            </html> 
