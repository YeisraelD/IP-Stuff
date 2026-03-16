<!-- 6. A scheduling system displays messages based on the day of the week.
Task: Write a PHP script using switch to display a message for different days.
Concepts to Apply: switch statement. -->
<?php 
// $day = "Monday";
$day = date("l"); // Get the current day of the week
switch($day) {
    case "Monday":
        echo "today is monday, get up yo";
        break;
    case "Tuesday":
        echo "today is tuesday, keep going";
        break;
    case "Wednesday": 
        echo "today is wednesday, nothing to day about that";
        break;
    case "Thursday":
        echo "today is thursday, o god about to end";
        break;
    case "Friday":
        echo "today is friday, u know what that means....";
        break;
    case "Saturday":
        echo "today is saturday, time to relax";
        break;
    case "Sunday":
        echo "today is sunday, time to prepare for the week";
         break;
    default:
        echo "invalid day name...";
    }
?>