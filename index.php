<?php include('thesis_db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Performance Assessment</title>

    <link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">
    <h2>Working Student Assessment</h2>

    <form id="assessmentForm" action="process.php" method="POST">

        <label>Full Name:</label>
        <input type="text" name="student_name" id="name" required>

        <label>Year Level:</label>
        <select name="year_level">
            <option>First Year</option>
            <option>Second Year</option>
            <option>Third Year</option> Year</option>
        </select>

        <label>Work Type:</label>
        <seleFull-time</option>
        </select>

        <hr>
        <p><strong>Rate the following (1-5):</strong></p>

        <label>Time Management:</label>
        <input type="number" name="time_mgmt" min="1" max="5" required>

        <label>Financial Stress:</label>
        <input type="number" name="fin_stress" min="1" max="5" required>

        <label>Job Demand:</label>
        <input type="number" name="job_demand" min="1" max="5" required>

        <label>Date Submitted:</label>
        <input type="date" name="date_submitted" required>

        <button type="submit" name="save" class="btn">Submit</button>
    </form>

    <a href="export.php" class="btn-export">Export to CSV</a>
</div>

<script src="script.js"></script>
</body>
</html>