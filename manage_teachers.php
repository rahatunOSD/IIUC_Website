<?php
session_start();
require 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle Add Teacher
if(isset($_POST['add_teacher'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    $stmt = $conn->prepare("INSERT INTO teachers (name, email, department) VALUES (?, ?, ?)");
    if(!$stmt){
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("sss", $name, $email, $department);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_teachers.php");
    exit();
}

// Handle Update Teacher
if(isset($_POST['update_teacher'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    $stmt = $conn->prepare("UPDATE teachers SET name=?, email=?, department=? WHERE id=?");
    if(!$stmt){
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("sssi", $name, $email, $department, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_teachers.php");
    exit();
}

// Handle Delete Teacher
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM teachers WHERE id=?");
    if(!$stmt){
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_teachers.php");
    exit();
}

// Fetch Teachers
$result = $conn->query("SELECT * FROM teachers");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Teachers - Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f6f9;font-family:Poppins,sans-serif;}
.header{
    background:#026333;
    color:#fff;
    padding:15px;
    text-align:center;
    font-weight:600;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:15px;
}
.header img{
    height:50px;
}
.card{margin-top:20px;}
</style>
</head>
<body>

<div class="container">
    <!-- Header with Logo -->
    <div class="header">
        <img src="logo.jpeg" alt="IIUC Logo">
        <span>Manage Teachers - Admin Panel</span>
    </div>

    <!-- Add Teacher Form -->
    <div class="card p-3 mt-3 shadow-sm">
        <h5>Add New Teacher</h5>
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Name" required></div>
                <div class="col-md-4"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                <div class="col-md-4"><input type="text" name="department" class="form-control" placeholder="Department" required></div>
                <div class="col-md-12 text-end mt-2">
                    <button type="submit" name="add_teacher" class="btn btn-success">
                        <i class="bi bi-person-plus-fill"></i> Add Teacher
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Teacher Table -->
    <div class="card p-3 mt-3 shadow-sm">
        <h5>All Teachers</h5>
        <table class="table table-bordered table-striped mt-2">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                    <td>
                        <!-- Edit Teacher Modal Trigger -->
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editTeacher<?php echo $row['id']; ?>">Edit</button>
                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>

                <!-- Edit Teacher Modal -->
                <div class="modal fade" id="editTeacher<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Teacher</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <div class="mb-3"><input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required></div>
                                    <div class="mb-3"><input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>" required></div>
                                    <div class="mb-3"><input type="text" name="department" class="form-control" value="<?php echo $row['department']; ?>" required></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" name="update_teacher" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <?php endwhile; ?>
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
