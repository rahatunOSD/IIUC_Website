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
<title>Class Routine</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f4f6f9; font-family: "Poppins", sans-serif; }
    h2 { margin-top: 20px; }
    table th, table td { text-align: center; vertical-align: middle; }
</style>
</head>
<body>
<div class="container mt-5">
    <h2>Welcome, <?php echo $name; ?> 🎓</h2>
    <h4 class="mt-3">Class Routine (Saturday to Wednesday)</h4>
    <hr>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>Day</th>
                <th>8:20 - 9:10</th>
                <th>9:10 - 10:00</th>
                <th>10:00 - 10:50</th>
                <th>10:50 - 12:30</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Saturday</td>
                <td>AI (605)</td>
                <td>OS Lab (303)</td>
                <td>SE (604)</td>
                <td>URED (604)</td>
            </tr>
            <tr>
                <td>Sunday</td>
                <td>SD Lab (305)</td>
                <td>Economics (102)</td>
                <td>GEHE (201)</td>
                <td>OS (603)</td>
            </tr>
            <tr>
                <td>Monday</td>
                <td>SE (604)</td>
                <td>AI (605)</td>
                <td>OS Lab (303)</td>
                <td>URED (604)</td>
            </tr>
            <tr>
                <td>Tuesday</td>
                <td>Economics (102)</td>
                <td>SD Lab (305)</td>
                <td>GEHE (201)</td>
                <td>OS (603)</td>
            </tr>
            <tr>
                <td>Wednesday</td>
                <td>AI (605)</td>
                <td>SE (604)</td>
                <td>OS Lab (303)</td>
                <td>URED (604)</td>
            </tr>
        </tbody>
    </table>

    <a href="dashboard.php" class="btn btn-primary mt-3">Back to Dashboard</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
