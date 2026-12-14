<?php
include "../cek_login.php";
include "../koneksi.php";

$data = mysqli_query(
$koneksi,
"SELECT * FROM pembayaran ORDER BY id_pembayaran DESC"
);
?>

<!DOCTYPE html>
<html>

<head>

<title>Data Pembayaran</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container mt-4">

<div class="welcome mb-4">
<h3>💳 SPORT BOOKING</h3>
<p>Kelola transaksi pembayaran booking lapangan</p>
</div>

<div class="crud-card">

<h2 class="crud-title">
💳 Data Pembayaran
</h2>

<a href="../index.php" class="btn btn-secondary mb-3">
🏠 Dashboard
</a>

<a href="tambah.php" class="btn btn-success mb-3">
➕ Tambah Pembayaran
</a>

<div class="table-container">

<table class="table table-bordered table-striped">

<thead>
<tr>
<th>ID</th>
<th>ID Reservasi</th>
<th>Total Bayar</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while($d=mysqli_fetch_array($data)){ ?>

<tr>

<td><?= $d['id_pembayaran']; ?></td>
<td><?= $d['id_reservasi']; ?></td>
<td>Rp <?= number_format($d['total_bayar']); ?></td>
<td><?= $d['status']; ?></td>

<td>

<a href="edit.php?id=<?= $d['id_pembayaran']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus.php?id=<?= $d['id_pembayaran']; ?>"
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