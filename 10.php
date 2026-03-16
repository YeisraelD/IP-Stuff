<!-- 10. A business directory stores information about a business.
Task: Create an associative array storing business name, category, and location, then display the details.
Concepts to Apply: Associative arrays, array access. -->
<?php 
$business = array(
    "name"=> "Tech Solutions",
    "category"=> "IT Services",
    "location"=> "New York",
);
//display the details of the business
echo "business name: " . $business["name"] . "<br>";
echo "business category: " . $business["category"] . "<br>";
echo "business location: " . $business["location"] . "<br>";

?>