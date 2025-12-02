<?php
include "categories.php"; 
?>
<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>View Categories</title>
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
                        <h5 class="card-title mb-3">View Categories</h5>
                        <a href="add-categories.php" class="btn btn-primary">
                           <i class="fa fa-plus"></i> Add New Category
                        </a>
                        <div class="table-responsive mt-5">
                           <table id="zero_config" class="table table-striped table-bordered">
                              <thead>
                                 <tr>
                                    <th>#</th>
                                    <th>Category ID</th>
                                    <th>Category Name</th>
                                    
                                    <th>Action</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php get_categories(); ?>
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
