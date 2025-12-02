<?php
include 'db-conn.php';
session_start();

// 🟢 Fetch all active categories for dropdown
$cat_query = "SELECT * FROM ec_categories";
$cat_result = mysqli_query($conn, $cat_query);

// 🟢 Add Subcategory
$message = "";
if (isset($_POST['add_subcategory'])) {
    $category_id = $_POST['cate_id'];
    $subcategory_name = $_POST['subcategory_name'];
    $status = $_POST['status'];

    if ($category_id == "" || $subcategory_name == "") {
        $message = "<div class='alert alert-danger'>⚠️ Please select category and enter subcategory name.</div>";
    } else {
        $insert = "INSERT INTO ec_subcategories (cate_id, subcategory_name, status) 
                   VALUES ('$category_id', '$subcategory_name', '$status')";
        $result = mysqli_query($conn, $insert);

        if ($result) {
            $message = "<div class='alert alert-success'>✅ Subcategory added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Error adding subcategory: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Subcategory</title>
  <link href="public/dist/css/style.min.css" rel="stylesheet">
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
               <div class="col-md-12">
                  <div class="card">
                     <!-- ✅ FIXED FORM ACTION -->
                     <form class="form-horizontal" method="POST" action="">
                       <div class="card-body">
                           <h4 class="card-title mb-3">➕ Add New Subcategory</h4>

                           <?php echo $message; ?>

                           <div class="row">
                              <!-- Category Dropdown -->
                              <div class="form-group col-md-6 mb-3">
                                 <label for="cate_id" class="col-form-label fw-semibold">Select Category</label>
                                 <select name="cate_id" id="cate_id" class="form-control" required>
                                    <option value="">-- Select Category --</option>
                                    <?php while ($cat = mysqli_fetch_assoc($cat_result)) { ?>
                                        <option value="<?= $cat['cate_id']; ?>">
                                            <?= htmlspecialchars($cat['cate_name']); ?>
                                        </option>
                                    <?php } ?>
                                 </select>
                              </div>

                              <!-- Subcategory Name -->
                              <div class="form-group col-md-6 mb-3">
                                 <label for="subcategory_name" class="col-form-label fw-semibold">Subcategory Name</label>
                                 <input 
                                    type="text" 
                                    class="form-control" 
                                    id="subcategory_name" 
                                    name="subcategory_name" 
                                    placeholder="Enter Subcategory Name" 
                                    required>
                              </div>

                              <!-- Status -->
                              <div class="form-group col-md-6 mb-3">
                                 <label for="status" class="col-form-label fw-semibold">Status</label>
                                 <select name="status" id="status" class="form-control">
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                 </select>
                              </div>
                           </div>
                        </div>

                        <div class="border-top">
                           <div class="card-body text-end">
                              <!-- ✅ FIXED BUTTON NAME -->
                              <button type="submit" name="add_subcategory" class="btn btn-primary">
                                 Submit
                              </button>
                              <a href="view-subcategories.php" class="btn btn-secondary">
                                 View Subcategories
                              </a>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
         <?php include('footer.php'); ?>
      </div>
   </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
