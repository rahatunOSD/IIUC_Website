<?php
session_start();
require 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_students.php");
    exit();
}

$id = $_GET['id'];
$message = "";

// Fetch student info
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows == 0) {
    header("Location: manage_students.php");
    exit();
}
$student = $result->fetch_assoc();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric_no = $_POST['matric_no'];
    $name = $_POST['name'];
    $department = $_POST['department'];
    $email = $_POST['email'];
    $semester = $_POST['semester'];

    // Check if matric_no or email exists for other students
    $check = $conn->prepare("SELECT * FROM students WHERE (matric_no=? OR email=?) AND id<>?");
    $check->bind_param("ssi", $matric_no, $email, $id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $message = "Matric No or Email already used by another student!";
    } else {
        $stmt = $conn->prepare("UPDATE students SET matric_no=?, name=?, department=?, email=?, semester=? WHERE id=?");
        $stmt->bind_param("sssssi", $matric_no, $name, $department, $email, $semester, $id);
        if ($stmt->execute()) {
            $message = "Student updated successfully!";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student | Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">
    <h3>Edit Student</h3>
    <?php if($message) echo "<div class='alert alert-info'>$message</div>"; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Matric No</label>
            <input type="text" name="matric_no" class="form-control" value="<?php echo htmlspecialchars($student['matric_no']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($student['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Department</label>
            <input type="text" name="department" class="form-control" value="<?php echo htmlspecialchars($student['department']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($student['email']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Semester</label>
            <input type="text" name="semester" class="form-control" value="<?php echo htmlspecialchars($student['semester']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Student</button>
        <a href="manage_students.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
