<!-- 11. A system manages a list of multiple businesses.
Task: Create a multidimensional array to store information about three businesses and display their names.
Concepts to Apply: Multidimensional arrays, array iteration. -->
<?php 
$businesses = array(
    array(
        "name" => "Tech Solutions",
        "category" => "IT Services",
        "location" => "New York"
    ),
    array(
        "name" => "Design Studio",
        "category" => "Graphic Design",
        "location" => "Los Angeles"
    ),
    array(
        "name" => "Marketing Pro",
        "category" => "Digital Marketing",
        "location" => "Chicago"
    )
);

foreach ($businesses as $business) {
    echo $business["name"] . "<br>";
}
?>