<?php
session_start();
require 'db.php';

if(!isset($_SESSION['teacher_id'])){
    header("Location: login.php");
    exit();
}

$subject_id = $_GET['subject_id'];

// Fetch students
$students = $conn->query("SELECT * FROM students");

// Fetch activities per subject
$activities = $conn->query("SELECT * FROM activities WHERE subject_id=$subject_id");

// Fetch attendance per student
$attendance_data = [];
$att_res = $conn->query("SELECT * FROM attendance WHERE subject_id=$subject_id");
while($a = $att_res->fetch_assoc()){
    $attendance_data[$a['student_id']] = $a;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Grades</title>
</head>
<body>
<h2>Subject Grades</h2>

<table border="1">
<tr>
<th>Student</th>
<?php while($act = $activities->fetch_assoc()){ ?>
    <th><?php echo $act['name']; ?> (<?php echo $act['type']; ?>)</th>
<?php } ?>
<th>Attendance</th>
<th>Final Grade</th>
</tr>

<?php 
$activities->data_seek(0); // reset pointer
while($stu = $students->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$stu['name']."</td>";

    $total_quiz = $total_quiz_score = 0;
    $total_assign = $total_assign_score = 0;
    $exam_score = $exam_total = 0;

    $activities->data_seek(0);
    while($act = $activities->fetch_assoc()){
        $score_res = $conn->query("SELECT score FROM scores WHERE student_id=".$stu['id']." AND activity_id=".$act['id']);
        $score_row = $score_res->fetch_assoc();
        $score = $score_row ? $score_row['score'] : 0;
        echo "<td>".$score." / ".$act['total']."</td>";

        // Accumulate scores
        if($act['type'] == 'quiz'){
            $total_quiz_score += $score;
            $total_quiz += $act['total'];
        } elseif($act['type'] == 'assign'){
            $total_assign_score += $score;
            $total_assign += $act['total'];
        } elseif($act['type'] == 'exam'){
            $exam_score += $score;
            $exam_total += $act['total'];
        }
    }

    // Attendance
    $att = isset($attendance_data[$stu['id']]) ? $attendance_data[$stu['id']] : ['present'=>0,'total_days'=>0];
    $att_percent = $att['total_days'] ? ($att['present']/$att['total_days'])*100 : 0;
    echo "<td>".$att['present']." / ".$att['total_days']."</td>";

    // Compute percentages
    $quiz_percent = $total_quiz ? ($total_quiz_score/$total_quiz)*100 : 0;
    $assign_percent = $total_assign ? ($total_assign_score/$total_assign)*100 : 0;
    $exam_percent = $exam_total ? ($exam_score/$exam_total)*100 : 0;

    // Weights
    $final_grade = ($quiz_percent*0.3) + ($assign_percent*0.2) + ($exam_percent*0.4) + ($att_percent*0.1);

    echo "<td>".number_format($final_grade,2)."</td>";

    echo "</tr>";
}
?>
</table>
</body>
</html>