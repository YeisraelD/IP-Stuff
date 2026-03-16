<!-- 12. A developer wants reusable code to calculate totals.
Task: Write a function that takes two numbers as parameters and returns their sum.
Concepts to Apply: Functions, parameters, return values. -->
<?php
function calculateSum($num1, $num2) {
    return $num1 + $num2;
}

// Example usage:
$result = calculateSum(5, 10);
echo "The sum is: " . $result;
?>