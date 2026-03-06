<?php
session_start();
require 'db.php';

$subject_id = (int)$_GET['subject_id'];

if(isset($_POST['save'])){
    $name = $_POST['name'];
    $type = $_POST['type'];
    $total = $_POST['total'];

    $conn->query("INSERT INTO activities(subject_id,name,type,total)
                  VALUES($subject_id,'$name','$type',$total)");

    header("Location: overview.php?subject_id=".$subject_id);
}
?>

<h2>Add Activity</h2>

<form method="POST">
Name: <input type="text" name="name"><br><br>

Type:
<select name="type">
    <option value="quiz">Quiz</option>
    <option value="assign">Assignment</option>
    <option value="exam">Exam</option>
</select><br><br>

Total Score: <input type="number" name="total"><br><br>

<button name="save">Save</button>
</form>