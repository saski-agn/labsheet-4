<?php
$num1 = 10;
$num2 = 5;

$operator = '+';
switch ($operator) {
    case '+':
        $result = $num1 + $num2;
        break;
    case '-':
        $result = $num1 - $num2;
        break;
    case '*':
        $result = $num1 * $num2;
        break;
    case '/':
        if ($num2 != 0) {
            $result = $num1 / $num2;
        } else {
            $result = "Error: Division by zero";
        }
        break;
    case '%':
        if ($num2 != 0) {
            $result = $num1 % $num2;
        } else {
            $result = "Error: Division by zero";
        }
        break;
    default:
        $result = "Invalid operator";
}

echo "Result: " . $result;
?>