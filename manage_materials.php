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

// Handle file upload
$upload_success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['material'])) {
    $file = $_FILES['material'];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($file["name"]);
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Allowed file types
    $allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx'];

    if (in_array($file_type, $allowed)) {
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO class_materials (filename) VALUES (?)");
            $stmt->bind_param("s", $file["name"]);
            $stmt->execute();
            $stmt->close();
            $upload_success = true;
        } else {
            $error = "Failed to upload file.";
        }
    } else {
        $error = "Invalid file type. Only PDF, DOC, DOCX, PPT, PPTX allowed.";
    }
}

// Fetch all uploaded materials
$result = $conn->query("SELECT * FROM class_materials ORDER BY uploaded_at DESC");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Materials</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="text-center mb-4">
        <img src="logo.jpeg" alt="Logo" style="width:120px;">
        <h1 class="mt-3">Manage Materials</h1>
        <p>Upload and view class materials.</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger text-center"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($upload_success): ?>
        <div class="alert alert-success text-center">File uploaded successfully!</div>
    <?php endif; ?>

    <!-- Upload Form -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-6">
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="material" class="form-label">Upload Material</label>
                    <input type="file" class="form-control" id="material" name="material" required>
                </div>
                <button type="submit" class="btn btn-info w-100">Upload</button>
            </form>
        </div>
    </div>

    <!-- List of uploaded materials -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h4>Uploaded Materials</h4>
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
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['filename']); ?></td>
                                <td><?php echo $row['uploaded_at']; ?></td>
                                <td><a href="uploads/<?php echo urlencode($row['filename']); ?>" class="btn btn-success btn-sm" download>Download</a></td>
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
</div>
</body>
</html>
