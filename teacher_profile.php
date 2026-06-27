<?php
session_start();
if (!isset($_SESSION['name']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.html");
    exit();
}
$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body { background: #f4f6f9; font-family: "Poppins", sans-serif; }
    .profile-card { max-width: 700px; margin: 50px auto; }
    .profile-card img { width: 180px; height: 180px; border-radius: 50%; object-fit: cover; }
    .profile-info p { margin-bottom: 8px; }
    .profile-info strong { width: 150px; display: inline-block; }
</style>
</head>
<body>

<div class="container profile-card">
    <div class="card shadow-sm text-center p-4">
        <img src="maam.webp" alt="Asmaul Hosna Sadika">
        <h2 class="mt-3">Asmaul Hosna Sadika</h2>
        <h5 class="text-muted">Lecturer, Dept of Computer Science and Engineering</h5>
        <hr>
        <div class="profile-info text-start mt-3">
            <p><strong>Phone Number:</strong> +8801882358852</p>
            <p><strong>IPBX Ext:</strong> IP PABX Phone: +8809613230505 Extn</p>
            <p><strong>Email Address:</strong> asmaulhosnasadika@gmail.com</p>
            <p><strong>University Email:</strong> ahsadika21@iiuc.ac.bd</p>
            <p><strong>Research Profiles:</strong> <a href="#" class="text-decoration-none">View Profile</a></p>
        </div>
        <a href="dashboard.php" class="btn btn-primary mt-3">Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
