<!-- 18. A registration system must ensure required fields are filled.
Task: Validate that username and email are not empty before processing the form.
Concepts to Apply: Input validation, empty(), isset(). -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head><body>
    <h1>Registration Form</h1>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Enter username" required>
        <input type="email" name="email" placeholder="Enter email" required>
        <input type="submit" value="Register">
    </form>
    <?php
    if (isset($_POST['username']) && isset($_POST['email'])) {
        $username = $_POST['username'];
        $email = $_POST['email'];
        if (empty($username) || empty($email)) {
            echo "<p>Please fill in all required fields.</p>";
        } else {
            echo "<p>Registration successful for username: $username and email: $email</p>";
        }
    }
    ?>
</body></html>