<?php
session_start();
require 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Add Class
if(isset($_POST['add_class'])){
    $name = $_POST['name'];
    $stmt = $conn->prepare("INSERT INTO classes (name) VALUES (?)");
    if(!$stmt){ die("Prepare failed: ".$conn->error);}
    $stmt->bind_param("s",$name);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_classes.php");
    exit();
}

// Update Class
if(isset($_POST['update_class'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $stmt = $conn->prepare("UPDATE classes SET name=? WHERE id=?");
    if(!$stmt){ die("Prepare failed: ".$conn->error);}
    $stmt->bind_param("si",$name,$id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_classes.php");
    exit();
}

// Delete Class
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM classes WHERE id=?");
    if(!$stmt){ die("Prepare failed: ".$conn->error);}
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_classes.php");
    exit();
}

// Fetch classes
$result = $conn->query("SELECT * FROM classes");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Classes - Admin Panel</title>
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
    <span class="ms-2">Manage Classes</span>
</div>

<!-- Add Class -->
<div class="card p-3 mt-3">
<h5>Add New Class</h5>
<form method="POST">
<div class="row g-3">
<div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Class Name" required></div>
<div class="col-md-12 text-end mt-2"><button type="submit" name="add_class" class="btn btn-success">Add Class</button></div>
</div>
</form>
</div>

<!-- Class Table -->
<div class="card p-3 mt-3">
<h5>All Classes</h5>
<table class="table table-bordered table-striped mt-2">
<thead class="table-primary">
<tr>
<th>ID</th>
<th>Class Name</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td>
<button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editClass<?php echo $row['id']; ?>">Edit</button>
<a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>

<!-- Edit Class Modal -->
<div class="modal fade" id="editClass<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<form method="POST">
<div class="modal-header">
<h5 class="modal-title">Edit Class</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<div class="mb-3"><input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required></div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="submit" name="update_class" class="btn btn-primary">Update</button>
</div>
</form>
</div>
</div>
</div>

<?php endwhile; ?>
</tbody>
</table>
</div>

<a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
