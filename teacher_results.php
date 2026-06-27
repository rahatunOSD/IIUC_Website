<?php
session_start();
require 'db.php'; // Make sure $conn is your mysqli connection

// Only teachers can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

// Fetch students and courses
$students = $conn->query("SELECT * FROM students ORDER BY name ASC");
$courses = $conn->query("SELECT * FROM courses ORDER BY title ASC");

// Handle Add Result
if(isset($_POST['add_result'])){
    $student_id = intval($_POST['student_id']);
    $course_id  = intval($_POST['course_id']);
    $grade      = trim($_POST['grade']);
    $semester   = trim($_POST['semester']);

    if($student_id && $course_id && $grade && $semester){
        $stmt = $conn->prepare("INSERT INTO results (student_id, course_id, grade, semester) VALUES (?, ?, ?, ?)");
        if(!$stmt){
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("iiss", $student_id, $course_id, $grade, $semester);
        if($stmt->execute()){
            header("Location: manage_results.php");
            exit();
        } else {
            die("Execute failed: " . $stmt->error);
        }
        $stmt->close();
    } else {
        $message = "All fields are required!";
    }
}

// Handle Update Result
if(isset($_POST['update_result'])){
    $id         = intval($_POST['id']);
    $student_id = intval($_POST['student_id']);
    $course_id  = intval($_POST['course_id']);
    $grade      = trim($_POST['grade']);
    $semester   = trim($_POST['semester']);

    $stmt = $conn->prepare("UPDATE results SET student_id=?, course_id=?, grade=?, semester=? WHERE id=?");
    if(!$stmt){
        die("Prepare failed: ".$conn->error);
    }
    $stmt->bind_param("iissi", $student_id, $course_id, $grade, $semester, $id);
    if($stmt->execute()){
        header("Location: manage_results.php");
        exit();
    } else {
        die("Execute failed: ".$stmt->error);
    }
    $stmt->close();
}

// Handle Delete Result
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM results WHERE id=?");
    if(!$stmt){
        die("Prepare failed: ".$conn->error);
    }
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        header("Location: manage_results.php");
        exit();
    } else {
        die("Execute failed: ".$stmt->error);
    }
    $stmt->close();
}

// Fetch all results
$results = $conn->query("
    SELECT r.id, s.name AS student_name, s.matric_no, c.title AS course_title, r.grade, r.semester
    FROM results r
    JOIN students s ON r.student_id = s.id
    JOIN courses c ON r.course_id = c.id
    ORDER BY r.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Results - Teacher Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f6f9;font-family:Poppins,sans-serif;}
.header{background:#026333;color:#fff;padding:15px;text-align:center;font-weight:600;margin-bottom:20px;}
.card{margin-top:20px;}
</style>
</head>
<body>

<div class="container">
    <div class="header">Manage Results</div>

    <!-- Add Result Form -->
    <div class="card p-3">
        <h5>Add New Result</h5>
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-3">
                    <select name="student_id" class="form-control" required>
                        <option value="">Select Student</option>
                        <?php
                        $students->data_seek(0); // reset pointer
                        while($s = $students->fetch_assoc()):
                        ?>
                            <option value="<?= $s['id']; ?>"><?= htmlspecialchars($s['name']." (".$s['matric_no'].")"); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="course_id" class="form-control" required>
                        <option value="">Select Course</option>
                        <?php
                        $courses->data_seek(0); // reset pointer
                        while($c = $courses->fetch_assoc()):
                        ?>
                            <option value="<?= $c['id']; ?>"><?= htmlspecialchars($c['title']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2"><input type="text" name="grade" class="form-control" placeholder="Grade" required></div>
                <div class="col-md-2"><input type="text" name="semester" class="form-control" placeholder="Semester" required></div>
                <div class="col-md-2 text-end"><button type="submit" name="add_result" class="btn btn-success">Add Result</button></div>
            </div>
        </form>
    </div>

    <!-- Results Table -->
    <div class="card p-3">
        <h5>All Results</h5>
        <table class="table table-bordered table-striped mt-2">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Student</th>
                    <th>Matric No</th>
                    <th>Course</th>
                    <th>Grade</th>
                    <th>Semester</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($r = $results->fetch_assoc()): ?>
                <tr>
                    <td><?= $r['id']; ?></td>
                    <td><?= htmlspecialchars($r['student_name']); ?></td>
                    <td><?= htmlspecialchars($r['matric_no']); ?></td>
                    <td><?= htmlspecialchars($r['course_title']); ?></td>
                    <td><?= htmlspecialchars($r['grade']); ?></td>
                    <td><?= htmlspecialchars($r['semester']); ?></td>
                    <td>
                        <!-- Edit Modal Trigger -->
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editResult<?= $r['id']; ?>">Edit</button>
                        <a href="?delete=<?= $r['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>

                <!-- Edit Result Modal -->
                <div class="modal fade" id="editResult<?= $r['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Result</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $r['id']; ?>">
                                    <select name="student_id" class="form-control mb-2" required>
                                        <option value="">Select Student</option>
                                        <?php
                                        $students->data_seek(0);
                                        while($s2 = $students->fetch_assoc()):
                                        ?>
                                        <option value="<?= $s2['id']; ?>" <?php if($s2['id']==$r['student_id']) echo 'selected'; ?>>
                                            <?= htmlspecialchars($s2['name']." (".$s2['matric_no'].")"); ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                    <select name="course_id" class="form-control mb-2" required>
                                        <option value="">Select Course</option>
                                        <?php
                                        $courses->data_seek(0);
                                        while($c2 = $courses->fetch_assoc()):
                                        ?>
                                        <option value="<?= $c2['id']; ?>" <?php if($c2['id']==$r['course_id']) echo 'selected'; ?>>
                                            <?= htmlspecialchars($c2['title']); ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                    <input type="text" name="grade" class="form-control mb-2" value="<?= htmlspecialchars($r['grade']); ?>" placeholder="Grade" required>
                                    <input type="text" name="semester" class="form-control mb-2" value="<?= htmlspecialchars($r['semester']); ?>" placeholder="Semester" required>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" name="update_result" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
