<?php
session_start();
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$pass = $_POST['pass'];
$confirm = $_POST['confirm'];




$isvalid = true;

if(empty($name)){
    $_SESSION['nameErr'] = "Name required";
    $isvalid = false;
}

if(empty($email)){
    $_SESSION['emailErr'] = "Email required";
    $isvalid = false;
}

if(empty($phone)){
    $_SESSION['phoneErr'] = "Phone required";
    $isvalid = false;
}

if(empty($pass)){
    $_SESSION['passErr'] = "Password required";
    $isvalid = false;
}

if($pass != $confirm){
    $_SESSION['confirmErr'] = "Password not match";
    $isvalid = false;
}

if(!$isvalid){
    header("Location: signup.php");
    exit();
}

$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){
    $_SESSION['emailErr'] = "User already exists";
    header("Location: signup.php");
    exit();
}

$hash = password_hash($pass,PASSWORD_DEFAULT);

$insert = "INSERT INTO users(name,email,phone,password)
VALUES('$name','$email','$phone','$hash')";

mysqli_query($conn,$insert);

header("Location: login.php"); 
exit();
?>