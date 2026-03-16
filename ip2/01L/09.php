<!-- 9. A website stores a list of popular programming languages.
Task: Create an indexed array containing at least five programming languages and display them.
Concepts to Apply: Indexed arrays, loops. -->
<?php 
$languages = array("php", "c", "java", "js", "c++");
// foreach ($languages as $language){
//     echo $language . "<br>";
// }
for ($i = 0; $i < count($languages); $i++){
    echo $languages[$i] . "<br>";
}
?>