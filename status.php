<?php

include "db.php";

$id = $_GET['id'];

$sql = "UPDATE todo SET status='completed' WHERE id='$id'";

mysqli_query($conn,$sql);
header("Location: todo.php");

?>