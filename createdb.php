<?php
// MySQL server details
$servername = "localhost";
$username = "root";
$password = "";
// Connect to MySQL server
$conn = mysqli_connect($servername, $username, $password);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// SQL command to create database
$sql = "CREATE DATABASE college_db5";
// Execute query
if (mysqli_query($conn, $sql)) {
    echo "Database created successfully";
} else {
    echo "Error creating database: " . mysqli_error($conn);
}
// Close connection
mysqli_close($conn);
?>