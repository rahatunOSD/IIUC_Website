<?php
session_start();
include('db.php'); // Make sure this points to your database
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Fetch user by email
    $stmt = $conn->prepare("SELECT Name, Password, Role FROM users WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($name, $hashed_password, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {

            // Normalize role
            $role = trim($role);
            $role = strtolower($role); // convert to lowercase for consistency

            // Store in session exactly as dashboard.php expects
            $_SESSION['name'] = $name;
            $_SESSION['role'] = $role;

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();

        } else {
            echo "<script>alert('Incorrect password!'); window.location='login.html';</script>";
        }

    } else {
        echo "<script>alert('Email not registered!'); window.location='login.html';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
