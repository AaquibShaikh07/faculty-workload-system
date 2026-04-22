<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<div class="card">
<h2>Allocate Lecture</h2>
<form method="post">
<input name="fid" placeholder="Faculty ID"><br>
<input name="sid" placeholder="Subject ID"><br>
<input name="hours" placeholder="Hours"><br>
<button name="submit">Allocate</button>
</form>
</div>
</div>
</body>
</html>

<?php
if(isset($_POST['submit'])){
$conn->query("INSERT INTO lecture_allocation (faculty_id,subject_id,lecture_hours)
VALUES ('$_POST[fid]','$_POST[sid]','$_POST[hours]')");
echo "<script>alert('Allocated');</script>";
}
?>
