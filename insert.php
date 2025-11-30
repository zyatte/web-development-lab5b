<?php
include 'Database.php';
include 'User.php';

// 1. Check if the form was actually submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Create database connection
    $database = new Database();
    $db = $database->getConnection();

    // Create User instance
    $user = new User($db);

    // 2. Run the create function
    $result = $user->createUser($_POST['matric'], $_POST['name'], $_POST['password'], $_POST['role']);

    // 3. Close connection
    $db->close();

    // 4. Show success or error message
    if ($result === true) {
        echo "Registration Successful! <a href='login.php'>Login here</a>";
    } else {
        echo "Error: " . $result;
    }

} else {
    // If accessed directly without submitting the form:
    echo "Error: You cannot access this page directly. Please go to <a href='register_form.php'>register_form.php</a>.";
}
?>