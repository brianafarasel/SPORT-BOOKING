<?php

include "../cek_login.php";
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_fetch_array(
    mysqli_query(
        $koneksi,
        "SELECT * FROM pelanggan
        WHERE id_pelanggan='$id'"
    )
);

if(isset($_POST['update'])){

    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];

    mysqli_query(
        $koneksi,
        "UPDATE pelanggan SET
        nama='$nama',
        no_hp='$no_hp',
        alamat='$alamat'
        WHERE id_pelanggan='$id'"
    );

    echo "
    <script>
        alert('Data berhasil diupdate');
        location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Pelanggan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container mt-4">

    <div class="welcome mb-4">

        <h3>⚽ SPORT BOOKING</h3>

        <p>Edit Data Pelanggan</p>

    </div>

    <div class="form-card">

        <h2 class="form-title">
            ✏️ Edit Pelanggan
        </h2>

        <form method="POST">

            <div class="mb-3">

                <label>Nama Pelanggan</label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    value="<?= $data['nama']; ?>"
                    required>

            </div>

            <div class="mb-3">

                <label>No HP</label>

                <input
                    type="text"
                    name="no_hp"
                    class="form-control"
                    value="<?= $data['no_hp']; ?>"
                    required>

            </div>

            <div class="mb-3">

                <label>Alamat</label>

                <textarea
                    name="alamat"
                    class="form-control"
                    required><?= $data['alamat']; ?></textarea>

            </div>

            <button
                type="submit"
                name="update"
                class="btn btn-success">

                💾 Update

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