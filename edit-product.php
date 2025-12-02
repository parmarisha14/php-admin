<?php
include 'db-conn.php';

// ✅ Fetch categories
$category_query = "SELECT * FROM ec_categories";
$category_result = mysqli_query($conn, $category_query);
if (!$category_result) {
    die("Error fetching categories: " . mysqli_error($conn));
}

// ✅ Fetch active subcategories and group by category
$subcat_query = "SELECT * FROM ec_subcategories WHERE status='Active'";
$subcat_result = mysqli_query($conn, $subcat_query);
$subcategories = [];
while ($row = mysqli_fetch_assoc($subcat_result)) {
    $subcategories[$row['cate_id']][] = [
        'id' => $row['subcate_id'],
        'name' => $row['subcategory_name']
    ];
}

// ✅ Get product data
$id = $_GET['id'] ?? 0;
$query = "SELECT * FROM product WHERE pro_id = '$id'";
$result = mysqli_query($conn, $query);
if (!$result || mysqli_num_rows($result) === 0) {
    die("Product not found.");
}
$product = mysqli_fetch_assoc($result);

// ✅ Update product when form is submitted
if (isset($_POST['update-product'])) {
    $pro_name       = mysqli_real_escape_string($conn, $_POST['pro-name']);
    $pro_desc       = mysqli_real_escape_string($conn, $_POST['pro-desc']);
    $cate_id        = mysqli_real_escape_string($conn, $_POST['category']);
    $subcate_id     = mysqli_real_escape_string($conn, $_POST['subcategory']);
    $stock          = mysqli_real_escape_string($conn, $_POST['stock']);
    $mrp            = mysqli_real_escape_string($conn, $_POST['mrp']);
    $selling_price  = mysqli_real_escape_string($conn, $_POST['selling_price']);
    $discount       = mysqli_real_escape_string($conn, $_POST['discount']);
    $brand          = mysqli_real_escape_string($conn, $_POST['brand']);
    $expiryDate     = mysqli_real_escape_string($conn, $_POST['expiryDate']);
    $status         = mysqli_real_escape_string($conn, $_POST['status']);

    // ✅ Handle image upload
    $image_name = $product['pro_image']; // keep old image by default

    if (!empty($_FILES['pro-image']['name'])) {
        $target_dir = "public/uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $new_image_name = time() . "_" . basename($_FILES['pro-image']['name']);
        $target_file = $target_dir . $new_image_name;

        if (move_uploaded_file($_FILES['pro-image']['tmp_name'], $target_file)) {
            $image_name = $new_image_name;

            // delete old image if exists
            if (!empty($product['pro_image']) && file_exists($target_dir . $product['pro_image'])) {
                unlink($target_dir . $product['pro_image']);
            }
        }
    }

    // ✅ Update query
    $update_query = "
        UPDATE product SET 
            pro_name = '$pro_name',
            pro_desc = '$pro_desc',
            cate_id = '$cate_id',
            subcate_id = '$subcate_id',
            stock = '$stock',
            mrp = '$mrp',
            selling_price = '$selling_price',
            discount = '$discount',
            brand = '$brand',
            expiryDate = '$expiryDate',
            pro_image = '$image_name',
            status = '$status'
        WHERE pro_id = '$id'
    ";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('✅ Product updated successfully!'); window.location='view-products.php';</script>";
        exit;
    } else {
        echo "<script>alert('❌ Error updating product: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product</title>
  <link href="public/dist/css/style.min.css" rel="stylesheet">

  <script>
    // ✅ Subcategory JS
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

    // ✅ Automatically preselect subcategory when page loads
    window.onload = function() {
      updateSubcategories();
      const currentSubcat = "<?= $product['subcate_id'] ?>";
      if (currentSubcat) {
        document.getElementById('subcategory').value = currentSubcat;
      }
    }
  </script>
</head>
<body>
<div id="main-wrapper">
  <?php include('header.php'); ?>
  <div class="page-wrapper">
    <div class="container-fluid">
      <div class="card mt-4">
        <div class="card-body">
          <h2 class="card-title mb-4">Edit Product</h2>
          <form method="POST" enctype="multipart/form-data">

            <!-- 🟢 Product Name -->
            <div class="form-group mb-3">
              <label>Product Name</label>
              <input type="text" name="pro-name" value="<?= htmlspecialchars($product['pro_name']); ?>" class="form-control" required>
            </div>

            <!-- 🟢 Description -->
            <div class="form-group mb-3">
              <label>Description</label>
              <textarea name="pro-desc" class="form-control" rows="3" required><?= htmlspecialchars($product['pro_desc']); ?></textarea>
            </div>

            <!-- 🟢 Category -->
            <div class="form-group mb-3">
              <label>Category</label>
              <select name="category" id="category" class="form-control" onchange="updateSubcategories()" required>
                <option value="">Select Category</option>
                <?php 
                mysqli_data_seek($category_result, 0);
                while ($cat = mysqli_fetch_assoc($category_result)) { ?>
                  <option value="<?= $cat['cate_id']; ?>" <?= $cat['cate_id'] == $product['cate_id'] ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($cat['cate_name']); ?>
                  </option>
                <?php } ?>
              </select>
            </div>

            <!-- 🟢 Subcategory -->
            <div class="form-group mb-3">
              <label>Subcategory</label>
              <select name="subcategory" id="subcategory" class="form-control" required>
                <option value="">Select Subcategory</option>
              </select>
            </div>

            <!-- 🟢 Other Fields -->
            <div class="row">
              <div class="col-md-4 mb-3">
                <label>Stock</label>
                <input type="number" name="stock" value="<?= $product['stock']; ?>" class="form-control" required>
              </div>
              <div class="col-md-4 mb-3">
                <label>MRP</label>
                <input type="number" step="0.01" name="mrp" value="<?= $product['mrp']; ?>" class="form-control" required>
              </div>
              <div class="col-md-4 mb-3">
                <label>Selling Price</label>
                <input type="number" step="0.01" name="selling_price" value="<?= $product['selling_price']; ?>" class="form-control" required>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4 mb-3">
                <label>Discount (%)</label>
                <input type="number" name="discount" value="<?= $product['discount']; ?>" class="form-control">
              </div>
              <div class="col-md-4 mb-3">
                <label>Brand</label>
                <input type="text" name="brand" value="<?= htmlspecialchars($product['brand']); ?>" class="form-control" required>
              </div>
              <div class="col-md-4 mb-3">
                <label>Expiry Date</label>
                <input type="date" name="expiryDate" value="<?= $product['expiryDate']; ?>" class="form-control" required>
              </div>
            </div>

            <!-- 🟢 Product Image -->
            <div class="form-group mb-3">
              <label>Product Image</label><br>
              <?php if (!empty($product['pro_image'])) { ?>
                <img src="public/uploads/<?= htmlspecialchars($product['pro_image']); ?>" width="100" height="100"><br><br>
              <?php } ?>
              <input type="file" name="pro-image" class="form-control" accept="image/*">
            </div>

            <!-- 🟢 Status -->
            <div class="form-group mb-4">
              <label>Status</label>
              <select name="status" class="form-control">
                <option value="1" <?= $product['status'] == 1 ? 'selected' : ''; ?>>Active</option>
                <option value="0" <?= $product['status'] == 0 ? 'selected' : ''; ?>>Inactive</option>
              </select>
            </div>

            <button type="submit" name="update-product" class="btn btn-success">Update Product</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <?php include('footer.php'); ?>
</div>
</body>
</html>
