<?php
include 'db-conn.php';

// ✅ Fetch all products with category & subcategory names
$sql = "
    SELECT p.*, 
           c.cate_name AS category_name, 
           s.subcategory_name AS subcategory_name
    FROM product p
    LEFT JOIN ec_categories c ON p.cate_id = c.cate_id
    LEFT JOIN ec_subcategories s ON p.subcate_id = s.subcate_id
";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Products</title>
<link rel="stylesheet" href="public/dist/css/style.min.css">
</head>
<body>
<div id="main-wrapper">
    <?php include('header.php'); ?>

    <div class="page-wrapper">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">View Products</h4>
                    <a href="add-product.php" class="btn btn-primary mb-3">+ Add Product</a>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Product Name</th>
                                    <th>Description</th>
                                    <th>Stock</th>
                                    <th>MRP (₹)</th>
                                    <th>Selling Price (₹)</th>
                                    <th>Discount (%)</th>
                                    <th>Category</th>
                                    <th>Subcategory</th>
                                    <th>Brand</th>
                                    <th>Bottle Size (ml)</th>
                                    <th>Status</th>
                                    <th>Image</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                            <?php
                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                <tr>
                                    <td><?= $row['pro_id']; ?></td>
                                    <td><?= htmlspecialchars($row['pro_name']); ?></td>
                                    <td><?= htmlspecialchars($row['pro_desc']); ?></td>
                                    <td><?= $row['stock']; ?></td>
                                    <td><?= number_format($row['mrp'], 2); ?></td>
                                    <td><?= number_format($row['selling_price'], 2); ?></td>
                                    <td><?= $row['discount']; ?>%</td>
                                    <td><?= htmlspecialchars($row['category_name']); ?></td>
                                    <td><?= htmlspecialchars($row['subcategory_name']); ?></td>
                                    <td><?= htmlspecialchars($row['brand']); ?></td>
                                    <td><?= htmlspecialchars($row['bottle_size']); ?> ml</td>
                                    <td>
                                        <?php if ($row['status']) { ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php } else { ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php } ?>
                                    </td>
                                    <td>
                                        <?php 
                                        if (!empty($row['pro_image']) && file_exists("public/uploads/" . $row['pro_image'])) { ?>
                                            <img src="public/uploads/<?= $row['pro_image']; ?>" width="70" height="70" style="object-fit:cover;" alt="Product Image">
                                        <?php } else { 
                                            echo "No Image"; 
                                        } ?>
                                    </td>
                                    <td>
                                        <a href="edit-product.php?id=<?= $row['pro_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="delete-product.php?id=<?= $row['pro_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                                    </td>
                                </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='14' class='text-center text-muted'>No products found</td></tr>";
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <?php include('footer.php'); ?>
</div>
</body>
</html>
