<?php
session_start();
$role = $_SESSION['role'] ?? '';

if ($role != 'student') {
    header("Location: login.php");
    exit;
}

// Database connection
$host = "localhost";
$db   = "iiuc_db";
$user = "root";
$pass = "";
$port = 3307;

$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all assignments
$result = $conn->query("SELECT * FROM assignments ORDER BY due_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assignments</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f3f4f6; font-family: Arial,sans-serif;}
.container{max-width:900px; margin:40px auto; background:#fff; padding:30px 40px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);}
.header{text-align:center; margin-bottom:30px;}
.header img{width:100px; height:auto;}
.header h2{margin-top:10px; font-size:22px; color:#0c3d20;}
.header p{margin:5px 0 0; font-size:16px; color:#0c3d20;}
.table th, .table td{vertical-align: middle;}
</style>
</head>
<body>

<div class="container">
    <div class="header">
        <img src="logo.jpeg" alt="IIUC Logo">
        <h2>Assignments</h2>
        <p>All assignments assigned by your teachers</p>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Course ID</th>
                    <th>Teacher</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Due Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['course_id'] ?></td>
                            <td><?= htmlspecialchars($row['teacher_name']) ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td><?= $row['due_date'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No assignments available yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
