<?php
include 'db-conn.php';

$category_query = "SELECT * FROM ec_categories";
$category_result = mysqli_query($conn, $category_query);
if (!$category_result) {
    die("Error fetching categories: " . mysqli_error($conn));
}


$subcat_query = "SELECT * FROM ec_subcategories WHERE status='Active'";
$subcat_result = mysqli_query($conn, $subcat_query);
$subcategories = [];
while ($row = mysqli_fetch_assoc($subcat_result)) {
    $subcategories[$row['cate_id']][] = [
        'id' => $row['subcate_id'],
        'name' => $row['subcategory_name']
    ];
}


if (isset($_POST['add-product'])) {
    $pro_name = $_POST['pro-name'];
    $pro_desc = $_POST['pro-desc'];
    $stock = $_POST['stock'];
    $mrp = $_POST['mrp'];
    $selling_price = $_POST['selling_price'];
    $discount = $_POST['discount'];
    $category = $_POST['category'];
    $subcategory = $_POST['subcategory'];
    $brand = $_POST['brand'];
    $bottle_size = $_POST['bottle_size']; 
    $expiryDate = $_POST['expiryDate'];
    $status = $_POST['status'];

    $pro_image = "";
    if (!empty($_FILES['pro-image']['name'])) {
        $targetDir = "public/uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $filename = time() . "_" . basename($_FILES["pro-image"]["name"]);
        $targetFile = $targetDir . $filename;

        if (move_uploaded_file($_FILES["pro-image"]["tmp_name"], $targetFile)) {
            $pro_image = $filename;
        } else {
            echo "<script>alert('Failed to upload image');</script>";
        }
    }

  
    $sql = "INSERT INTO product 
            (pro_name, pro_desc, stock, mrp, selling_price, discount, pro_image, cate_id, subcate_id, brand, bottle_size, expiryDate, status)
            VALUES 
            ('$pro_name', '$pro_desc', '$stock', '$mrp', '$selling_price', '$discount', '$pro_image', '$category', '$subcategory', '$brand', '$bottle_size', '$expiryDate', '$status')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('✅ Product added successfully'); window.location='view-products.php';</script>";
    } else {
        echo "<script>alert('❌ Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Product</title>
  <link href="public/dist/css/style.min.css" rel="stylesheet">

  <script>
    // 🟢 JavaScript for dependent subcategories
    const subcategories = <?php echo json_encode($subcategories); ?>;

    function updateSubcategories() {
      const categorySelect = document.getElementById('category');
      const subcatSelect = document.getElementById('subcategory');
      const selectedCategory = categorySelect.value;

      subcatSelect.innerHTML = '<option value="">Select Subcategory</option>';

      if (subcategories[selectedCategory]) {
        subcategories[selectedCategory].forEach(sub => {
          const opt = document.createElement('option');
          opt.value = sub.id;
          opt.textContent = sub.name;
          subcatSelect.appendChild(opt);
        });
      }
    }
  </script>
</head>
<body>
<div id="main-wrapper">
  <?php include('header.php'); ?>

  <div class="page-wrapper">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <h2 class="card-title">Add Product</h2>

          <form method="POST" enctype="multipart/form-data">
            
            <div class="form-group">
              <label>Product Name</label>
              <input type="text" name="pro-name" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Description</label>
              <textarea name="pro-desc" class="form-control" rows="4" required></textarea>
            </div>

            <div class="form-group">
              <label>Stock</label>
              <input type="number" name="stock" class="form-control" required>
            </div>

            <div class="form-group">
              <label>MRP</label>
              <input type="number" step="0.01" name="mrp" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Selling Price</label>
              <input type="number" step="0.01" name="selling_price" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Discount (%)</label>
              <input type="number" name="discount" class="form-control" min="0" max="100">
            </div>

            <div class="form-group">
              <label>Brand</label>
              <input type="text" name="brand" class="form-control" >
            </div>

            
            <div class="form-group">
              <label>Bottle Size</label>
              <input type="text" name="bottle_size" class="form-control" placeholder="e.g. 500 ml or 1 litre" required>
            </div>

            <div class="form-group">
              <label>Expiry Date</label>
              <input type="date" name="expiryDate" class="form-control" required>
            </div>

            <!-- 🟢 Category -->
            <div class="form-group">
              <label>Category</label>
              <select name="category" id="category" class="form-control" onchange="updateSubcategories()" required>
                <option value="">Select Category</option>
                <?php 
                if (mysqli_num_rows($category_result) > 0) {
                    while ($cat = mysqli_fetch_assoc($category_result)) { ?>
                      <option value="<?php echo htmlspecialchars($cat['cate_id']); ?>">
                        <?php echo htmlspecialchars($cat['cate_name']); ?>
                      </option>
                <?php } } else { ?>
                    <option value="">No categories found</option>
                <?php } ?>
              </select>
            </div>

            <!-- 🟢 Subcategory -->
            <div class="form-group">
              <label>Subcategory</label>
              <select name="subcategory" id="subcategory" class="form-control" required>
                <option value="">Select Subcategory</option>
              </select>
            </div>

            <div class="form-group">
              <label>Product Image</label>
              <input type="file" name="pro-image" class="form-control" accept="image/*" required>
            </div>

            <div class="form-group">
              <label>Status</label>
              <select name="status" class="form-control" required>
                <option value="">Select Status</option>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>

            <button type="submit" name="add-product" class="btn btn-primary">Add Product</button>
          </form>

        </div>
      </div>
    </div>
  </div>

  <?php include('footer.php'); ?>
</div>
</body>
</html>
