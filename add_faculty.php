<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<div class="card">
<h2>Add Faculty</h2>
<form method="post">
<input name="name" placeholder="Name"><br>
<input name="dept" placeholder="Department"><br>
<input name="email" placeholder="Email"><br>
<button name="submit">Save</button>
</form>
</div>
</div>
</body>
</html>

<?php
if(isset($_POST['submit'])){
$conn->query("INSERT INTO faculty (faculty_name,department,email)
VALUES ('$_POST[name]','$_POST[dept]','$_POST[email]')");
echo "<script>alert('Added');</script>";
}
?>
