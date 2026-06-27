<?php
$connection = new mysqli("localhost", "root", "", "iiuc_db");

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$dept = $_POST['department'];

$sql = "INSERT INTO applications (name, email, phone, department)
        VALUES ('$name', '$email', '$phone', '$dept')";

if ($connection->query($sql) === TRUE) {
    echo "Application Submitted Successfully!";
} else {
    echo "Error: " . $connection->error;
}
?>
