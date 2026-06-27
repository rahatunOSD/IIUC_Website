<?php
session_start();
if (!isset($_SESSION['name'])) {
    header("Location: login.html");
    exit();
}

$name = $_SESSION['name'];
$role = $_SESSION['role'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IIUC UMS Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f4f6f9;
      font-family: "Poppins", sans-serif;
    }
    header {
      background: #0f6e2bff;
      color: white;
      padding: 15px;
      text-align: center;
      font-size: 22px;
      font-weight: 600;
    }
    .container { margin-top: 30px; }
    .card {
      cursor: pointer;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }
    .logout-btn { margin-top: 30px; }
    a.text-decoration-none:hover { text-decoration: none; }
  </style>
</head>
<body>

<header>IIUC UMS Dashboard</header>

<div class="container">
    <div class="mb-4 text-center">
        <h2>Welcome, <?php echo htmlspecialchars($name); ?> 🎓</h2>
        <p>You are logged in as <strong><?php echo ucfirst(htmlspecialchars($role)); ?></strong>.</p>
    </div>

    <div class="row g-4">

  <!-- STUDENT PANEL -->
<?php if ($role == 'student'): ?>

<div class="row g-4">

    <!-- My Courses -->
    <div class="col-md-4">
        <a href="my_courses.php" class="text-decoration-none text-dark">
            <div class="card text-center p-3 shadow-sm">
                <i class="bi bi-journal-text display-4 text-primary"></i>
                <h5 class="mt-3">My Courses</h5>
            </div>
        </a>
    </div>

    <!-- Result Sheet -->
    <div class="col-md-4">
        <a href="result_sheet.php" class="text-decoration-none text-dark">
            <div class="card text-center p-3 shadow-sm">
                <i class="bi bi-file-earmark-bar-graph display-4 text-success"></i>
                <h5 class="mt-3">Result Sheet</h5>
            </div>
        </a>
    </div>

    <!-- Class Schedule -->
    <div class="col-md-4">
        <a href="class_schedule.php" class="text-decoration-none text-dark">
            <div class="card text-center p-3 shadow-sm">
                <i class="bi bi-calendar3 display-4 text-warning"></i>
                <h5 class="mt-3">Class Schedule</h5>
            </div>
        </a>
    </div>

    <!-- Apply for Admission -->
    <div class="col-md-4">
        <a href="admission.html" class="text-decoration-none text-dark">
            <div class="card text-center p-3 shadow-sm">
                <i class="bi bi-ui-checks display-4 text-info"></i>
                <h5 class="mt-3">Apply for Admission</h5>
            </div>
        </a>
    </div>

    <!-- View Notices -->
    <div class="col-md-4">
        <a href="notices.html" class="text-decoration-none text-dark">
            <div class="card text-center p-3 shadow-sm">
                <i class="bi bi-megaphone display-4 text-danger"></i>
                <h5 class="mt-3">View Notices</h5>
            </div>
        </a>
    </div>

    <!-- Make Payment -->
    <div class="col-md-4">
        <a href="make_payment.php" class="text-decoration-none text-dark">
            <div class="card text-center p-3 shadow-sm">
                <i class="bi bi-credit-card-fill display-4 text-success"></i>
                <h5 class="mt-3">Make Payment</h5>
            </div>
        </a>
    </div>

    <!-- Course Registration -->
    <div class="col-md-4">
        <a href="course_registration.php" class="text-decoration-none text-dark">
            <div class="card text-center p-3 shadow-sm">
                <i class="bi bi-pencil-square display-4 text-primary"></i>
                <h5 class="mt-3">Course Registration</h5>
            </div>
        </a>
    </div>

    <!-- View Materials -->
    <div class="col-md-4">
        <a href="view_materials.php" class="text-decoration-none text-dark">
            <div class="card text-center p-3 shadow-sm">
                <i class="bi bi-folder2-open display-4 text-warning"></i>
                <h5 class="mt-3">View Materials</h5>
            </div>
        </a>
    </div>

    <!-- View Assignments -->
    <div class="col-md-4">
        <a href="view_assignments.php" class="text-decoration-none text-dark">
            <div class="card text-center p-3 shadow-sm">
                <i class="bi bi-journal-text display-4 text-warning"></i>
                <h5 class="mt-3">View Assignments</h5>
            </div>
        </a>
    </div>

    <!-- Submit Feedback -->
    <div class="col-md-4">
        <a href="submit_feedback.php" class="text-decoration-none text-dark">
            <div class="card text-center p-3 shadow-sm">
                <i class="bi bi-chat-dots display-4 text-info"></i>
                <h5 class="mt-3">Submit Feedback</h5>
            </div>
        </a>
    </div>
            <!-- View Class Notices -->
        <div class="col-md-4">
            <a href="view_class_notices.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-megaphone display-4 text-danger"></i>
                    <h5 class="mt-3">View Class Notices</h5>
                </div>
            </a>
        </div>

</div>

<?php endif; ?>


    <!-- TEACHER PANEL -->
    <?php if ($role == 'teacher'): ?>
<div class="col-md-4">
    <a href="teacher_profile.php" class="text-decoration-none text-dark">
        <div class="card text-center p-3 shadow-sm">
            <i class="bi bi-person-circle display-4 text-success"></i>
            <h5 class="mt-3">View Profile</h5>
        </div>
    </a>
</div>


        <!-- Assigned Courses -->
        <div class="col-md-4">
            <a href="teacher_courses.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-book display-4 text-primary"></i>
                    <h5 class="mt-3">Assigned Courses</h5>
                </div>
            </a>
        </div>
        <!-- Manage Student Grades -->
        <div class="col-md-4">
            <a href="teacher_results.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-bar-chart-line display-4 text-info"></i>
                    <h5 class="mt-3">Manage Results</h5>
                </div>
            </a>
        </div>
        <!-- Class Schedule -->
        <div class="col-md-4">
            <a href="teacher_schedule.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-calendar3 display-4 text-warning"></i>
                    <h5 class="mt-3">Class Schedule</h5>
                </div>
            </a>
        </div>
        <!-- Manage Materials -->
        <div class="col-md-4">
            <a href="manage_materials.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-folder2-open display-4 text-info"></i>
                    <h5 class="mt-3">Manage Materials</h5>
                </div>
            </a>
        </div>
        <!-- Add Assignment -->
        <div class="col-md-4">
            <a href="add_assignment.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-journal-plus display-4 text-primary"></i>
                    <h5 class="mt-3">Add Assignment</h5>
                </div>
            </a>
        </div>
        <!-- Post Class Notice -->
        <div class="col-md-4">
            <a href="post_class_notice.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-megaphone display-4 text-danger"></i>
                    <h5 class="mt-3">Post Class Notice</h5>
                </div>
            </a>
        </div>
        <!-- View Feedback -->
<div class="col-md-4">
    <a href="view_feedback.php" class="text-decoration-none text-dark">
        <div class="card text-center p-3 shadow-sm hover-shadow">
            <i class="bi bi-eye display-4 text-success"></i>
            <h5 class="mt-3">View Feedback</h5>
        </div>
    </a>
</div>

    <?php endif; ?>

    <!-- ADMIN PANEL -->
    <?php if ($role == 'admin'): ?>
        <!-- Manage Students -->
        <div class="col-md-4">
            <a href="manage_students.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-people display-4 text-primary"></i>
                    <h5 class="mt-3">Manage Students</h5>
                </div>
            </a>
        </div>
        <!-- Manage Teachers -->
        <div class="col-md-4">
            <a href="manage_teachers.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-person-badge display-4 text-success"></i>
                    <h5 class="mt-3">Manage Teachers</h5>
                </div>
            </a>
        </div>
        <!-- Manage Notices -->
        <div class="col-md-4">
            <a href="notices.html" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-megaphone display-4 text-danger"></i>
                    <h5 class="mt-3">View Notices</h5>
                </div>
            </a>
        </div>
        <!-- Manage Classes -->
        <div class="col-md-4">
            <a href="manage_classes.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-door-open display-4 text-warning"></i>
                    <h5 class="mt-3">Manage Classes</h5>
                </div>
            </a>
        </div>
        <!-- Insert Program -->
        <div class="col-md-4">
            <a href="insert_program.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-plus-square display-4 text-info"></i>
                    <h5 class="mt-3">Insert Program</h5>
                </div>
            </a>
        </div>
        <!-- Manage Courses -->
        <div class="col-md-4">
            <a href="manage_courses.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-journal-bookmark display-4 text-warning"></i>
                    <h5 class="mt-3">Manage Courses</h5>
                </div>
            </a>
        </div>
        <!-- Manage Results -->
        <div class="col-md-4">
            <a href="manage_results.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-bar-chart-line display-4 text-info"></i>
                    <h5 class="mt-3">Manage Results</h5>
                </div>
            </a>
        </div>
        <!-- View Schedules -->
        <div class="col-md-4">
            <a href="class_schedules.php" class="text-decoration-none text-dark">
                <div class="card text-center p-3 shadow-sm">
                    <i class="bi bi-calendar3-range display-4 text-danger"></i>
                    <h5 class="mt-3">View Schedules</h5>
                </div>
            </a>
        </div>
    <?php endif; ?>

    </div>

    <!-- Logout Button -->
    <div class="text-center logout-btn">
        <a href="logout.php" class="btn btn-danger btn-lg">Logout</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
