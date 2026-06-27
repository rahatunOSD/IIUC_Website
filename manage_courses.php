<?php
session_start();
require 'db.php';

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle Add Course
if(isset($_POST['add_course'])){
    $code = $_POST['code'];
    $title = $_POST['title'];

    $stmt = $conn->prepare("INSERT INTO courses (code, title) VALUES (?, ?)");
    if(!$stmt){
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ss", $code, $title);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_courses.php");
    exit();
}

// Handle Update Course
if(isset($_POST['update_course'])){
    $id = $_POST['id'];
    $code = $_POST['code'];
    $title = $_POST['title'];

    $stmt = $conn->prepare("UPDATE courses SET code=?, title=? WHERE id=?");
    if(!$stmt){
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("ssi", $code, $title, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_courses.php");
    exit();
}

// Handle Delete Course
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM courses WHERE id=?");
    if(!$stmt){
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_courses.php");
    exit();
}

// Fetch Courses
$result = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Courses - Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f6f9;font-family:Poppins,sans-serif;}
.header{background:#026333;color:#fff;padding:15px;text-align:center;font-weight:600;}
.card{margin-top:20px;}
</style>
</head>
<body>

<div class="container">
    <div class="header">
        <img src="logo.jpeg" alt="Logo" style="height:40px; vertical-align:middle;"> 
        <span class="ms-2">Manage Courses</span>
    </div>

    <!-- Add Course Form -->
    <div class="card p-3 mt-3">
        <h5>Add New Course</h5>
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6"><input type="text" name="code" class="form-control" placeholder="Course Code" required></div>
                <div class="col-md-6"><input type="text" name="title" class="form-control" placeholder="Course Title" required></div>
                <div class="col-md-12 text-end mt-2"><button type="submit" name="add_course" class="btn btn-success">Add Course</button></div>
            </div>
        </form>
    </div>

    <!-- Courses Table -->
    <div class="card p-3 mt-3">
        <h5>All Courses</h5>
        <table class="table table-bordered table-striped mt-2">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Title</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['code']); ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td>
                        <!-- Edit Modal Trigger -->
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editCourse<?php echo $row['id']; ?>">Edit</button>
                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>

                <!-- Edit Course Modal -->
                <div class="modal fade" id="editCourse<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Course</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <div class="mb-3"><input type="text" name="code" class="form-control" value="<?php echo $row['code']; ?>" required></div>
                                    <div class="mb-3"><input type="text" name="title" class="form-control" value="<?php echo $row['title']; ?>" required></div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" name="update_course" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <a href="dashboard.php" class="btn btn-secondary mt-3">Back</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
