<?php

include "../koneksi.php";

if(isset($_POST['register'])){

$nama = $_POST['nama'];
$username = $_POST['username'];

$password = password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

mysqli_query($koneksi,"
INSERT INTO users
VALUES(
NULL,
'$nama',
'$username',
'$password'
)
");

header("Location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card">

<div class="card-header">
Register
</div>

<div class="card-body">

<form method="POST">

<input
type="text"
name="nama"
placeholder="Nama"
class="form-control mb-3"
required>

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
name="register"
class="btn btn-success w-100">

Daftar

</button>

</form>

<hr>

<a href="login.php">
Sudah punya akun?
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>