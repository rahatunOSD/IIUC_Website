<?php
session_start();
require 'db.php';

if (!isset($_SESSION['applicant_id'])) {
    echo "<h2 style='text-align:center;color:red;margin-top:50px;'>
          No application found! Please submit form first.
          </h2>";
    exit;
}

$id = $_SESSION['applicant_id'];

$sql = "SELECT * FROM apply WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<h2 style='text-align:center;color:red;margin-top:50px;'>
          Application not found.
          </h2>";
    exit;
}

$data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Applicant Copy</title>
<style>
body{
    font-family: Arial, sans-serif;
    background:#f3f4f6;
    margin:0;
    padding:0;
}
.container{
    max-width:800px;
    margin:40px auto;
    background:#fff;
    padding:30px 40px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}
.header{
    text-align:center;
    margin-bottom:25px;
}
.header img{
    width:100px;
    height:auto;
}
.header h2{
    margin-top:10px;
    font-size:22px;
    color:#0c3d20;
}
.header p{
    margin:5px 0 0;
    font-size:16px;
    color:#0c3d20;
}
.photo-box{
    text-align:center;
    margin-bottom:25px;
}
.photo-box img{
    width:150px;
    height:auto;
    border-radius:8px;
    border:2px solid #0c3d20;
}
.row{
    display:flex;
    justify-content:space-between;
    padding:10px 0;
    border-bottom:1px dashed #ccc;
}
.label{
    font-weight:bold;
    color:#333;
}
.value{
    color:#555;
}
.actions{
    text-align:center;
    margin-top:35px;
}
.actions a, .actions button{
    display:inline-block;
    margin:8px;
    padding:12px 22px;
    border-radius:6px;
    font-size:16px;
    text-decoration:none;
    cursor:pointer;
    border:none;
    transition:0.3s;
}
/* Print button */
.print{
    background:#0c3d20;
    color:white;
}
.print:hover{
    background:#145a32;
}
/* Admit Card button */
.admit{
    background:#0c3d20;
    color:white;
    font-weight:bold;
}
.admit:hover{
    background:#145a32;
}
</style>
</head>

<body>

<div class="container">

   
    <div class="header">
        <img src="logo.jpeg" alt="IIUC Logo">
        <h2>International Islamic University Chittagong</h2>
        <p>Applicant Copy</p>
    </div>

    <!-- Applicant Photo -->
    <?php if (!empty($data['photo'])) { ?>
    <div class="photo-box">
        <img src="uploads/<?= htmlspecialchars($data['photo']) ?>" alt="Applicant Photo">
    </div>
    <?php } ?>

    <!-- Applicant Details -->
    <div class="row"><span class="label">Applicant ID</span><span class="value"><?= $data['id'] ?></span></div>
    <div class="row"><span class="label">Name</span><span class="value"><?= htmlspecialchars($data['name']) ?></span></div>
    <div class="row"><span class="label">Email</span><span class="value"><?= htmlspecialchars($data['email']) ?></span></div>
    <div class="row"><span class="label">Phone</span><span class="value"><?= htmlspecialchars($data['phone']) ?></span></div>
    <div class="row"><span class="label">Department</span><span class="value"><?= htmlspecialchars($data['department']) ?></span></div>
    <div class="row"><span class="label">Date of Birth</span><span class="value"><?= $data['dob'] ?></span></div>
    <div class="row"><span class="label">Gender</span><span class="value"><?= $data['gender'] ?></span></div>
    <div class="row"><span class="label">SSC GPA</span><span class="value"><?= $data['ssc'] ?></span></div>
    <div class="row"><span class="label">HSC GPA</span><span class="value"><?= $data['hsc'] ?></span></div>
    <div class="row"><span class="label">Address</span><span class="value"><?= htmlspecialchars($data['address']) ?></span></div>
    <div class="row"><span class="label">Payment Method</span><span class="value"><?= $data['payment_method'] ?></span></div>
    <div class="row"><span class="label">Transaction ID</span><span class="value"><?= htmlspecialchars($data['transaction_id']) ?></span></div>

    <!-- Action Buttons -->
    <div class="actions">
        <button class="print" onclick="window.print()">Print Application</button>
        <a href="admit-card.pdf" class="admit" download="IIUC_AdmitCard.pdf">Download Admit Card</a>
    </div>

</div>

</body>
</html>
