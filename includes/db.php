<?php
// Database configuration
$host     = 'localhost';
$dbname   = 'student_course_hub';
$username = 'root';
$password = ''; // XAMPP default is empty password

// Create connection
$conn = mysqli_connect($host, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}
?>