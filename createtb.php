<?php
// MySQL server connection
$servername = "localhost";
$username = "root";
$password = "";
// Connect to MySQL
$conn = mysqli_connect($servername, $username, $password);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected to MySQL successfully.<br>";
// 1. Create Database
$sql = "CREATE DATABASE IF NOT EXISTS college_db";
if (mysqli_query($conn, $sql)) {
    echo "Database created successfully.<br>";
} else {
    die("Error creating database: " . mysqli_error($conn));
}
// 2. Select Database
mysqli_select_db($conn, "college_db");
echo "Database selected successfully.<br>";
// 3. Create Students Table
$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL
)";
if (mysqli_query($conn, $sql)) {
    echo "Students table created successfully.";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}
// Close connection
mysqli_close($conn);
?>