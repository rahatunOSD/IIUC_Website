<?php
session_start();
require 'db.php'; // Make sure $conn is defined here

if (!isset($_SESSION['name']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.html");
    exit();
}

$teacher = $_SESSION['name'];
$message = "";

// Sample courses (CSE Dept)
$courses = [
    ['id'=>1, 'code'=>'CSE101', 'title'=>'Artificial Intelligence'],
    ['id'=>2, 'code'=>'CSE102', 'title'=>'Software Engineering'],
    ['id'=>3, 'code'=>'CSE103', 'title'=>'Operating Systems'],
    ['id'=>4, 'code'=>'CSE104', 'title'=>'OS Lab'],
    ['id'=>5, 'code'=>'CSE105', 'title'=>'SD Lab'],
    ['id'=>6, 'code'=>'CSE106', 'title'=>'GEHE'],
    ['id'=>7, 'code'=>'CSE107', 'title'=>'Economics'],
    ['id'=>8, 'code'=>'CSE108', 'title'=>'URED'],
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = $_POST['course'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $due_date = $_POST['due_date'];

    if ($course_id == "" || $title == "" || $description == "" || $due_date == "") {
        $message = "Please fill all fields!";
    } else {
        $stmt = $conn->prepare("INSERT INTO assignments (teacher_name, course_id, title, description, due_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sisss", $teacher, $course_id, $title, $description, $due_date);
        if($stmt->execute()) {
            $message = "Assignment successfully added!";
        } else {
            $message = "Database error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Assignment - IIUC UMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f4f6f9; font-family: "Poppins", sans-serif; }
header { background: #08691dff; color: white; padding: 15px; text-align: center; font-size: 22px; font-weight: 600; }
.container { margin-top: 30px; }
</style>
</head>
<body>

<header>Add Assignment </header>

<div class="container">
    <div class="text-center mb-3">
        <?php if($message) echo "<p class='text-success'>$message</p>"; ?>
    </div>

    <form method="POST">
        <div class="mb-3">
            <label for="course" class="form-label">Select Course</label>
            <select name="course" id="course" class="form-select" required>
                <option value="">-- Select Course --</option>
                <?php foreach($courses as $c): ?>
                    <option value="<?php echo $c['id']; ?>"><?php echo $c['code'] . " - " . $c['title']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Assignment Title</label>
            <input type="text" class="form-control" name="title" id="title"  required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Assignment Description / Instructions</label>
            <textarea class="form-control" name="description" id="description" rows="5" placeholder="Provide detailed instructions..." required></textarea>
        </div>

        <div class="mb-3">
            <label for="due_date" class="form-label">Due Date</label>
            <input type="date" class="form-control" name="due_date" id="due_date" required>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-primary btn-lg">Add Assignment</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
