<?php
// start session 
session_start();

// connect to the database yet again
include '../helpers/database_login.php';

// check that the form was submitted using POST( the secure method)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // store form values in variables inside the SqL
    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $course = $_POST['course'];
    $text   = $_POST['text'];

    // prepare SQL statement to add a new enquiry for the user inputting the enquiry
    $stmt = $pdo->prepare("
        INSERT INTO enquiries (name, email, phone, course, text)
        VALUES (:name, :email, :phone, :course, :text)
    ");

    // use the data gathered to display it
    $stmt->execute([
        'name'   => $name,     //  name
        'email'  => $email,    //  email address
        'phone'  => $phone,    // contact phone number
        'course' => $course,   // course in interest
        'text'   => $text      // the message
    ]);

    // redirect back to the enquiry page with succes text
    header('Location: /enquiry.php?success=1');
    exit;
}
