<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    die("Invalid Request");
}

// Text fields
$name       = trim($_POST['name']);
$email      = trim($_POST['email']);
$phone      = trim($_POST['phone']);
$department = trim($_POST['department']);
$dob        = $_POST['dob'];
$gender     = $_POST['gender'];
$ssc        = floatval($_POST['ssc']);
$hsc        = floatval($_POST['hsc']);
$address    = trim($_POST['address']);
$payment    = $_POST['payment_method'];
$trx        = trim($_POST['transaction_id']);

// 📸 Photo upload
$photoName = null;
if (!empty($_FILES['photo']['name'])) {
    $photoName = time() . "_" . $_FILES['photo']['name'];
    move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photoName);
}

// ✅ Correct SQL (MATCHES DB + FORM)
$sql = "INSERT INTO apply 
(name, email, phone, department, dob, gender, ssc, hsc, address, payment_method, transaction_id, photo)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare Failed: " . $conn->error);
}

$stmt->bind_param(
    "ssssssddssss",
    $name,
    $email,
    $phone,
    $department,
    $dob,
    $gender,
    $ssc,
    $hsc,
    $address,
    $payment,
    $trx,
    $photoName
);

if ($stmt->execute()) {
    $_SESSION['applicant_id'] = $stmt->insert_id;
    header("Location: applicant_copy.php");
    exit;
} else {
    die("Insert Failed: " . $stmt->error);
}