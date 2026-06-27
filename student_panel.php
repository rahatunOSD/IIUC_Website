<?php
session_start();
include('db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['id'];
$name = $_SESSION['name'];

// Fetch results
$result = $conn->query("SELECT * FROM results WHERE student_id=$id");

// Fetch schedule
$schedule = $conn->query("SELECT * FROM schedules WHERE role='student' AND student_id=$id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 70px; }
        .card { margin-bottom: 20px; }
        .table th, .table td { vertical-align: middle; }
        .navbar-brand { font-weight: bold; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#">Student Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="#">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="#grades">Courses & Grades</a></li>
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
            <h2 class="card-title">Welcome, <?php echo $name; ?> (Student)</h2>
            <p class="card-text">Check your grades, schedule, and profile here.</p>
        </div>
    </div>

    <!-- Courses & Grades -->
    <div id="grades" class="card">
        <div class="card-header bg-success text-white">
            <h4>Your Courses & Grades</h4>
        </div>
        <div class="card-body">
            <?php if($result->num_rows > 0): ?>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Course Code</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($r = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $r['course_code'] ?></td>
                            <td><?= $r['grade'] ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted">No grades available yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Schedule -->
    <div id="schedule" class="card">
        <div class="card-header bg-success text-white">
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

    <!-- Profile -->
    <div id="profile" class="card">
        <div class="card-header bg-success text-white">
            <h4>Your Profile</h4>
        </div>
        <div class="card-body">
            <p><strong>Name:</strong> <?= $name ?></p>
            <p><strong>Role:</strong> Student</p>
            <p><strong>ID:</strong> <?= $id ?></p>
            <!-- Add email, phone, or other details here -->
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
