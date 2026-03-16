<!-- 8. A system must display even numbers within a specific range.
Task: Write a PHP program using a while loop to display even numbers from 1 to 20.
Concepts to Apply: while loop, arithmetic operations. -->
<?php
$num = 0;
while($num <= 20 && $num >= 0) {
    if ($num %2== 0){
        echo $num . "<br>";
    }
    $num++;
}
?>