<!-- 15. A website allows users to search for products.
Task: Create an HTML form using GET that allows users to enter a search keyword and display the result using PHP.
Concepts to Apply: Forms, GET method, $_GET. -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Form</title>
</head>
<body>
    <h1>Product Search</h1>
    <form method="GET" action="">
        <input type="text" name="keyword" placeholder="Enter search keyword">
        <input type="submit" value="Search">
    </form>
    <?php
    if (isset($_GET['keyword'])) {
        $keyword = $_GET['keyword'];
        echo "<h2>Search Results for '$keyword'</h2>";
        // Here you would typically query your database for products matching the keyword
    }
    ?>
</body>
</html>