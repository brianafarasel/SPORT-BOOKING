<?php

include "../cek_login.php";
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_array(
mysqli_query(
$koneksi,
"SELECT * FROM pembayaran
WHERE id_pembayaran='$id'"
)
);

if(isset($_POST['update'])){

mysqli_query($koneksi,"
UPDATE pembayaran SET

metode='$_POST[metode]',
total_bayar='$_POST[total]',
status='$_POST[status]'

WHERE id_pembayaran='$id'
");

header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Pembayaran</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container mt-4">

<h2>Edit Pembayaran</h2>

<form method="POST">

<input
type="number"
name="total"
class="form-control mb-3"
value="<?= $data['total_bayar']; ?>">

<select
name="metode"
class="form-control mb-3">

<option
<?= $data['metode']=="Transfer"?"selected":"" ?>>
Transfer
</option>

<option
<?= $data['metode']=="Cash"?"selected":"" ?>>
Cash
</option>

<option
<?= $data['metode']=="E-Wallet"?"selected":"" ?>>
E-Wallet
</option>

</select>

<select
name="status"
class="form-control mb-3">

<option
<?= $data['status']=="Lunas"?"selected":"" ?>>
Lunas
</option>

<option
<?= $data['status']=="Belum Lunas"?"selected":"" ?>>
Belum Lunas
</option>

</select>

<button
name="update"
class="btn btn-success">

Update

</button>

</form>

</div>

</body>
</html>