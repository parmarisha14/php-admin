<?php
include "db-conn.php";

if (isset($_GET['order_id'])) {
    $order_id = (int)$_GET['order_id'];
    $update = "UPDATE orders SET status='Confirmed' WHERE order_id=$order_id";
    if (mysqli_query($conn, $update)) {
        echo "<script>alert('✅ Order #$order_id confirmed!'); window.location='view-orders.php';</script>";
    } else {
        die("Error updating order: " . mysqli_error($conn));
    }
} else {
    header("Location: view-orders.php");
    exit;
}
?>
