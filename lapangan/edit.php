<?php

include "../cek_login.php";
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_array(
mysqli_query(
$koneksi,
"SELECT * FROM lapangan
WHERE id_lapangan='$id'"
)
);

if(isset($_POST['update'])){

mysqli_query(
$koneksi,
"UPDATE lapangan SET

nama_lapangan='$_POST[nama]',
jenis_lapangan='$_POST[jenis]',
tarif_per_jam='$_POST[tarif]'

WHERE id_lapangan='$id'
"
);

header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Lapangan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container mt-4">

<h2>Edit Lapangan</h2>

<form method="POST">

<div class="mb-3">

<label>Nama Lapangan</label>

<input
type="text"
name="nama"
class="form-control"
value="<?= $data['nama_lapangan']; ?>">

</div>

<div class="mb-3">

<label>Jenis Lapangan</label>

<select
name="jenis"
class="form-control">

<option
<?= $data['jenis_lapangan']=="Futsal" ? "selected" : ""; ?>>
Futsal
</option>

<option
<?= $data['jenis_lapangan']=="Badminton" ? "selected" : ""; ?>>
Badminton
</option>

</select>

</div>

<div class="mb-3">

<label>Tarif per Jam</label>

<input
type="number"
name="tarif"
class="form-control"
value="<?= $data['tarif_per_jam']; ?>">

</div>

<button
name="update"
class="btn btn-success">

Update

</button>

<a href="index.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</body>
</html>