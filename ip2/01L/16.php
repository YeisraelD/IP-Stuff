<!-- 16. A login system collects user credentials.
Task: Create a POST form that collects a username and password and displays the submitted username.
Concepts to Apply: Forms, POST method, $_POST. -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
</head><body>
    <h1>Login</h1>
    <form method="POST" action="">
        <input type="text" name="username" placeholder="Enter username" required>
        <input type="password" name="password" placeholder="Enter password" required>
        <input type="submit" value="Login">
    </form>
    <?php
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = $_POST['username'];
        // in a real application, you should never display the password or handle it insecure
        $password = $_POST['password'];
        echo "<p>Username: $username</p>";
        echo "<p>Password: $password</p>";
    }
    ?>
</body>
</html>