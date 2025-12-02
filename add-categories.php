<?php include "db-conn.php"; ?>
<!DOCTYPE html>
<html>
<head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Add Category</title>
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
                     <form class="form-horizontal" method="POST" action="categories.php">
                        <div class="card-body">
                           <h4 class="card-title">Add New Category</h4>
                           <div class="row">
                              <div class="form-group col-md-6">
                                 <label for="cate_name" class="col-form-label">Category Name</label>
                                 <input 
                                    type="text" 
                                    class="form-control" 
                                    id="cate_name" 
                                    name="cate_name" 
                                    placeholder="Enter Category Name" 
                                    required
                                 >
                              </div>
                           </div>
                        </div>
                        <div class="border-top">
                           <div class="card-body">
                              <button type="submit" name="add-categories" class="btn btn-primary">
                                 Submit
                              </button>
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
</body>
</html>
