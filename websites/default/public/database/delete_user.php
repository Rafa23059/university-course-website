<?php
// start the session to access user role 
session_start();

// only allow SuperAdmin to delete users for safety
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'SuperAdmin') {
    die('Access denied');
}

// connect to the database
include '../helpers/database_login.php';

// check the form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // get the user id from the form submitted
    $id = $_POST['user_id'];

    // store the id in an array for the prepared statement
    $data = ['id_staff' => $id];

    // prepare SQl statement to delete the user if needed
    $stmt = $pdo->prepare("DELETE FROM staff WHERE id_staff = :id_staff");

    // execute the query
    $stmt->execute($data);

    // redirect back to the management page
    header("Location: ../management.php");
    exit;
}
?>
