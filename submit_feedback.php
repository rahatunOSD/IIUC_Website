<?php
session_start();
require 'db.php';


$student_id = 1; 
$message = "";

// Teacher list
$teachers = [
    "Asmaul Hosna Sadika Maam",
    "Slta Tasnim Maam",
    "Sadika Maam",
    "Aman Ullah Sir",
    "Md. Rafiqul Islam Sir",
    "Nusrat Jahan Maam",
    "Mahmudul Hasan Sir"
];

// Handle form submit
if (isset($_POST['submit_feedback'])) {

    $teacher = $_POST['teacher'] ?? '';
    $responses = $_POST['responses'] ?? [];

    if ($teacher == "" || count($responses) < 4) {
        $message = "Please answer all questions!";
    } else {

        // Convert answers to JSON
        $feedback = json_encode($responses);

        $stmt = $conn->prepare(
            "INSERT INTO feed (student_id, teacher_name, feedback, created_at)
             VALUES (?, ?, ?, NOW())"
        );
        $stmt->bind_param("iss", $student_id, $teacher, $feedback);

        if ($stmt->execute()) {
            $message = "✅ Feedback submitted successfully!";
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Submit Feedback</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:#f4f6f9;
    font-family:Poppins, sans-serif;
}
.header{
    background:#026333;
    color:white;
    padding:15px;
    text-align:center;
    font-size:22px;
    font-weight:600;
}
.card{
    margin-top:30px;
}
</style>
</head>

<body>

<div class="header">Student Feedback Form</div>

<div class="container">
    <div class="card p-4 shadow-sm">
        <?php if($message): ?>
            <div class="alert alert-info text-center">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <!-- Teacher Select -->
            <div class="mb-3">
                <label class="form-label fw-bold">Select Teacher</label>
                <select name="teacher" class="form-select" required>
                    <option value="">-- Select Teacher --</option>
                    <?php foreach($teachers as $t): ?>
                        <option value="<?= $t ?>"><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Questions -->
            <div class="mb-3">
                <label class="fw-bold">1. Teaching Quality</label>
                <select name="responses[Teaching Quality]" class="form-select" required>
                    <option value="">Select</option>
                    <option>Excellent</option>
                    <option>Good</option>
                    <option>Average</option>
                    <option>Poor</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="fw-bold">2. Communication Skills</label>
                <select name="responses[Communication Skills]" class="form-select" required>
                    <option value="">Select</option>
                    <option>Excellent</option>
                    <option>Good</option>
                    <option>Average</option>
                    <option>Poor</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="fw-bold">3. Class Management</label>
                <select name="responses[Class Management]" class="form-select" required>
                    <option value="">Select</option>
                    <option>Excellent</option>
                    <option>Good</option>
                    <option>Average</option>
                    <option>Poor</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="fw-bold">4. Overall Performance</label>
                <select name="responses[Overall Performance]" class="form-select" required>
                    <option value="">Select</option>
                    <option>Excellent</option>
                    <option>Good</option>
                    <option>Average</option>
                    <option>Poor</option>
                </select>
            </div>

            <div class="text-center mt-4">
                <button type="submit" name="submit_feedback" class="btn btn-success btn-lg">
                    Submit Feedback
                </button>
            </div>

        </form>
    </div>

    <div class="text-center mt-3">
        <a href="dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
    </div>
</div>

</body>
</html>
