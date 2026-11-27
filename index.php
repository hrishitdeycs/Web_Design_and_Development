<?php
include "db.php";

// CREATE
if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "INSERT INTO students (name, email, course)
            VALUES ('$name', '$email', '$course')";

    if (mysqli_query($conn, $sql)) {
        echo "The record is added in the database!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($message)) {
    echo "<p style='color: green;'>$message</p>";
}


// DELETE
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM students WHERE id=$id");

    header("Location: index.php");
    exit();
}

// READ
$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>

    <style>
        body {
            font-family: Arial;
            margin: 40px;
        }

        input {
            padding: 10px;
            margin: 5px;
        }

        button {
            padding: 10px 20px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        a {
            text-decoration: none;
            margin-right: 10px;
        }
    </style>
</head>

<body>

<h2>Student Management System</h2>

<!-- CREATE FORM -->

<form method="POST">

    <input type="text"
           name="name"
           placeholder="Student Name"
           required>

    <input type="email"
           name="email"
           placeholder="Email"
           required>

    <input type="text"
           name="course"
           placeholder="Course"
           required>

    <button type="submit" name="add">
        Add Student
    </button>

</form>


<!-- READ DATA -->

<table>

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Action</th>
    </tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

    <tr>

        <td><?php echo $row['id']; ?></td>

        <td><?php echo $row['name']; ?></td>

        <td><?php echo $row['email']; ?></td>

        <td><?php echo $row['course']; ?></td>

        <td>

            <a href="edit.php?id=<?php echo $row['id']; ?>">
                Edit
            </a>

            <a href="index.php?delete=<?php echo $row['id']; ?>"
               onclick="return confirm('Are you sure?')">
                Delete
            </a>

        </td>

    </tr>

<?php } ?>

</table>

</body>
</html>