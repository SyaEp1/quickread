<?php
// Configuration for a typical XAMPP setup
$sname= "localhost";
$unmae= "root";     // Default XAMPP MySQL username
$password = "";     // Default XAMPP MySQL password is empty
$db_name = "login_system"; // CHANGE THIS to your actual database name!

// Connect to the database
$conn = mysqli_connect($sname, $unmae, $password, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>