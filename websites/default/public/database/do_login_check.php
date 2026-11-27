<?php
session_start();
include '../helpers/database_login.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("
        SELECT id_staff, name, password, role
        FROM staff
        WHERE name = :username
    ");
    $stmt->execute([
        'username' => $username
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id_staff'];
        $_SESSION['username'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        header('Location: ../index.php');
        exit;
    } else {
        echo "Invalid username or password.";
    }
}
?>
