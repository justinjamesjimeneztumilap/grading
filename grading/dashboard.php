<?php
session_start();
require 'db.php';

// Check if teacher logged in
if(!isset($_SESSION['teacher_id'])){
    header("Location: login.php");
    exit();
}

// Fetch subjects of teacher
$teacher_id = $_SESSION['teacher_id'];
$sql = "SELECT * FROM subjects WHERE teacher_id = $teacher_id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Teacher Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Welcome, <?php echo $_SESSION['teacher_name']; ?></h2>

<h3>My Subjects</h3>
<ul>
<?php while($row = $result->fetch_assoc()){ ?>
    <li><a href="grades.php?subject_id=<?php echo $row['id']; ?>"><?php echo $row['name']; ?></a></li>
<?php } ?>
</ul>

</body>
</html>