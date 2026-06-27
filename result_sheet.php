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

// Fetch all results
$results = $conn->query("
    SELECT r.id, s.name AS student_name, s.matric_no, c.title AS course_title, r.grade, r.semester
    FROM results r
    JOIN students s ON r.student_id = s.id
    JOIN courses c ON r.course_id = c.id
    ORDER BY c.title ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Results</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f3f4f6; font-family:Arial,sans-serif;}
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
        <h2>My Results</h2>
        <p>Check your grades for all courses</p>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>Course</th>
                    <th>Grade</th>
                    <th>Semester</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $found = false;
                while($row = $results->fetch_assoc()):
                    if($row['student_name'] == $_SESSION['name']): // only show current student
                        $found = true;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($row['course_title']) ?></td>
                        <td><?= htmlspecialchars($row['grade']) ?></td>
                        <td><?= htmlspecialchars($row['semester']) ?></td>
                    </tr>
                <?php
                    endif;
                endwhile;
                if(!$found):
                ?>
                    <tr>
                        <td colspan="3">No results available yet.</td>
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
