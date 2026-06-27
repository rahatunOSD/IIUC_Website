<?php
session_start();
require 'db.php';

// Teacher access check (optional but recommended)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

// Fetch all feedbacks
$sql = "SELECT f.id, f.teacher_name, f.feedback, f.created_at, s.name AS student_name
        FROM feed f
        JOIN students s ON f.student_id = s.id
        ORDER BY f.created_at DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>View Feedback</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f4f6f9;
    font-family:Poppins, sans-serif;
}
.header{
    background:#026333;
    color:white;
    padding:15px;
    text-align:center;
    font-size:22px;
    font-weight:600;
}
.card{
    margin-top:30px;
}
.badge{
    font-size:14px;
}
</style>
</head>

<body>

<div class="header">Student Feedback Dashboard</div>

<div class="container">

    <div class="card p-3 shadow-sm">
        <h5 class="mb-3">All Feedback</h5>

        <table class="table table-bordered table-striped">
            <thead class="table-success">
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>Teacher</th>
                    <th>Feedback Details</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
            <?php if($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['student_name']) ?></td>
                        <td><?= htmlspecialchars($row['teacher_name']) ?></td>
                        <td>
                            <?php
                            $feedbacks = json_decode($row['feedback'], true);
                            if(is_array($feedbacks)){
                                foreach($feedbacks as $q => $ans){
                                    echo "<strong>$q:</strong> 
                                          <span class='badge bg-info'>$ans</span><br>";
                                }
                            }
                            ?>
                        </td>
                        <td><?= date("d M Y", strtotime($row['created_at'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-danger">
                        No feedback found
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="text-center mt-3">
        <a href="dashboard.php" class="btn btn-secondary">
            ⬅ Back to Dashboard
        </a>
    </div>

</div>

</body>
</html>
