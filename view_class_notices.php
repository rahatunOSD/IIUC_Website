<?php
session_start();

// Only student can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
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

// Fetch all notices
$result = $conn->query("SELECT * FROM class_notices ORDER BY created_at DESC");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Class Notices</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; font-family: Poppins, sans-serif; }
        .notice-card { transition: transform 0.2s, box-shadow 0.2s; }
        .notice-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.2); }
        .created_at { font-size: 0.85rem; color: #666; }
    </style>
</head>
<body>
<div class="container mt-5">

    <div class="text-center mb-4">
        <h2>Class Notices</h2>
        <p>See the latest notices posted by your teachers</p>
    </div>

    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-6 mb-3">
                    <div class="card notice-card shadow-sm p-3">
                        <h5 class="mb-2"><?= htmlspecialchars($row['title']) ?></h5>
                        <p><?= nl2br(htmlspecialchars($row['message'])) ?></p>
                        <div class="created_at text-end"><?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info text-center">No notices found.</div>
            </div>
        <?php endif; ?>
    </div>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

</div>
</body>
</html>
