<?php
   include "db-conn.php";
   
   
   if (isset($_POST['add-categories'])) {
       $cate_id   = mt_rand(11111, 99999);
       $cate_name = $_POST['cate_name'];
       
   
       $sql = "insert into ec_categories (cate_id, cate_name)
               values ('$cate_id', '$cate_name')";
   
       if (mysqli_query($conn, $sql)) {
           header("Location: view-categories.php?msg=inserted");
           exit;
       } else {
           die("Error inserting category: " . mysqli_error($conn));
       }
   }
   
   
   if (isset($_GET['delete'])) {
       $id = $_GET['delete'];
       $sql = "delete from ec_categories where cate_id='$id'";
       if (mysqli_query($conn, $sql)) {
           header("Location: view-categories.php?msg=deleted");
           exit;
       } else {
           echo "Error deleting: " . mysqli_error($conn);
       }
   }
   
   
   function get_categories() {
       include 'db-conn.php';
       $sql = "select * from ec_categories";
       $result = mysqli_query($conn, $sql);
       $sno = 1;
   
       while ($row = mysqli_fetch_assoc($result)) {
           echo "<tr>
                   <td>{$sno}</td>
                   <td>{$row['cate_id']}</td>
                   <td>{$row['cate_name']}</td>
                  
                   <td>
                       <a href='categories.php?delete={$row['cate_id']}' class='btn btn-sm btn-danger'>
                        Delete
                       </a>
                   </td>
                 </tr>";
           $sno++;
       }
   }
   ?>