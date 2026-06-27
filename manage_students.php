<?php
session_start();
require 'db.php'; // DB connection

// Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch students from DB
$sql = "SELECT * FROM students ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Students | Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background: #f4f6f9; font-family: "Poppins", sans-serif; }
.header { background: #026333; color: #fff; padding: 15px; text-align: center; font-weight: 600; }
.table th, .table td { vertical-align: middle; }
.header img{
    height:50px;
}
.action-btn { margin-right: 5px; }
</style>
</head>
<body>

<div class="container my-4">
 <!-- Header with Logo -->
    <div class="header">
        <img src="logo.jpeg" alt="IIUC Logo">
        <span>Manage Teachers - Admin Panel</span>
    </div>

    <div class="mb-3 text-end">
        <a href="add_student.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Add New Student</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Matric No</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Email</th>
                    <th>Semester</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result->num_rows > 0): ?>
                    <?php $i=1; while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($row['matric_no']); ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['department']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['semester']); ?></td>
                            <td>
                                <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary action-btn"><i class="bi bi-pencil-square"></i> Edit</a>
                                <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger action-btn" onclick="return confirm('Are you sure to delete this student?')"><i class="bi bi-trash"></i> Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center">No students found!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<div class="text-end mt-3 mb-5">
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
