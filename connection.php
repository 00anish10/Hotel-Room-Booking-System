<?php
$server = "localhost";
$user = "root";
$pass = "";
$database = "hotelSystem";

// Establishing connection
$conn = mysqli_connect($server, $user, $pass, $database);

// Check connection
// if (!$conn) {
//     die("Connection failed: " . mysqli_connect_error());
// } else {
//     echo "Connected successfully";
// }
// ?>