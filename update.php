<?php
session_start();
include "db.php";

$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$due_date = $_POST['due_date'];

$sql = "UPDATE todo SET title='$title', description='$description', due_date='$due_date' WHERE id='$id'";

$request = mysqli_query($conn,$sql);


if($request){
        $_SESSION['alert'] = 'form updated succesfully';
        print_r($_SESSION);
    header("Location: todo.php");
}

header("Location: todo.php");

?>