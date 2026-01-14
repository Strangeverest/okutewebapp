<?php
session_start();
require '../config/db.php';

if (isset($_POST['register'])) {
    $name = $_POST['full_name'];
    $mat_no = $_POST['mat_no'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("INSERT INTO users (full_name, mat_no, email, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $mat_no, $email, $password]);

    header("Location: ../views/auth/login.php");
    exit;
}


if (isset($_POST['login'])) {
    // $mat_no = $_POST['mat_no'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header("Location: ../views/dashboard.php");
    } else {
        $_SESSION['error']= "Invalid Login Credentials";
        return header("location: ../views/auth/login.php");
    }
}


