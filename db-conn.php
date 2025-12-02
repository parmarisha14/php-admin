<?php
$host = "localhost";
$user = "root";            
$pass = "";               
$db   = "water-supply";    
$port = 3306;              

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    echo("Database connection failed: " . mysqli_connect_error());
} else {
    
}
?>
