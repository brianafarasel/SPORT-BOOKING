<?php


include "cek_login.php";
include "koneksi.php";

$pelanggan = mysqli_num_rows(
mysqli_query($koneksi,"SELECT * FROM pelanggan")
);

$lapangan = mysqli_num_rows(
mysqli_query($koneksi,"SELECT * FROM lapangan")
);

$reservasi = mysqli_num_rows(
mysqli_query($koneksi,"SELECT * FROM reservasi")
);

$pembayaran = mysqli_num_rows(
mysqli_query($koneksi,"SELECT * FROM pembayaran")
);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<title>
Sistem Booking Lapangan
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="assets/style.css">

</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 sidebar">

<div class="logo">
⚽ SPORT BOOKING
</div>

<a href="index.php">🏠 Dashboard</a>

<a href="pelanggan/index.php">
👤 Pelanggan
</a>

<a href="lapangan/index.php">
🏟️ Lapangan
</a>

<a href="reservasi/index.php">
📅 Reservasi
</a>

<a href="pembayaran/index.php">
💳 Pembayaran
</a>

<a href="auth/logout.php"
class="btn btn-danger m-3">
Logout
</a>

</div>

<div class="col-md-10 content">

<br>

<div class="card">

<div class="card-body">

<div class="welcome">

<h2>
⚽ Selamat Datang,
<?= $_SESSION['nama'] ?? 'Admin'; ?>
</h2>

<p>

Kelola pemesanan lapangan futsal dan badminton
secara profesional melalui dashboard Sport Booking.

</p>

</div>
</div>

</div>

</div>

</div>

</div>

</body>
</html>