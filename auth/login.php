<?php

session_start();

include "../koneksi.php";

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query(
$koneksi,
"SELECT * FROM users
WHERE username='$username'"
);

$user = mysqli_fetch_assoc($query);

if($user && password_verify(
$password,
$user['password']
)){

$_SESSION['login']=true;
$_SESSION['nama']=$user['nama'];

header("Location:../index.php");

}else{

$error = "Username atau password salah";

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card">

<div class="card-header">
Login
</div>

<div class="card-body">

<?php if(isset($error)){ ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php } ?>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
class="form-control mb-3"
required>

<input
type="password"
name="password"
placeholder="Password"
class="form-control mb-3"
required>

<button
name="login"
class="btn btn-primary w-100">

Login

</button>

</form>

<hr>

<a href="register.php">
Belum punya akun?
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>