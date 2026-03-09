<?php
session_start();

if(isset($_SESSION['user_id'])){
header("Location: todo.php");
exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.error-space{
min-height:20px;
display:block;
}
</style>

</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="col-md-4">

<form action="loginbackend.php" method="POST" class="form card p-4 bg-dark  shadow">

<h1 class="text-center mb-4 text-white">LOGIN</h1>

<div class="mb-3">
<label class="form-label text-white">User name :</label>
<input type="text" name="username" class="username form-control" placeholder="Enter username">

<span class="usernameErr text-danger error-space">
<?= isset($_SESSION['usernameErr']) ? $_SESSION['usernameErr'] : "" ?>
</span>

<?php unset($_SESSION['usernameErr']); ?>
</div>

<div class="mb-3">
<label class="form-label text-white">Password :</label>
<input type="password" name="pass" class="pass form-control" placeholder="Enter password">

<span class="passwordErr text-danger error-space">
<?= isset($_SESSION['passwordErr']) ? $_SESSION['passwordErr'] : "" ?>
</span>

<?php unset($_SESSION['passwordErr']); ?>
</div>
<span class="text-center text-white ">click here to <a href="signup.php">signup</a></span>

<button type="submit" class="btn btn-primary w-100">Login</button>

</form>

</div>

<script src="login.js"></script>

</body>
</html>