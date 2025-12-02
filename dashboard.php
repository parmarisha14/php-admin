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
      border: none;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      color: #fff;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
    }

    .card i {
      font-size: 35px;
      margin-bottom: 10px;
    }

    .card h5 {
      font-size: 36px;
      font-weight: 700;
    }

    .card small {
      font-size: 16px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.9);
    }

    /* Gradient backgrounds */
    .bg-users { background: linear-gradient(135deg, #36d1dc, #5b86e5); }
    .bg-products { background: linear-gradient(135deg, #43e97b, #38f9d7); }
    .bg-orders { background: linear-gradient(135deg, #ff9a9e, #fad0c4); }
    .bg-pending { background: linear-gradient(135deg, #f7971e, #ffd200); }
    .bg-current { background: linear-gradient(135deg, #56ccf2, #2f80ed); }
    .bg-confirmed { background: linear-gradient(135deg, #00b09b, #96c93d); }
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
            