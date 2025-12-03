<?php
include "db-conn.php";

$result = mysqli_query($conn, "select * from orders order by order_date desc");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin - View Orders</title>
  <link rel="stylesheet" href="../Assets/css/bootstrap.min.css">
  <link href="public/dist/css/style.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f9f9f9;
    }
    .table {
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
    }
  </style>
</head>
<body>
<div id="main-wrapper">
  <?php include('header.php'); ?> 
  <div class="page-wrapper">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <h2 class="mb-4">Manage Orders</h2>

              <div class="table-responsive mt-5">
                <table class="table table-bordered text-center align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>Order ID</th>
                      <th>Customer Name</th>
                      <th>Total</th>
                      <th>Payment</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                      <td><?= $row['order_id']; ?></td>
                      <td><?= htmlspecialchars($row['fullname']); ?></td>
                      <td>₹<?= number_format($row['total_amount'], 2); ?></td>
                      <td><?= htmlspecialchars($row['payment_method']); ?></td>
                      <td>
                        <?php if ($row['status'] == 'Pending') { ?>
                          <span class="badge bg-warning text-dark">Pending</span>
                        <?php } else { ?>
                          <span class="badge bg-success">Confirmed</span>
                        <?php } ?>
                      </td>
                      <td>
                        <?php if ($row['status'] == 'Pending') { ?>
                          <a href="confirm-order.php?order_id=<?= $row['order_id']; ?>" class="btn btn-success btn-sm">
                            Confirm
                          </a>
                        <?php } else { ?>
                          <span class="text-success fw-bold">Confirmed</span>
                        <?php } ?>
                      </td>
                    </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
    <?php include('footer.php'); ?>
  </div>
</div>

</body>
</html>
