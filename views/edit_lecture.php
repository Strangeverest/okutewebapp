<?php
session_start();
require_once '../models/Lecture.php';

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$lecture = Lecture::findById($_GET['id']);

if (!$lecture) {
    echo "Lecture not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lecture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Edit Lecture</h3>
    <form action="../controllers/LectureController.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= $lecture['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Course</label>
            <input type="text" name="course" class="form-control" value="<?= htmlspecialchars($lecture['course']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Day</label>
            <input type="text" name="day" class="form-control" value="<?= htmlspecialchars($lecture['day']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($lecture['date']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Time</label>
            <input type="time" name="time" class="form-control" value="<?= htmlspecialchars($lecture['time']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Update Lecture</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
