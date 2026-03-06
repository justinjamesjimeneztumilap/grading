<?php
session_start();
require 'db.php';

// Only teachers can view
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher'){
    header("Location: login.php");
    exit();
}

$teacher_id = (int)$_SESSION['user_id'];
$teacher_name = $_SESSION['name'] ?? "Teacher";

// ------------------------
// Handle Add Student
// ------------------------
$errors = [];
$success = "";
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $program = $_POST['program'] ?? 'IT';

    if(!$name || !$email || !$password){
        $errors[] = "All fields are required.";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0){
            $errors[] = "Email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?, 'student')");
            $stmt2->bind_param("sss",$name,$email,$hashed);
            if($stmt2->execute()){
                $user_id = $stmt2->insert_id;

                // Insert into students table
                $stmt3 = $conn->prepare("INSERT INTO students (user_id,name,email,program,created_at) VALUES (?,?,?,?,NOW())");
                $stmt3->bind_param("isss",$user_id,$name,$email,$program);
                $stmt3->execute();
                $stmt3->close();

                $success = "Student added successfully!";
            } else {
                $errors[] = "Database error: ".$conn->error;
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}

// ------------------------
// Fetch all programs for dropdown
// ------------------------
$programs = $conn->query("SELECT DISTINCT program FROM students ORDER BY program ASC");

// ------------------------
// Fetch subjects based on teacher and selected program
// ------------------------
$selected_program = $_GET['program'] ?? '';
$subjects = [];
if($selected_program){
    $stmt = $conn->prepare("SELECT * FROM subjects WHERE teacher_id=? AND program=? ORDER BY name ASC");
    $stmt->bind_param("is", $teacher_id, $selected_program);
    $stmt->execute();
    $res = $stmt->get_result();
    while($row = $res->fetch_assoc()){
        $subjects[] = $row;
    }
    $stmt->close();
}

// ------------------------
// Fetch students based on selected subject
// ------------------------
$selected_subject_id = $_GET['subject_id'] ?? 0;
$students = [];
if($selected_subject_id){
    $stmt = $conn->prepare("
        SELECT s.user_id, s.name, s.program, u.email, u.created_at
        FROM students s
        JOIN users u ON s.user_id = u.id
        JOIN student_subject ss ON ss.student_id = s.user_id
        WHERE ss.subject_id=?
        ORDER BY s.name ASC
    ");
    $stmt->bind_param("i",$selected_subject_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while($row = $res->fetch_assoc()){
        $students[] = $row;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Teacher Dashboard</title>
<style>
body { font-family: Arial; background:#f5f7fa; margin:0; }
.navbar { background:#007BFF; color:white; padding:10px 20px; display:flex; gap:10px; align-items:center; }
.navbar a, .dropdown-btn { color:white; text-decoration:none; font-weight:bold; cursor:pointer; }
.dropdown { position:relative; display:inline-block; }
.dropdown-content { display:none; position:absolute; background:white; min-width:150px; box-shadow:0px 8px 16px rgba(0,0,0,0.2); z-index:1; }
.dropdown-content a { color:black; padding:8px 12px; display:block; text-decoration:none; }
.dropdown:hover .dropdown-content { display:block; }
.container { width:95%; margin:20px auto; }
form { margin-top:20px; padding:15px; background:white; border-radius:5px; width:400px; }
input[type=text], input[type=email], input[type=password], select { width:100%; padding:8px; margin-bottom:10px; border:1px solid #ccc; border-radius:5px; }
button { padding:8px 12px; background:#28a745; color:white; border:none; border-radius:5px; cursor:pointer; }
table { border-collapse:collapse; width:100%; margin-top:15px; background:white; }
th, td { border:1px solid #ccc; padding:8px; text-align:center; }
th { background:#007BFF; color:white; }
.error { color:red; margin-bottom:10px; }
.success { color:green; margin-bottom:10px; }
</style>
</head>
<body>

<div class="navbar">
    <span>Welcome, <?= htmlspecialchars($teacher_name) ?></span>

    <!-- Program Dropdown -->
    <div class="dropdown">
        <span class="dropdown-btn">Programs ▼</span>
        <div class="dropdown-content">
            <?php if($programs && $programs->num_rows>0): ?>
                <?php while($p = $programs->fetch_assoc()): ?>
                    <a href="?program=<?= urlencode($p['program']) ?>"><?= htmlspecialchars($p['program']) ?></a>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Subject Dropdown -->
    <div class="dropdown">
        <span class="dropdown-btn">Subjects ▼</span>
        <div class="dropdown-content">
            <?php if($subjects): ?>
                <?php foreach($subjects as $sub): ?>
                    <a href="?program=<?= urlencode($selected_program) ?>&subject_id=<?= $sub['id'] ?>"><?= htmlspecialchars($sub['name']) ?></a>
                <?php endforeach; ?>
            <?php else: ?>
                <span style="color:white; padding:8px;">No subjects</span>
            <?php endif; ?>
        </div>
    </div>

    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2>Student List <?= $selected_subject_id ? "for Subject" : "" ?></h2>

    <!-- Display messages -->
    <?php if($errors): ?>
        <div class="error"><?= implode("<br>", $errors) ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <!-- Add Student Form -->
    <form method="POST">
        <h3>➕ Add New Student</h3>
        <input type="hidden" name="add_student" value="1">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="program">
            <option value="IT">G11 IT</option>
            <option value="STEM">G11 STEM</option>
            <option value="ABM">G11 ABM</option>
            <option value="HUMSS">G12 HUMSS</option>
            <option value="GAS">G12 GAS</option>
        </select>
        <button type="submit">Add Student</button>
    </form>

    <!-- Student Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Program</th>
            <th>Registered At</th>
        </tr>
        <?php if($students): ?>
            <?php foreach($students as $stu): ?>
                <tr>
                    <td><?= $stu['user_id'] ?></td>
                    <td><?= htmlspecialchars($stu['name']) ?></td>
                    <td><?= htmlspecialchars($stu['email']) ?></td>
                    <td><?= htmlspecialchars($stu['program']) ?></td>
                    <td><?= $stu['created_at'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">No students found for this subject.</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>