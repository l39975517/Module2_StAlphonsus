<?php
// Database connection
$host = 'localhost'; //CHANGE IF NOT USING LOCALHOST
$user = 'root'; //DEFAULT XAMPP USER
$password = ''; //DEFAULT XAMPP PASSWORD
$database = 'schooldb'; //DATABASE NAME
 
$conn = new mysqli($host, $user, $password, $database); //CREATES CONNECTION
 
if ($conn->connect_error) { //CHECKS CONNECTION
    die("Connection failed: " . $conn->connect_error);
}
?>