<?php
include('thesis_db.php');

if (isset($_POST['save'])) {

    $name = $_POST['student_name'];
    $year = $_POST['year_level'];
    $work = $_POST['work_type'];
    $tm = $_POST['time_mgmt'];
    $fs = $_POST['fin_stress'];
    $jd = $_POST['job_demand'];
    $date = $_POST['date_submitted'];

    $sql = "INSERT INTO assessments 
            (student_name, year_level, work_type, time_mgmt, fin_stress, job_demand, date_submitted)
            VALUES ('$name','$year','$work','$tm','$fs','$jd','$date')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Saved Successfully'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>