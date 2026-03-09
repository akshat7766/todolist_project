<?php

include "db.php";

$id = $_GET['id'];

$sql = "SELECT * FROM todo WHERE id='$id'";
$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Task</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h3>Edit Task</h3>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<div class="mb-3">
<input type="text" name="title" class="form-control" value="<?php echo $row['title']; ?>">
</div>

<div class="mb-3">
<input type="text" name="description" class="form-control" value="<?php echo $row['description']; ?>">
</div>

<div class="mb-3">
<input type="date" name="due_date" class="form-control" value="<?php echo $row['due_date']; ?>">
</div>

<button class="btn btn-primary">Update Task</button>

</form>

</div>

</body>
</html>