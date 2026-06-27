<?php
session_start();
$role = $_SESSION['role'] ?? '';

if ($role != 'teacher') {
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

// Handle form submission
$message_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $message = trim($_POST['message']);

    if ($title != "" && $message != "") {
        $stmt = $conn->prepare("INSERT INTO class_notices (title, message) VALUES (?, ?)");
        $stmt->bind_param("ss", $title, $message);
        if ($stmt->execute()) {
            $message_sent = true;
        } else {
            $error = "Error posting notice: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Please fill in both fields.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post Class Notice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="text-center mb-4">
        <img src="logo.jpeg" alt="Logo" style="width:120px;">
        <h1 class="mt-3">Post Class Notice</h1>
        <p>Write and post a notice for your class.</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger text-center"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if ($message_sent): ?>
        <div class="alert alert-success text-center">Notice posted successfully!</div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <form method="post">
                <div class="mb-3">
                    <label for="title" class="form-label">Notice Title</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-danger w-100">Post Notice</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
