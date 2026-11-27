
<?php
// 1. Connect to MySQL server
$conn = mysqli_connect("localhost", "root", "");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "Connected successfully!<br>";

// 2. Create Database
$sql = "CREATE DATABASE IF NOT EXISTS company";

if (mysqli_query($conn, $sql)) {
    echo "Database created successfully!<br>";
} else {
    die("Error creating database: " . mysqli_error($conn));
}

// 3. Select Database
mysqli_select_db($conn, "company");

// 4. Create First Table: Departments
$sql1 = "CREATE TABLE IF NOT EXISTS departments (
    dept_id INT PRIMARY KEY,
    dept_name VARCHAR(50)
)";

if (mysqli_query($conn, $sql1)) {
    echo "Departments table created!<br>";
} else {
    echo mysqli_error($conn);
}

// 5. Create Second Table: Employees
$sql2 = "CREATE TABLE IF NOT EXISTS employees (
    emp_id INT PRIMARY KEY,
    emp_name VARCHAR(50),
    salary INT,
    dept_id INT,
    FOREIGN KEY (dept_id) REFERENCES departments(dept_id)
)";

if (mysqli_query($conn, $sql2)) {
    echo "Employees table created!<br>";
} else {
    echo mysqli_error($conn);
}

// 6. Insert records into Departments
$sql3 = "INSERT IGNORE INTO departments VALUES
         (1, 'HR'),
         (2, 'IT'),
         (3, 'Sales')";

if (mysqli_query($conn, $sql3)) {
    echo "Department records inserted!<br>";
} else {
    echo mysqli_error($conn);
}

// 7. Insert records into Employees
$sql4 = "INSERT IGNORE INTO employees VALUES
         (101, 'Rahul', 30000, 1),
         (102, 'Priya', 40000, 2),
         (103, 'Amit', 35000, 3)";

if (mysqli_query($conn, $sql4)) {
    echo "Employee records inserted!<br>";
} else {
    echo mysqli_error($conn);
}

// 8. Access and Display Departments Table
echo "<h3>Departments Table</h3>";

$result1 = mysqli_query($conn, "SELECT * FROM departments");

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Department ID</th><th>Department Name</th></tr>";

while ($row = mysqli_fetch_assoc($result1)) {
    echo "<tr>";
    echo "<td>" . $row['dept_id'] . "</td>";
    echo "<td>" . $row['dept_name'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// 9. Access and Display Employees Table
echo "<h3>Employees Table</h3>";

$result2 = mysqli_query($conn, "SELECT * FROM employees");

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>Employee ID</th><th>Name</th>
      <th>Salary</th><th>Department ID</th></tr>";

while ($row = mysqli_fetch_assoc($result2)) {
    echo "<tr>";
    echo "<td>" . $row['emp_id'] . "</td>";
    echo "<td>" . $row['emp_name'] . "</td>";
    echo "<td>" . $row['salary'] . "</td>";
    echo "<td>" . $row['dept_id'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// 10. Close Connection
mysqli_close($conn);

echo "<br>Database connection closed!";
?>
