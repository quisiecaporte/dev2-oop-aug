<?php
require_once "../classes/User.php"; // connect User class

# Create an object
$user = new User;

# Call the method
$user->update($_POST, $_FILES);
// print_r($_FILES);
?>