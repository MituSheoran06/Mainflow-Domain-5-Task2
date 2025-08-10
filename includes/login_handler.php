<?php
session_start();
require_once '../db.php';

if (isset($_POST['login'])) {
    $input = trim($_POST['username_or_email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: ../dashboard.php");
            exit();
        } else {
            die("Incorrect password.");
        }
    } else {
        die("User does not exist.");
    }
}
?>