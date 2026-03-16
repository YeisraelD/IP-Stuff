<!-- 5. A school system needs to assign grades based on student marks.
Task: Create a PHP script that assigns grades A, B, C, or F based on a given score.
Concepts to Apply: if–elseif–else statements, comparison operators. -->
<?php 
$score = 85;
if ($score >= 85){
    echo"Grade: A";
}else if ($score > 60){
    echo "Grade: B";
}else{
    echo "Grade: F";
}
?>