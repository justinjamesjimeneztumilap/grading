<?php
include 'config.php';

if (isset($_POST['save'])) {
    $no = $_POST['student_no'];
    $name = $_POST['name'];
    $course = $_POST['course'];
    $year = $_POST['year'];

    $conn->query("INSERT INTO students (student_no,name,course,year_level)
                  VALUES ('$no','$name','$course','$year')");

    header("Location: overview.php");
}
?>

<h2>Add Student</h2>

<form method="POST">
    Student No: <input type="text" name="student_no"><br><br>
    Name: <input type="text" name="name"><br><br>
    Course: <input type="text" name="course"><br><br>
    Year Level: <input type="text" name="year"><br><br>

    <button name="save">Save</button>
</form>