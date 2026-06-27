<?php
session_start();
require 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric_no = $_POST['matric_no'];
    $name = $_POST['name'];
    $department = $_POST['department'];
    $email = $_POST['email'];
    $semester = $_POST['semester'];

    // Check if matric_no or email already exists
    $check = $conn->prepare("SELECT * FROM students WHERE matric_no=? OR email=?");
    $check->bind_param("ss", $matric_no, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "Matric No or Email already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (matric_no, name, department, email, semester) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $matric_no, $name, $department, $email, $semester);
        if ($stmt->execute()) {
            $message = "Student added successfully!";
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
<title>Add Student | Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-4">
    <h3>Add New Student</h3>
    <?php if($message) echo "<div class='alert alert-info'>$message</div>"; ?>
    <form method="POST">
        <div class="mb-3">
            <label>Matric No</label>
            <input type="text" name="matric_no" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Department</label>
            <input type="text" name="department" class="form-control" value="CSE" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Semester</label>
            <input type="text" name="semester" class="form-control" value="Autumn 2025" required>
        </div>
        <button type="submit" class="btn btn-success">Add Student</button>
        <a href="manage_students.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
