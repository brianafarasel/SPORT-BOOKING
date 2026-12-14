<?php
include "../cek_login.php";
include "../koneksi.php";

if(isset($_POST['simpan'])){

    $nama   = $_POST['nama'];
    $no_hp  = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    mysqli_query(
        $koneksi,
        "INSERT INTO pelanggan(nama,no_hp,alamat)
        VALUES('$nama','$no_hp','$alamat')"
    );

    echo "
    <script>
        alert('Data berhasil disimpan');
        window.location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Pelanggan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container mt-4">

    <div class="welcome mb-4">

        <h3>⚽ SPORT BOOKING</h3>

        <p>Tambah Data Pelanggan</p>

    </div>

    <div class="form-card">

        <h2 class="form-title">
            👤 Tambah Pelanggan
        </h2>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    👤 Nama Pelanggan
                </label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    placeholder="Masukkan nama pelanggan"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    📱 No HP
                </label>

                <input
                    type="text"
                    name="no_hp"
                    class="form-control"
                    placeholder="Masukkan nomor HP"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    📍 Alamat
                </label>

                <textarea
                    name="alamat"
                    class="form-control"
                    rows="4"
                    placeholder="Masukkan alamat pelanggan"
                    required></textarea>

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