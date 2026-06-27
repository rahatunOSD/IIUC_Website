<?php
session_start();
require 'db.php';

if (!isset($_SESSION['name'])) {
    header("Location: login.html");
    exit();
}

$name = $_SESSION['name'];
$dept = 'Computer Science and Engineering';
$program = 'Bachelor Program';
$matric_no = 'C231442';
$registration_no = '0062310005101442';
$semester_name = 'Autumn-2025';
$semester_number = 'Fifth Semester';
$today = date("F j, Y l"); // January 19, 2026 Monday

// Sample courses for CSE department
$courses = [
    ['id'=>1, 'code'=>'CSE101', 'title'=>'Artificial Intelligence', 'credits'=>3, 'type'=>'Theory'],
    ['id'=>2, 'code'=>'CSE102', 'title'=>'Software Engineering', 'credits'=>3, 'type'=>'Theory'],
    ['id'=>3, 'code'=>'CSE103', 'title'=>'Operating Systems', 'credits'=>3, 'type'=>'Theory'],
    ['id'=>4, 'code'=>'CSE104', 'title'=>'OS Lab', 'credits'=>1.5, 'type'=>'Lab'],
    ['id'=>5, 'code'=>'CSE105', 'title'=>'SD Lab', 'credits'=>1.5, 'type'=>'Lab'],
    ['id'=>6, 'code'=>'CSE106', 'title'=>'GEHE', 'credits'=>3, 'type'=>'Theory'],
    ['id'=>7, 'code'=>'CSE107', 'title'=>'Economics', 'credits'=>3, 'type'=>'Theory'],
    ['id'=>8, 'code'=>'CSE108', 'title'=>'URED', 'credits'=>3, 'type'=>'Theory'],
];

// Fetch already registered courses
$registered = [];
$result = $conn->query("SELECT course_id FROM course_registration WHERE student_name='$name'");
while($row = $result->fetch_assoc()){
    $registered[] = $row['course_id'];
}

// Calculate total registered credits
$total_registered_credits = 0;
foreach($courses as $course){
    if(in_array($course['id'], $registered)){
        $total_registered_credits += $course['credits'];
    }
}

// Handle form submission
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_courses = $_POST['courses'] ?? [];
    $withdraw_courses = $_POST['withdraw_courses'] ?? [];

    // Withdraw selected courses
    if(!empty($withdraw_courses)){
        foreach($withdraw_courses as $course_id){
            $stmt = $conn->prepare("DELETE FROM course_registration WHERE student_name=? AND course_id=?");
            $stmt->bind_param("si", $name, $course_id);
            $stmt->execute();
            if(($key = array_search($course_id, $registered)) !== false){
                unset($registered[$key]);
                foreach($courses as $c){ 
                    if($c['id']==$course_id) $total_registered_credits -= $c['credits']; 
                }
            }
        }
        $message .= "Selected courses withdrawn successfully!<br>";
    }

    // Register new courses
    if(!empty($selected_courses)){
        foreach ($selected_courses as $course_id) {
            if(!in_array($course_id, $registered)) {
                $stmt = $conn->prepare("INSERT INTO course_registration (student_name, course_id) VALUES (?, ?)");
                $stmt->bind_param("si", $name, $course_id);
                $stmt->execute();
                $registered[] = $course_id; 
                foreach($courses as $c){ 
                    if($c['id']==$course_id) $total_registered_credits += $c['credits']; 
                }
            }
        }
        $message .= "Selected courses registered successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Professional Course Registration - IIUC UMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f4f6f9; font-family: "Poppins", sans-serif; }
header {
    background: #0a7436ff; color: white; padding: 10px 15px; 
    text-align: center; display: flex; align-items: center; justify-content: center; gap: 15px;
    font-size: 22px; font-weight: 600; border-radius: 8px;
}
header img { height: 60px; border-radius: 8px; }
.student-info { background: #ffffff; padding: 15px; border-radius: 8px; margin: 20px 0; }
.student-info p { margin: 5px 0; font-weight: 500; }
.table th, .table td { vertical-align: middle; }
.message { margin: 15px 0; }
</style>
</head>
<body>

<header>
    <img src="logo.jpeg" alt="IIUC Logo">
    <span>Course Registration - CSE Department</span>
</header>

<div class="container mt-4">

    <div class="student-info">
        <p><strong>Date:</strong> <?php echo $today; ?></p>
        <p><strong>Matric No:</strong> <?php echo $matric_no; ?></p>
        <p><strong>Department:</strong> <?php echo $dept; ?></p>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
        <p><strong>Semester Name:</strong> <?php echo $semester_name; ?></p>
        <p><strong>Program:</strong> <?php echo $program; ?></p>
        <p><strong>Registration No.:</strong> <?php echo $registration_no; ?></p>
        <p><strong>Semester Number:</strong> <?php echo $semester_number; ?></p>
    </div>

    <div class="text-center mb-4">
        <?php if($message) echo "<p class='text-success message'>$message</p>"; ?>
        <p><strong>Currently Registered Credit Hours:</strong> <span id="registeredCredits"><?php echo $total_registered_credits; ?></span></p>
        <p>Total Selected Credits: <span id="totalCredits">0</span></p>
    </div>

    <form method="POST" id="courseForm">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Register</th>
                    <th>Withdraw</th>
                    <th>Course Code</th>
                    <th>Course Title</th>
                    <th>Credit Hours</th>
                    <th>Type</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($courses as $course):
                    $is_registered = in_array($course['id'], $registered);
                ?>
                <tr <?php echo $is_registered ? "style='background:#e9ecef'" : ""; ?>>
                    <td>
                        <input type="checkbox" class="course-checkbox" name="courses[]" value="<?php echo $course['id']; ?>" data-credits="<?php echo $course['credits']; ?>" <?php echo $is_registered ? "disabled" : ""; ?>>
                    </td>
                    <td>
                        <input type="checkbox" name="withdraw_courses[]" value="<?php echo $course['id']; ?>" <?php echo $is_registered ? "" : "disabled"; ?>>
                    </td>
                    <td><?php echo $course['code']; ?></td>
                    <td><?php echo $course['title']; ?></td>
                    <td><?php echo $course['credits']; ?></td>
                    <td><?php echo $course['type']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="text-center">
            <button type="submit" class="btn btn-success btn-lg">Submit</button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Calculate total credit hours dynamically for new selections
const checkboxes = document.querySelectorAll('.course-checkbox');
const totalCreditsSpan = document.getElementById('totalCredits');

function updateCredits() {
    let total = 0;
    checkboxes.forEach(cb => {
        if(cb.checked) total += parseFloat(cb.dataset.credits);
    });
    totalCreditsSpan.textContent = total;
}

// Initialize
updateCredits();
checkboxes.forEach(cb => cb.addEventListener('change', updateCredits));
</script>
</body>
</html>
