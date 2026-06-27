<?php
session_start();
if (!isset($_SESSION['name']) || $_SESSION['role'] != 'student') {
    header("Location: login.html");
    exit();
}

$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Welcome, <?php echo $name; ?> 🎓</h2>
    <h4 class="mt-3">My Courses</h4>
    <hr>

    <!-- Example Course List -->
    <ul class="list-group mt-3">
        <li class="list-group-item">CSE101 - Introduction to Computer Science</li>
        <li class="list-group-item">CSE102 - Programming Fundamentals</li>
        <li class="list-group-item">MATH101 - Calculus I</li>
    </ul>

    <a href="dashboard.php" class="btn btn-primary mt-3">Back to Dashboard</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
