<?php
session_start();


if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/db.php';
require_once '../models/Lecture.php';
require '../config/mailer.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload'])) {
    $user_id = $_POST['user_id'] ?? null;
    $course = trim($_POST['course'] ?? '');
    $day = trim($_POST['day'] ?? '');
    $date = $_POST['date'] ??  '';
    $time = $_POST['time'] ?? '';

    // Basic validation
    if (empty($user_id) || empty($course) || empty($day) || empty($date) || empty($time)) {
        $_SESSION['error'] = 'All fields are required.';
        header("Location: ../views/dashboard.php");
        exit;
    }

    // Save lecture using model
    $saved = Lecture::save($user_id, $course, $day, $date, $time);


    if ($saved) {
        $_SESSION['success'] = 'Lecture uploaded successfully.';
         $mailer = new Mailer();
                if (!$mailer->sendConfirmationEmail($email,$user_id, $course, $day , $date, $time, $full_name, $mat_no)) {
                    echo "Failed to send mail<br>";
                }
        // $reminder = new LectureReminder($conn, $user_id);
        // $reminder->run();
    } else {
        $_SESSION['error'] = 'Failed to upload lecture. Please try again.';
    }

    header("Location: ../views/dashboard.php");
    exit;
}

header("Location: ../views/dashboard.php");
exit;
if ($_GET['action'] === 'delete' && isset($_GET['id'])) {
    Lecture::delete($_GET['id']);
    $_SESSION['success'] = "Lecture deleted successfully.";
    header("Location: ../views/dashboard.php");
    exit;
}
