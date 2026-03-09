<?php

session_start();
include "db.php";

$user_id = $_SESSION['user_id'];

$title = $_POST['title'];
$description = $_POST['description'];
$due_date = $_POST['due_date'];

$status = "pending";

$sql = "INSERT INTO todo(user_id,title,description,due_date,status)
VALUES('$user_id','$title','$description','$due_date','$status')";

$request = mysqli_query($conn,$sql);
if($request){
    $_SESSION['alert'] = 'task submitted successfuly';
    header("Location: todo.php");
}

header("Location: todo.php");


?>