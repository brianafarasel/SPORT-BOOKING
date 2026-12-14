<?php

include "../cek_login.php";
include "../koneksi.php";

if(isset($_POST['simpan'])){

    $nama  = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $tarif = $_POST['tarif'];

    mysqli_query(
        $koneksi,
        "INSERT INTO lapangan
        (
            nama_lapangan,
            jenis_lapangan,
            tarif_per_jam
        )
        VALUES
        (
            '$nama',
            '$jenis',
            '$tarif'
        )"
    );

    echo "
    <script>
        alert('Data lapangan berhasil disimpan');
        location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Lapangan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container mt-4">

<div class="welcome mb-4">

<h3>⚽ SPORT BOOKING</h3>

<p>Tambah Data Lapangan</p>

</div>

<div class="form-card">

<h2 class="form-title">
🏟 Tambah Lapangan
</h2>

<form method="POST">

<div class="mb-3">

<label class="form-label">
🏟 Nama Lapangan
</label>

<input
type="text"
name="nama"
class="form-control"
placeholder="Masukkan nama lapangan"
required>

</div>

<div class="mb-3">

<label class="form-label">
⚽ Jenis Lapangan
</label>

<select
name="jenis"
class="form-control"
required>

<option value="Futsal">Futsal</option>
<option value="Badminton">Badminton</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">
💰 Tarif per Jam
</label>

<input
type="number"
name="tarif"
class="form-control"
placeholder="Masukkan tarif"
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