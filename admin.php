<?php
session_start();
include "db.php";

if(!isset($_SESSION['user']))
{
header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
background:#f4f6f9;
}

.card{
border:none;
border-radius:12px;
}

.table{
background:white;
border-radius:10px;
overflow:hidden;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<span class="navbar-brand">📊 Student Feedback System</span>

<div>
<a class="btn btn-success me-2" href="feedback.php">Give Feedback</a>
<a class="btn btn-danger" href="logout.php">Logout</a>
</div>

</div>

</nav>

<div class="container mt-4">

<?php
$count=mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM feedback"));
?>

<div class="row mb-4">

<div class="col-md-4">

<div class="card bg-primary text-white shadow p-3">

<h5>Total Feedback</h5>
<h2><?php echo $count[0]; ?></h2>

</div>

</div>

</div>

<h4 class="mb-3">🔍 Search Feedback</h4>

<form method="GET" class="mb-4">

<input class="form-control" name="search" placeholder="Search by subject">

</form>

<h4 class="mb-3">📋 Feedback Records</h4>

<table class="table table-striped table-hover table-bordered">

<tr class="table-dark">
<th>ID</th>
<th>Name</th>
<th>Subject</th>
<th>Rating</th>
<th>Comments</th>
<th>Action</th>
</tr>

<?php

if(isset($_GET['search']))
{
$search=$_GET['search'];
$r=mysqli_query($conn,"SELECT * FROM feedback WHERE subject LIKE '%$search%'");
}
else
{
$r=mysqli_query($conn,"SELECT * FROM feedback");
}

while($row=mysqli_fetch_assoc($r))
{

echo "<tr>

<td>".$row['id']."</td>
<td>".$row['student_name']."</td>
<td>".$row['subject']."</td>
<td>".$row['rating']." ⭐</td>
<td>".$row['comments']."</td>

<td>
<a class='btn btn-danger btn-sm' href='delete.php?id=".$row['id']."' onclick='return confirm(\"Delete this feedback?\")'>Delete</a>
</td>

</tr>";

}

?>

</table>

<h4 class="mt-5 mb-3">📊 Average Rating by Subject</h4>

<div class="card p-4 shadow">
<canvas id="chart"></canvas>
</div>

</div>

<?php

$data=mysqli_query($conn,"SELECT subject, AVG(rating) as avg_rating FROM feedback GROUP BY subject");

$subjects=[];
$ratings=[];

while($row=mysqli_fetch_assoc($data))
{
$subjects[]=$row['subject'];
$ratings[]=$row['avg_rating'];
}

?>

<script>

var ctx=document.getElementById('chart');

new Chart(ctx,{

type:'bar',

data:{
labels:<?php echo json_encode($subjects); ?>,
datasets:[{
label:'Average Rating',
data:<?php echo json_encode($ratings); ?>,
backgroundColor:'#0d6efd'
}]
},

options:{
scales:{
y:{
beginAtZero:true,
max:5
}
}
}

});

</script>

</body>
</html>