<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<div class="card">
<h2>Add Subject</h2>
<form method="post">
<input name="name" placeholder="Subject"><br>
<input name="sem" placeholder="Semester"><br>
<button name="submit">Save</button>
</form>
</div>
</div>
</body>
</html>

<?php
if(isset($_POST['submit'])){
$conn->query("INSERT INTO subject (subject_name,semester)
VALUES ('$_POST[name]','$_POST[sem]')");
echo "<script>alert('Added');</script>";
}
?>
