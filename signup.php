<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>signup form</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.error-space{
min-height:20px;
display:block;
}
</style>

</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="col-md-5">

<form action="validation.php" method="POST" class="form card p-4 bg-dark shadow">

<h2 class="text-center text-white mb-4">SIGN UP</h2>

<div class="mb-3">
<label class="form-label text-white">Name :</label>
<input type="text" name="name" class="name form-control" placeholder="Enter your name">

<span class="nameErr text-danger error-space">
<?= isset($_SESSION['nameErr']) ? $_SESSION['nameErr'] : "" ?>
</span>
</div>

<div class="mb-3">
<label class="form-label text-white">Email :</label>
<input type="text" name="email" class="email form-control" placeholder="Enter your email">

<span class="emailErr text-danger error-space">
<?= isset($_SESSION['emailErr']) ? $_SESSION['emailErr'] : "" ?>
</span>
</div>

<div class="mb-3">
<label class="form-label text-white">Phone :</label>
<input type="text" name="phone" class="phone form-control" placeholder="Enter your phone">

<span class="phoneErr text-danger error-space">
<?= isset($_SESSION['phoneErr']) ? $_SESSION['phoneErr'] : "" ?>
</span>
</div>

<div class="mb-3">
<label class="form-label text-white">Password :</label>
<input type="password" name="pass" class="pass form-control" placeholder="Enter password">

<span class="passErr text-danger error-space">
<?= isset($_SESSION['passErr']) ? $_SESSION['passErr'] : "" ?>
</span>
</div>

<div class="mb-3">
<label class="form-label text-white">Confirm Pass :</label>
<input type="password" name="confirm" class="confirm form-control" placeholder="Confirm password">

<span class="confirmErr text-danger error-space">
<?= isset($_SESSION['confirmErr']) ? $_SESSION['confirmErr'] : "" ?>
</span>
</div>
<span class="text-center text-white ">click here to <a href="login.php">login</a></span>
<button type="submit" class="button btn btn-success w-100">Submit</button>

</form>

</div>

<script src="validation.js"></script>

</body>
</html>

<?php
unset($_SESSION['nameErr']);
unset($_SESSION['emailErr']);
unset($_SESSION['phoneErr']);
unset($_SESSION['passErr']);
unset($_SESSION['confirmErr']);
?>