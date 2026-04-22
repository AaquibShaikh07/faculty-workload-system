<?php
include "db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>📄 Faculty Workload Data</h1>

    <div class="card">
        <h2>👨‍🏫 Faculty List</h2>

        <?php
        $result = $conn->query("SELECT * FROM faculty");

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "ID: " . $row['faculty_id'] .
                     " | Name: " . $row['faculty_name'] .
                     " | Dept: " . $row['department'] .
                     " | Email: " . $row['email'] . "<br><br>";
            }
        } else {
            echo "No faculty found";
        }
        ?>
    </div>

    <div class="card">
        <h2>📘 Subject List</h2>

        <?php
        $result = $conn->query("SELECT * FROM subject");

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "ID: " . $row['subject_id'] .
                     " | Name: " . $row['subject_name'] .
                     " | Sem: " . $row['semester'] . "<br><br>";
            }
        } else {
            echo "No subjects found";
        }
        ?>
    </div>

    <div class="card">
        <h2>📊 Lecture Allocation</h2>

        <?php
        $result = $conn->query("SELECT * FROM lecture_allocation");

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "Faculty ID: " . $row['faculty_id'] .
                     " | Subject ID: " . $row['subject_id'] .
                     " | Hours: " . $row['lecture_hours'] . "<br><br>";
            }
        } else {
            echo "No allocations found";
        }
        ?>
    </div>

    <a class="btn" href="index.php">⬅ Back</a>
</div>

</body>
</html>
