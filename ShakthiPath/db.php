<?php
// Database credentials
$servername = "localhost";
$username = "root";      // your MySQL username
$password = "";          // your MySQL password (default for XAMPP is empty)
$dbname = "shakthipath"; // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset
$conn->set_charset("utf8");
?>
