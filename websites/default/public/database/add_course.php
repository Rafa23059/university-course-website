<?php
//connecting to the mySQL WOrkbench
include '../helpers/database_login.php';

// check the form was submitted using POST the secure method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // prepare SQL statement to add a new course by the staff
    $stmt = $pdo->prepare("
        INSERT INTO courses (name, subject, lenght, type, description, part_time)
        VALUES (:name, :subject, :lenght, :type, :description, :part_time)
    ");
         // make a statement with values from SQL database
    $stmt->execute([
        'name' => $_POST['name'],            
        'subject' => $_POST['subject'],       
        'lenght' => $_POST['lenght'],         
        'type' => $_POST['type'],              
        'description' => $_POST['description'],
        'part_time' => $_POST['part_time']     
    ]);
}
// redirect back to management page after adding the course so the unexperienced user (case scenario) can manage it easily
header('Location: ../management.php');
exit;
