<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$sql = "SELECT * FROM todo WHERE user_id='$user_id' ORDER BY id DESC";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Todo App</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
   .alert{
   font-size:1.2rem;
    color:green;
   }

   .update{
    font-size:1.2rem;
    color:green;

   }

   

</style>
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark">

<div class="container">

<span class="navbar-brand">
Todolist app
</span>

<span class="text-white">
Welcome <?php echo $_SESSION['username'] ?>
</span>

<a href="logout.php" class="btn btn-danger">
Logout
</a>

</div>

</nav>


<div class="container mt-5">
    
    <div class="alert"><?php echo isset($_SESSION['alert']) ? $_SESSION['alert'] : ""; unset($_SESSION['alert']);  ?></div>

<h4>Add New Task</h4>

<form action="addtask.php" method="POST" class="row g-2 mb-4">

<div class="col-md-3">
<input type="text" name="title" class="form-control" placeholder="Title" required>
</div>

<div class="col-md-3">
<input type="text" name="description" class="form-control" placeholder="Description">
</div>

<div class="col-md-3">
<input type="date" name="due_date" class="form-control" required>
</div>

<div class="col-md-3">
<button type="submit" class="btn btn-primary w-100">
Add Task
</button>
</div>

</form>

<h4>Your Tasks</h4>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>Title</th>
<th>Description</th>
<th>Due Date</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['description']; ?></td>

<td><?php echo $row['due_date']; ?></td>

<td>

<?php if($row['status']=="pending"){ ?>

<span class="badge bg-danger">
Pending
</span>

<a href="status.php?id=<?php echo $row['id']; ?>" 
class="btn btn-success btn-sm ms-2">
Done
</a>

<?php } else { ?>

<span class="badge bg-success">
Completed
</span>

<?php } ?>

</td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>" 
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete.php?id=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm">
Delete
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>