<!-- 17. A feedback system collects user messages.
Task: Create a form that accepts name and message, then display the submitted information.
Concepts to Apply: Form handling, POST method. -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Form</title>
</head><body>
    <h1>Feedback Form</h1>
    <form method="POST" action="">
        <input type="text" name="name" placeholder="Enter your name" required>
        <textarea name="message" placeholder="Enter your message" required></textarea>
        <input type="submit" value="Submit Feedback">
    </form>
    <?php
    if (isset($_POST['name']) && isset($_POST['message'])) {
        $name = $_POST['name'];
        $message = $_POST['message'];
        echo "<h2>Feedback Received</h2>";
        echo "<p>Name: $name</p>";
        echo "<p>Message: $message</p>";
    }
    ?>
</body></html>