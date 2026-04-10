<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('thesis_db.php');

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=data.csv");

$output = fopen("php://output", "w");

fputcsv($output, ['Name','Year','Work','Time','Stress','Demand','Date']);

$result = $conn->query("SELECT * FROM assessments");

while($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
?>