<?php

include "../cek_login.php";
include "../koneksi.php";

if(isset($_POST['simpan'])){

    mysqli_query(
        $koneksi,
        "INSERT INTO reservasi
        (
            id_pelanggan,
            id_lapangan,
            tanggal,
            jam_mulai,
            durasi
        )
        VALUES
        (
            '$_POST[id_pelanggan]',
            '$_POST[id_lapangan]',
            '$_POST[tanggal]',
            '$_POST[jam]',
            '$_POST[durasi]'
        )"
    );

    echo "
    <script>
        alert('Data reservasi berhasil disimpan');
        location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Reservasi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container mt-4">

<div class="welcome mb-4">

<h3>⚽ SPORT BOOKING</h3>

<p>Tambah Data Reservasi</p>

</div>

<div class="form-card">

<h2 class="form-title">
📅 Tambah Reservasi
</h2>

<form method="POST">

<div class="mb-3">

<label class="form-label">
👤 Pelanggan
</label>

<select
name="id_pelanggan"
class="form-control"
required>

<?php

$pelanggan = mysqli_query(
$koneksi,
"SELECT * FROM pelanggan"
);

while($p=mysqli_fetch_array($pelanggan)){
?>

<option value="<?= $p['id_pelanggan']; ?>">
<?= $p['nama']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">
🏟 Lapangan
</label>

<select
name="id_lapangan"
class="form-control"
required>

<?php

$lapangan = mysqli_query(
$koneksi,
"SELECT * FROM lapangan"
);

while($l=mysqli_fetch_array($lapangan)){
?>

<option value="<?= $l['id_lapangan']; ?>">
<?= $l['nama_lapangan']; ?>
</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">
📅 Tanggal Main
</label>

<input
type="date"
name="tanggal"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
⏰ Jam Mulai
</label>

<input
type="time"
name="jam"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
⌛ Durasi (Jam)
</label>

<input
type="number"
name="durasi"
class="form-control"
placeholder="Masukkan durasi"
required>

</div>

<button
type="submit"
name="simpan"
class="btn btn-success">

💾 Simpan

</button>

<a
href="index.php"
class="btn btn-secondary">

↩ Kembali

</a>

</form>

</div>

</div>

</body>
</html>