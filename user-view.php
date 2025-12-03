<?php
session_start();
include "db-conn.php";

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $user_id = $_GET['id'];
    mysqli_query($conn, "delete from ec_register where id=$user_id");
    header("Location: user-view.php");
    exit;
}

$sql = "select * from ec_register";
$result = mysqli_query($conn, $sql);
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
        <?php include('header.php')?> 
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-3">View Datatable</h5>
                                <div class="table-responsive mt-5">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Full Name</th>
                                                <th>Email</th>
                                                <th>Password</th>
                                                <th>Mobile</th>
                                                <th>Address</th>
                                                <th>Gender</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                                            <tr>
                                                <td><?php echo $row['id']; ?></td>
                                                <td><?php echo $row['fullName']; ?></td>
                                                <td><?php echo $row['email']; ?></td>
                                                <td><?php echo $row['password']; ?></td>
                                                <td><?php echo $row['mobile']; ?></td>
                                                <td><?php echo $row['address']; ?></td>
                                                <td><?php echo $row['gender']; ?></td>
                                                <td>
                                                    <a href="?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger">
                                                        Delete
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php include('footer.php')?>
    </div>
</body>
</html>
