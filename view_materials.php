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

// Fetch all uploaded materials
$result = $conn->query("SELECT * FROM class_materials ORDER BY uploaded_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Class Materials</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    font-family: Arial, sans-serif;
    background:#f3f4f6;
    margin:0;
    padding:0;
}
.container{
    max-width:900px;
    margin:40px auto;
    background:#fff;
    padding:30px 40px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}
.header{
    text-align:center;
    margin-bottom:30px;
}
.header img{
    width:100px;
    height:auto;
}
.header h2{
    margin-top:10px;
    font-size:22px;
    color:#0c3d20;
}
.header p{
    margin:5px 0 0;
    font-size:16px;
    color:#0c3d20;
}
.table th, .table td{
    vertical-align: middle;
}
.download-btn{
    background:#28a745;
    color:white;
    padding:6px 12px;
    border-radius:5px;
    text-decoration:none;
    transition:0.3s;
}
.download-btn:hover{
    background:#218838;
}
</style>
</head>

<body>

<div class="container">
    <div class="header">
        <img src="logo.jpeg" alt="IIUC Logo">
        <h2>Class Materials</h2>
        <p>All materials uploaded by your teachers</p>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>File Name</th>
                    <th>Uploaded At</th>
                    <th>Download</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['filename']) ?></td>
                            <td><?= $row['uploaded_at'] ?></td>
                            <td>
                                <a href="uploads/<?= urlencode($row['filename']) ?>" class="download-btn" download>Download</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">No materials uploaded yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

<?php
$conn->close();
?>
