<?php
session_start();
include 'db-conn.php';

if (!isset($_SESSION['admin_user'])) {
    header("Location: index.php");
}

$message = "";

if (isset($_GET['delete'])) {
    $sub_id = intval($_GET['delete']);
    $delete_query = "delete from ec_subcategories where subcate_id = $sub_id";
    $delete_result = mysqli_query($conn, $delete_query);

    if ($delete_result) {
        $message = "<div class='alert alert-success'>Subcategory deleted successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error deleting subcategory.</div>";
    }
}

$query = "
    select s.subcate_id, s.subcategory_name, s.status, c.cate_name
    from ec_subcategories s
    left join ec_categories c on s.cate_id = c.cate_id
";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>View Subcategories</title>

   <link rel="stylesheet" href="public/assets/extra-libs/multicheck/multicheck.css">
   <link rel="stylesheet" href="public/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css">
   <link rel="stylesheet" href="public/dist/css/style.min.css">
</head>

<body>
<div id="main-wrapper">
   <?php include('header.php'); ?>

   <div class="page-wrapper">
      <div class="container-fluid">
         <div class="row">
            <div class="col-md-12">
               <div class="card shadow-sm border-0">
                  <div class="card-body">
                     <h4 class="card-title mb-3">View All Subcategories</h4>

                     <?= $message; ?>

                     <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                           <thead>
                              <tr class="text-center">
                                 <th>#</th>
                                 <th>Subcategory Name</th>
                                 <th>Category</th>
                                 <th>Status</th>
                                 <th>Action</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                              if (mysqli_num_rows($result) > 0) {
                                  $i = 1;
                                  while ($row = mysqli_fetch_assoc($result)) {
                              ?>
                                      <tr class="text-center">
                                         <td><?= $i++; ?></td>
                                         <td><?= htmlspecialchars($row['subcategory_name']); ?></td>
                                         <td><?= htmlspecialchars($row['cate_name']); ?></td>

                                         <td>
                                            <?php if ($row['status'] == 'Active') { ?>
                                                <span class="badge bg-success">Active</span>
                                            <?php } else { ?>
                                                <span class="badge bg-secondary">Inactive</span>
                                            <?php } ?>
                                         </td>

                                         <td>
                                            <a href="view-subcategories.php?delete=<?= $row['subcate_id']; ?>"
                                               onclick="return confirm('Delete this subcategory?');"
                                               class="btn btn-sm btn-danger">
                                               Delete
                                            </a>
                                         </td>
                                      </tr>
                              <?php
                                  }
                              } else {
                                  echo "<tr><td colspan='5' class='text-center text-muted'>No subcategories found.</td></tr>";
                              }
                              ?>
                           </tbody>
                        </table>
                     </div>

                     <div class="text-end mt-3">
                        <a href="add-sub-categories.php" class="btn btn-primary">
                           Add New Subcategory
                        </a>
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
