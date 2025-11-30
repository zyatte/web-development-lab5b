<?php
include 'Database.php';
include 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the data from the POST request
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    // Create database connection
    $database = new Database();
    $db = $database->getConnection();

    // Create User instance
    $user = new User($db);
    
    // Call the function in User.php
    $user->updateUser($matric, $name, $role);

    // Close the connection
    $db->close();
    
    // ADDED: Redirect back to the list page so you can see the change
    header("Location: read.php");
    exit();
}
?>