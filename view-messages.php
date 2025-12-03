<?php
session_start();
if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
    exit;
}

include "db-conn.php";
$result = mysqli_query($conn, "select * from contact_messages order by created_at desc");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Messages</title>
  <link rel="stylesheet" type="text/css" href="public/assets/extra-libs/multicheck/multicheck.css">
  <link href="public/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
  <link href="public/dist/css/style.min.css" rel="stylesheet">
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
                <h4 class="card-title mb-4">Contact Messages</h4>

                <div class="table-responsive">
                  <table id="zero_config" class="table table-striped table-bordered">
                    <thead class="table-dark text-center">
                      <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Date</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                      if (mysqli_num_rows($result) > 0) {
                          $count = 1;
                          while ($row = mysqli_fetch_assoc($result)) { ?>
                              <tr>
                                <td class="text-center"><?php echo $count++; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>
                                <td class="text-center"><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></td>
                              </tr>
                          <?php }
                      } else {
                          echo "<tr><td colspan='6' class='text-center text-muted'>No messages found</td></tr>";
                      }
                      ?>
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
