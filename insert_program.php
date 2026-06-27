<?php
session_start();
require 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// ✅ DEFAULT PROGRAMS
$default_programs = ['CSE','EEE','ELL','LLB','Quranic Science','CCE','Pharmacy'];

// Check if programs table is empty
$check = $conn->query("SELECT COUNT(*) as total FROM programs");
$row = $check->fetch_assoc();
if($row['total'] == 0){
    $stmt = $conn->prepare("INSERT INTO programs (name) VALUES (?)");
    foreach($default_programs as $prog){
        $stmt->bind_param("s",$prog);
        $stmt->execute();
    }
    $stmt->close();
}

// Handle Add Program
if(isset($_POST['add_program'])){
    $name = $_POST['name'];
    $code = $_POST['code'];
    $stmt = $conn->prepare("INSERT INTO programs (code, name) VALUES (?, ?)");
    if(!$stmt){ die("Prepare failed: ".$conn->error);}
    $stmt->bind_param("ss",$code,$name);
    $stmt->execute();
    $stmt->close();
    header("Location: insert_program.php");
    exit();
}

// Update Program
if(isset($_POST['update_program'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $code = $_POST['code'];
    $stmt = $conn->prepare("UPDATE programs SET code=?, name=? WHERE id=?");
    if(!$stmt){ die("Prepare failed: ".$conn->error);}
    $stmt->bind_param("ssi",$code,$name,$id);
    $stmt->execute();
    $stmt->close();
    header("Location: insert_program.php");
    exit();
}

// Delete Program
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM programs WHERE id=?");
    if(!$stmt){ die("Prepare failed: ".$conn->error);}
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
    header("Location: insert_program.php");
    exit();
}

// Fetch programs
$result = $conn->query("SELECT * FROM programs ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Insert Program - Admin Panel</title>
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
<span class="ms-2">Insert Program</span>
</div>

<!-- Add Program -->
<div class="card p-3 mt-3">
<h5>Add New Program</h5>
<form method="POST">
<div class="row g-3">
<div class="col-md-4"><input type="text" name="code" class="form-control" placeholder="Program Code"></div>
<div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Program Name"></div>
<div class="col-md-12 text-end mt-2"><button type="submit" name="add_program" class="btn btn-success">Add Program</button></div>
</div>
</form>
</div>

<!-- Program Table -->
<div class="card p-3 mt-3">
<h5>All Programs</h5>
<table class="table table-bordered table-striped mt-2">
<thead class="table-primary">
<tr>
<th>ID</th>
<th>Code</th>
<th>Name</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo htmlspecialchars($row['code']); ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td>
<button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editProgram<?php echo $row['id']; ?>">Edit</button>
<a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>

<!-- Edit Program Modal -->
<div class="modal fade" id="editProgram<?php echo $row['id']; ?>" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<form method="POST">
<div class="modal-header">
<h5 class="modal-title">Edit Program</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">
<div class="mb-3"><input type="text" name="code" class="form-control" value="<?php echo $row['code']; ?>"></div>
<div class="mb-3"><input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>"></div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
<button type="submit" name="update_program" class="btn btn-primary">Update</button>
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
