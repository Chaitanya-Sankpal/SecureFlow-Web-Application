<?php
// config.php
$host = "localhost"; 
$user = "root"; // change if you set another username
$password = ""; // set your MySQL password here
$database = "secure_flow"; // database name

$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
