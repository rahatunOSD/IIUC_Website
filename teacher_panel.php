<?php
session_start();
include('db.php');

// Restrict access to teachers only
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['name'];

// Fetch Teacher Courses
$courses = $conn->query("SELECT * FROM courses WHERE teacher_name='$name'");

// Fetch Teacher Schedule
$schedule = $conn->query("SELECT * FROM schedules WHERE role='teacher' AND teacher_name='$name'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 70px; }
        .card { margin-bottom: 20px; }
        .table th, .table td { vertical-align: middle; }
        .navbar-brand { font-weight: bold; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#">Teacher Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="#">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="#courses">Courses</a></li>
        <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
        <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">

    <!-- Welcome Message -->
    <div class="card text-center">
        <div class="card-body">
            <h2 class="card-title">Welcome, <?php echo $name; ?> (Teacher)</h2>
            <p class="card-text">Manage your courses, schedules, and profile here.</p>
        </div>
    </div>

    <!-- Courses Section -->
    <div id="courses" class="card">
        <div class="card-header bg-secondary text-white">
            <h4>Your Courses</h4>
        </div>
        <div class="card-body">
            <?php if($courses->num_rows > 0): ?>
                <ul class="list-group">
                    <?php while($c = $courses->fetch_assoc()): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= $c['course_code'] ?> - <?= $c['course_name'] ?>
                            <a href="students.php?course=<?= $c['course_code'] ?>" class="btn btn-sm btn-primary">View Students</a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">You have not been assigned any courses yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Schedule Section -->
    <div id="schedule" class="card">
        <div class="card-header bg-secondary text-white">
            <h4>Your Schedule</h4>
        </div>
        <div class="card-body">
            <?php if($schedule->num_rows > 0): ?>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Day</th>
                            <th>Time</th>
                            <th>Subject</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($s = $schedule->fetch_assoc()): ?>
                            <tr>
                                <td><?= $s['day'] ?></td>
                                <td><?= $s['time'] ?></td>
                                <td><?= $s['subject'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted">No schedule available.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Profile Section -->
    <div id="profile" class="card">
        <div class="card-header bg-secondary text-white">
            <h4>Your Profile</h4>
        </div>
        <div class="card-body">
            <p><strong>Name:</strong> <?= $name ?></p>
            <p><strong>Role:</strong> Teacher</p>
            <!-- You can add email, phone, or other info here -->
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>