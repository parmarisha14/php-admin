<?php
session_start();
if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit;
}
include('db-conn.php');

// Total users
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM ec_register"))['total'];

// Total products
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM product"))['total'];

// Total orders
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"))['total'];

// Pending orders
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status='pending'"))['total'];

// Current (new) orders
$current_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status='new'"))['total'];

// Confirmed orders
$confirmed_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status='confirmed'"))['total'];
?>
?>
<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    
    
 
  
    
    <link href="public/assets/libs/flot/css/float-chart.css" rel="stylesheet">
  
    <link href="public/dist/css/style.min.css" rel="stylesheet">
    <style>
    body {
  background: #f5f7fb;
  font-family: 'Poppins', sans-serif;
}

.dashboard-container {
  padding: 50px 0;
}

.card {
  background: #ffffff;
  border: none;
  border-radius: 20px;
  padding: 30px 10px;
  text-align: center;
  box-shadow: 0 8px 18px rgba(0, 0, 0, 0.08);
  transition: 0.3s ease-in-out;
}

.card:hover {
  transform: translateY(-6px);
  box-shadow: 0 14px 28px rgba(0, 0, 0, 0.15);
}

.card i {
  font-size: 40px;
  margin-bottom: 12px;
}

.card h5 {
  font-size: 36px;
  font-weight: 700;
}

.card small {
  font-size: 16px;
  font-weight: 500;
}

.bg-users {
  color: #0077b6;
}

.bg-products {
  color: #2a9d8f;
}

.bg-orders {
  color: #e76f51;
}

.bg-pending {
  color: #9b2226;
}

.bg-confirmed {
  color: #264653;
}


    </style>
    
</head>

<body>
    
  
    
    <div id="main-wrapper">
        
       <?php include('header.php')?>
      
        <div class="page-wrapper">
            
               <div class="container dashboard-container">
    <div class="row g-4">
      <div class="col-md-4 col-lg-4">
        <div class="card bg-users p-4">
          <i class="fa-solid fa-users"></i>
          <h5><?php echo $total_users; ?></h5>
          <small>Total Users</small>
        </div>
      </div>

      <div class="col-md-4 col-lg-4">
        <div class="card bg-products p-4">
          <i class="fa-solid fa-box"></i>
          <h5><?php echo $total_products; ?></h5>
          <small>Total Products</small>
        </div>
      </div>

      <div class="col-md-4 col-lg-4">
        <div class="card bg-orders p-4">
          <i class="fa-solid fa-shopping-cart"></i>
          <h5><?php echo $total_orders; ?></h5>
          <small>Total Orders</small>
        </div>
      </div>

      <div class="col-md-4 col-lg-4">
        <div class="card bg-pending p-4">
          <i class="fa-solid fa-hourglass-half"></i>
          <h5><?php echo $pending_orders; ?></h5>
          <small>Pending Orders</small>
        </div>
      </div>

      

      <div class="col-md-4 col-lg-4">
        <div class="card bg-confirmed p-4">
          <i class="fa-solid fa-circle-check"></i>
          <h5><?php echo $confirmed_orders; ?></h5>
          <small>Confirmed Orders</small>
        </div>
      </div>
    </div>
  </div>

           
            

                    <!-- Column -->
                </div>
                
               
               
            </div>
   <?php include('footer.php')?>         
            