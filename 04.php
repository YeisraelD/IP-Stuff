<!-- 4. A website checks if a user is eligible to vote.
Task: Write a PHP program that checks if the age is 18 or above and displays an appropriate message.
Concepts to Apply: Conditional statements$ (if). -->
<?php 
$age = 20;
if ($age >= 18) {
    echo "eligible to vote";
}else{
    echo "not eligible to vote";
}
?>