<?php
include 'db-conn.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $imagequery = "select pro_image from product where pro_id='$id'";
    $imageresult = mysqli_query($conn, $imagequery);
    $image = mysqli_fetch_assoc($imageresult);

    $deletequery = "delete from product where pro_id='$id'";
    if (mysqli_query($conn, $deletequery)) {

        if (!empty($image['pro_image']) && file_exists("public/uploads/" . $image['pro_image'])) {
            unlink("public/uploads/" . $image['pro_image']);
        }

        echo "<script>alert('product deleted successfully'); window.location='view-products.php';</script>";
    } else {
        echo "<script>alert('failed to delete: " . mysqli_error($conn) . "');</script>";
    }
} else {
    echo "<script>window.location='view-products.php';</script>";
}
?>
