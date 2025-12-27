<?php include 'sidebar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Food Order</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

/* Background */
body{
  font-family:'Poppins',sans-serif;
  background:linear-gradient(135deg,#091921,#0c2c32,#05161d);
  margin:0;padding:0;
  display:flex;
  overflow-x:hidden;
}

/* Floating 3D gold particles */
.particle{
 position:fixed;
 width:18px;height:18px;
 background:radial-gradient(circle,#ffdf85,#d4af37);
 border-radius:50%;
 filter:blur(1px);
 opacity:0.8;
 animation:float 6s infinite linear;
 z-index:-1;
}
.p1{top:10%;left:20%;animation-duration:7s;}
.p2{top:80%;left:50%;animation-duration:9s;}
.p3{top:50%;left:90%;animation-duration:6s;}

@keyframes float{
 0%{transform:translateY(0) translateX(0);}
 50%{transform:translateY(-25px) translateX(15px);}
 100%{transform:translateY(0) translateX(0);}
}

/* Main Section */
.main-content{
 margin-left:260px;
 padding:40px;
 width:calc(100% - 260px);
}

/* Glass Card */
.room-form-card{
 width:70%;
 padding:35px;
 background:rgba(255,255,255,0.08);
 backdrop-filter:blur(12px);
 border-radius:18px;
 border:1px solid rgba(255,215,100,0.4);
 position:relative;
 overflow:hidden;
 animation:fadeIn 0.8s ease;
}
@keyframes fadeIn{
 from{opacity:0;transform:translateY(20px);}
 to{opacity:1;transform:translateY(0);}
}

/* Gold neon border animation */
.room-form-card::before{
 content:"";
 position:absolute;
 inset:0;
 border-radius:18px;
 padding:2px;
 background:linear-gradient(120deg,#d4af37,#ffedb0,#b58a2a,#d4af37);
 -webkit-mask:
   linear-gradient(#000 0 0) content-box,
   linear-gradient(#000 0 0);
 mask-composite:exclude;
 animation:borderGlow 4s linear infinite;
}
@keyframes borderGlow{
 0%{background-position:0 0;}
 100%{background-position:300% 0;}
}

/* Form Heading */
.form-title{
 text-align:center;
 color:#ffd875;
 font-size:26px;
 letter-spacing:1px;
 margin-bottom:20px;
 font-weight:600;
 text-shadow:0 0 8px rgba(255,215,120,0.6);
}

/* Form Inputs */
.form-control, .form-select{
 background:rgba(255,255,255,0.15);
 border:1px solid rgba(255,255,255,0.35);
 color:#fff;
 border-radius:10px;
 padding:12px;
}
.form-select option{
 background:#0b1f25;
 color:#ffd875;
}
label{
 color:#ffdfa0;
 font-weight:500;
}

/* Gold button */
.btn-submit{
 width:100%;
 background:linear-gradient(135deg,#ffd875,#d4af37);
 color:#0b1f25;
 padding:12px;
 border-radius:10px;
 font-weight:600;
 border:none;
 transition:0.3s;
}
.btn-submit:hover{
 transform:translateY(-2px);
 background:linear-gradient(135deg,#e6c167,#c09b31);
}

/* TABLE THEME ↓ */
.table-wrapper{
 margin-top:50px;
 width:92%;
 background:rgba(255,255,255,0.07);
 padding:25px;
 border-radius:14px;
 backdrop-filter:blur(10px);
 border:1px solid rgba(255,215,100,0.4);
}

.custom-table{
 width:100%;
 color:#fff;
 border-collapse:separate;
 border-spacing:0 10px;
}

.custom-table th{
 background:rgba(255,255,255,0.15);
 padding:12px;
 text-align:left;
 border-radius:8px;
 color:#ffd875;
}

.custom-table td{
 background:rgba(255,255,255,0.08);
 padding:12px;
 border-radius:8px;
}

.custom-table tr:hover td{
 background:rgba(255,255,255,0.18);
 transition:0.3s;
}

</style>
</head>

<body>

<!-- 3D particles -->
<div class="particle p1"></div>
<div class="particle p2"></div>
<div class="particle p3"></div>

<div class="main-content">

  <div class="room-form-card">

    <h3 class="form-title">🍽️ Add Food Order</h3>

    <form action="insert_order.php" method="POST">
      
      <div class="mb-3">
        <label>Food Item</label>
        <input type="text" name="food_item" class="form-control" required>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label>Quantity</label>
          <input type="number" name="quantity" id="quantity" class="form-control" value="1" required>
        </div>

        <div class="col-md-6">
          <label>Price Per Item</label>
          <input type="number" name="price" id="price" step="0.01" class="form-control" required>
        </div>
      </div>

      <div class="mb-3">
        <label>Total Amount</label>
        <input type="number" name="total_amount" id="total_amount" step="0.01" class="form-control" readonly required>
      </div>

      <div class="mb-3">
        <label>Order Status</label>
        <select name="order_status" class="form-select">
          <option value="Pending">Pending</option>
          <option value="Preparing">Preparing</option>
          <option value="Delivered">Delivered</option>
          <option value="Cancelled">Cancelled</option>
        </select>
      </div>

      <button type="submit" class="btn-submit">Add Order</button>
    </form>
  </div>

  <!-- Optional TABLE UI for order list -->
  <div class="table-wrapper mt-5">
    <table class="custom-table">
      <thead>
        <tr>
          <th>Food Item</th>
          <th>Qty</th>
          <th>Price</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Burger</td>
          <td>2</td>
          <td>120</td>
          <td>240</td>
          <td>Pending</td>
        </tr>
      </tbody>
    </table>
  </div>

</div>

<script>
document.getElementById("quantity").addEventListener("input", calc);
document.getElementById("price").addEventListener("input", calc);

function calc(){
 let q = document.getElementById("quantity").value;
 let p = document.getElementById("price").value;
 document.getElementById("total_amount").value = (q*p).toFixed(2);
}
</script>

</body>
</html>
