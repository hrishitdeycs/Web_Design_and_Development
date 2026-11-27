<?php

// Function declaration
function multiplicationTable($num) {
    $i = 1;

    while ($i <= 10) {
        $result = $num * $i;

        echo $num . " x " . $i . " = " . $result . "<br>";

        $i++;
    }
}

// Main program
if (isset($_POST['num'])) {
    $num = (int)$_POST['num'];

    multiplicationTable($num);
}

// HTML form
echo <<<_END
<html>
<body>
    <form method="post">
        Enter a number:
        <input type="number" name="num" required>
        <input type="submit" value="Display Table">
    </form>
</body>
</html>
_END;

?>