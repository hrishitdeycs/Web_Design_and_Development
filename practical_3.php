<?php

// Main program
if (isset($_POST['roll'])) {

    $roll = $_POST['roll'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
    $department = $_POST['department'];
    $dob = $_POST['dob'];

    // Display form data
    echo "<h2>Student Registration Details</h2>";

    echo "Roll Number: " . $roll . "<br>";
    echo "First Name: " . $fname . "<br>";
    echo "Last Name: " . $lname . "<br>";
    echo "Gender: " . $gender . "<br>";
    echo "Department: " . $department . "<br>";
    echo "Date of Birth: " . $dob . "<br>";
}

// HTML form
echo <<<_END
<html>
<head>
    <title>Student Registration Form</title>
</head>
<body>

    <h2>Student Registration Form</h2>

    <form method="post">

        Roll Number:
        <input type="text" name="roll" required><br><br>

        First Name:
        <input type="text" name="fname" required><br><br>

        Last Name:
        <input type="text" name="lname" required><br><br>

        Gender:
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female"> Female
        <input type="radio" name="gender" value="Other"> Other
        <br><br>

        Department:
        <select name="department" required>
            <option value="">--Select--</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Electronics">Electronics</option>
            <option value="Mechanical">Mechanical</option>
            <option value="Civil">Civil</option>
        </select>
        <br><br>

        Date of Birth:
        <input type="date" name="dob" required><br><br>

        <input type="reset" value="Reset">
        <input type="submit" value="Submit">

    </form>

</body>
</html>
_END;

?>