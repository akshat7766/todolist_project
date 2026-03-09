<?php

session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['pass'];

$sql = "SELECT * FROM users WHERE name='$username'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) == 1){

$row = mysqli_fetch_assoc($result);

if(password_verify($password,$row['password'])){

$_SESSION['user_id'] = $row['id'];
$_SESSION['username'] = $row['name'];

header("Location: todo.php");
exit();

}else{

$_SESSION['passwordErr'] = "wrong password";
header("Location: login.php");
exit();

}

}else{

$_SESSION['usernameErr'] = "User not found";
header("Location: login.php");
exit();

}

?>