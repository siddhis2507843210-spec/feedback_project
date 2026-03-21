<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>

<title>Student Feedback</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
background:#eef2ff;
}
</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand">Student Feedback System</a>
</div>
</nav>

<div class="container mt-5">

<div class="card shadow p-4">

<h3 class="mb-4">Give Feedback</h3>

<form method="post">

<input class="form-control mb-3" type="text" name="name" placeholder="Student Name" required>

<select class="form-control mb-3" name="subject">

<option>DBMS</option>
<option>Operating System</option>
<option>Computer Networks</option>
<option>Web Technology</option>

</select>

<select class="form-control mb-3" name="rating">

<option value="1">1 ⭐</option>
<option value="2">2 ⭐</option>
<option value="3">3 ⭐</option>
<option value="4">4 ⭐</option>
<option value="5">5 ⭐</option>

</select>

<textarea class="form-control mb-3" name="comments" placeholder="Comments"></textarea>

<button class="btn btn-success w-100" name="submit">Submit Feedback</button>

</form>

</div>

</div>

<?php

if(isset($_POST['submit']))
{
mysqli_query($conn,"INSERT INTO feedback VALUES(NULL,
'$_POST[name]',
'$_POST[subject]',
'$_POST[rating]',
'$_POST[comments]')");
echo "<script>alert('Feedback Submitted');</script>";
}

?>

</body>
</html>