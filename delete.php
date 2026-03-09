<?php
session_start();
include "db.php";

$id = $_GET['id'];

$sql = "DELETE FROM todo WHERE id='$id'";

$result =  mysqli_query($conn,$sql);

if($result){
    $_SESSION['alert']="data deleted succesfully .";
    header("Location: todo.php");

}

header("Location: todo.php");

?>