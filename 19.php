<!-- 19. A website needs to ensure users provide valid email addresses.
Task: Write a PHP script that validates an email address entered from a form.
Concepts to Apply: filter_var(), email validation. -->
<?php
$email = $_POST['email'];
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<p>Valid email address.</p>";
} else {
    echo "<p>Invalid email address.</p>";
}
?>