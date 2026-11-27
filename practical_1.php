<?php

// Function declaration
function evenSum($num) {
    $sum = 0;

    while ($num > 0) {
        $digit = $num % 10;

        if ($digit % 2 == 0) {
            $sum += $digit;
        }

        $num = (int)($num / 10);
    }

    return $sum;
}

// Main program
if (isset($_POST['num'])) {
    $num = (int)$_POST['num'];
    $result = evenSum($num);

    echo "Sum of even digits = " . $result;
}

// HTML form
echo <<<_END
<html>
<body>
    <form method="post">
        Enter a number:
        <input type="number" name="num" required>
        <input type="submit" value="Calculate">
    </form>
</body>
</html>
_END;

?>