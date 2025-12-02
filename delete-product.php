<?php
include 'db-conn.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $imageQuery = "select pro_image from product where id='$id'";
    $imageResult = mysqli_query($conn, $imageQuery);
    $image = mysqli_fetch_assoc($imageResult);

   
    $deleteQuery = "delete from product where id='$id'";
    if (mysqli_query($conn, $deleteQuery)) {
       
        if (!empty($image['pro_image']) && file_exists("public/uploads/" . $image['pro_image'])) {
            unlink("public/uploads/" . $image['pro_image']);
        }
        echo "<script>alert(' Product deleted successfully'); window.location='view-products.php';</script>";
    } else {
        echo "<script>alert('Failed to delete: " . mysqli_error($conn) . "');</script>";
    }
} else {
    echo "<script>window.location='view-products.php';</script>";
}
?>
