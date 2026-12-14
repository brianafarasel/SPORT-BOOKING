<?php

include "../cek_login.php";
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_array(
mysqli_query(
$koneksi,
"SELECT * FROM reservasi
WHERE id_reservasi='$id'"
)
);

if(isset($_POST['update'])){

mysqli_query($koneksi,"
UPDATE reservasi SET

id_pelanggan='$_POST[id_pelanggan]',
id_lapangan='$_POST[id_lapangan]',
tanggal='$_POST[tanggal]',
jam_mulai='$_POST[jam]',
durasi='$_POST[durasi]'

WHERE id_reservasi='$id'
");

header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Reservasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container mt-4">

<h2>Edit Reservasi</h2>

<form method="POST">

<label>Pelanggan</label>

<select
name="id_pelanggan"
class="form-control mb-3">

<?php

$pelanggan = mysqli_query(
$koneksi,
"SELECT * FROM pelanggan"
);

while($p=mysqli_fetch_array($pelanggan)){
?>

<option
value="<?= $p['id_pelanggan']; ?>"
<?= $data['id_pelanggan']==$p['id_pelanggan'] ? "selected" : ""; ?>>

<?= $p['nama']; ?>

</option>

<?php } ?>

</select>

<label>Lapangan</label>

<select
name="id_lapangan"
class="form-control mb-3">

<?php

$lapangan = mysqli_query(
$koneksi,
"SELECT * FROM lapangan"
);

while($l=mysqli_fetch_array($lapangan)){
?>

<option
value="<?= $l['id_lapangan']; ?>"
<?= $data['id_lapangan']==$l['id_lapangan'] ? "selected" : ""; ?>>

<?= $l['nama_lapangan']; ?>

</option>

<?php } ?>

</select>

<input
type="date"
name="tanggal"
class="form-control mb-3"
value="<?= $data['tanggal']; ?>">

<input
type="time"
name="jam"
class="form-control mb-3"
value="<?= $data['jam_mulai']; ?>">

<input
type="number"
name="durasi"
class="form-control mb-3"
value="<?= $data['durasi']; ?>">

<button
name="update"
class="btn btn-success">

Update

</button>

</form>

</div>

</body>
</html>