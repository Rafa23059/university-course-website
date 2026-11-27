<?php
// connect to the SQL
include '../helpers/database_login.php';

// check all required info exist
if (
    !isset($_POST['name'], $_POST['password'], $_POST['role'])
) {
    die('Invalid request');
}

// clean the username input
$name = trim($_POST['name']);

// hash the password before storing it ( also have used md5 for testing before applying assignment brief style hassing due to the default always being the most up to date)
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// get the inputted role
$role = $_POST['role'];

// prepare SQL statement to add a new user
$stmt = $pdo->prepare("
    INSERT INTO staff (name, password, role)
    VALUES (:name, :password, :role)
");

// run the login using the form data
$stmt->execute([
    'name' => $name,
    'password' => $password,
    'role' => $role
]);

// send user back to management page
header('Location: ../management.php');
exit;
