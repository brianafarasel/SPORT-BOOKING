<?php
include "../cek_login.php";
include "../koneksi.php";

$data = mysqli_query(
$koneksi,
"SELECT * FROM pelanggan ORDER BY id_pelanggan DESC"
);
?>

<!DOCTYPE html>
<html>

<head>

<title>Data Pelanggan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container mt-4">

<div class="welcome mb-4">

<h3>⚽ SPORT BOOKING</h3>

<p>
Kelola data pelanggan sistem booking lapangan olahraga
</p>

</div>

<div class="crud-card">

<h2 class="crud-title">
👤 Data Pelanggan
</h2>

<a href="../index.php" class="btn btn-secondary mb-3">
🏠 Dashboard
</a>

<a href="tambah.php" class="btn btn-success mb-3">
➕ Tambah Pelanggan
</a>

<div class="table-container">

<table class="table table-bordered table-striped">

<thead>

<tr>
<th>ID</th>
<th>Nama</th>
<th>No HP</th>
<th>Alamat</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php while($d=mysqli_fetch_array($data)){ ?>

<tr>

<td><?= $d['id_pelanggan']; ?></td>

<td><?= $d['nama']; ?></td>

<td><?= $d['no_hp']; ?></td>

<td><?= $d['alamat']; ?></td>

<td>

<a href="edit.php?id=<?= $d['id_pelanggan']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus.php?id=<?= $d['id_pelanggan']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus data?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>