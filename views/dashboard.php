<?php
session_start();
require_once '../models/Lecture.php';
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Reminder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background-color: #f8f9fa;">
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['success'];
            unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error'];
            unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Student Reminder</a>
            <div class="ms-auto">
                <a href="../controllers/LogoutController.php" class="btn btn-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <h3 class="text-primary mb-4">Welcome, <?= htmlspecialchars($user['full_name']) ?> (<?= $user['mat_no'] ?>)</h3>

        <!-- Upload Lecture Form -->
        <!-- Upload Lecture Form -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Upload Lecture</h5>
                <form action="../controllers/LectureController.php" method="POST">
                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Course Title</label>
                        <input type="text" name="course" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Day of the Week</label>
                        <select name="day" class="form-select" required>
                            <option value="">-- Select Day --</option>
                            <option>Monday</option>
                            <option>Tuesday</option>
                            <option>Wednesday</option>
                            <option>Thursday</option>
                            <option>Friday</option>
                            <option>Saturday</option>
                            <option>Sunday</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Time</label>
                        <input type="time" name="time" class="form-control" required>
                    </div>

                    <button type="su<?php
                                    // Create a log file
                                    $logFile = 'logs/activity.log';

                                    // Function to write logs
                                    function writeLog($message)
                                    {
                                        global $logFile;
                                        $timestamp = date('Y-m-d H:i:s');
                                        $logMessage = "$timestamp - $message\n";
                                        file_put_contents($logFile, $logMessage, FILE_APPEND);
                                    }

                                    // Write logs for user activity
                                    writeLog("User " . $user['full_name'] . " (ID: " . $user['id'] . ") logged in.");

                                    // Add logs for lecture upload
                                    if (isset($_POST['upload'])) {
                                        writeLog("User " . $user['full_name'] . " (ID: " . $user['id'] . ") uploaded a lecture.");
                                    }

                                    // Add logs for user logout
                                    if (isset($_GET['logout'])) {
                                        writeLog("User " . $user['full_name'] . " (ID: " . $user['id'] . ") logged out.");
                                    }
                                    ?>bmit" name="upload" class="btn btn-primary">Save Lecture</button>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                        view lectures
                    </button>
                </form>
            </div>
        </div>
        <!-- modal -->
        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">your lectures</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="card shadow-sm">
                            <div class="card-body w-100 d-flex justify-content-center"
                                style="overflow-x: auto;">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Course</th>
                                                <th>Day</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            // $lectures = Lecture::findById($user['id']);
                                            $lectures = Lecture::findByUserId($user['id']);
                                            if (!$lectures) {
                                                echo "<tr><td colspan='5' class='text-center'>No lectures found.</td></tr>";
                                            }

                                            foreach ($lectures as $lecture): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($lecture['course']) ?></td>
                                                    <td><?= htmlspecialchars($lecture['day']) ?></td>
                                                    <td><?= htmlspecialchars($lecture['date']) ?></td>
                                                    <td><?= htmlspecialchars($lecture['time']) ?></td>
                                                    <td>
                                                        <a href="edit_lecture.php?id=<?= $lecture['id'] ?>" class="btn btn-sm btn-warning mb-1">Edit</a>
                                                        <a href="../controllers/LectureController.php?action=delete&id=<?= $lecture['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this lecture?');">Delete</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>

                                    </table>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Understood</button>
                    </div> -->
                    </div>
                </div>
            </div>

            <!-- Display Saved Lectures -->


        </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

</html>