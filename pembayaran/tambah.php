<?php

include "../cek_login.php";
include "../koneksi.php";

if(isset($_POST['simpan'])){

    mysqli_query(
        $koneksi,
        "INSERT INTO pembayaran
        (
            id_reservasi,
            metode,
            status,
            total_bayar
        )
        VALUES
        (
            '$_POST[id_reservasi]',
            '$_POST[metode]',
            '$_POST[status]',
            '$_POST[total]'
        )"
    );

    echo "
    <script>
        alert('Data pembayaran berhasil disimpan');
        location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Pembayaran</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/style.css">

</head>

<body>

<div class="container mt-4">

    <div class="welcome mb-4">

        <h3>⚽ SPORT BOOKING</h3>

        <p>Tambah Data Pembayaran</p>

    </div>

    <div class="form-card">

        <h2 class="form-title">
            💳 Tambah Pembayaran
        </h2>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    📅 Reservasi
                </label>

                <select
                    name="id_reservasi"
                    class="form-control"
                    required>

                    <?php

                    $reservasi = mysqli_query(
                        $koneksi,
                        "SELECT r.id_reservasi, p.nama
                        FROM reservasi r
                        JOIN pelanggan p
                        ON r.id_pelanggan = p.id_pelanggan"
                    );

                    while($r = mysqli_fetch_array($reservasi)){
                    ?>

                   <option value="<?= $r['id_reservasi']; ?>">
                    TEST RESERVASI <?= $r['id_reservasi']; ?>
                    </option>

                    <?php } ?>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    💰 Total Bayar
                </label>

                <input
                    type="number"
                    name="total"
                    class="form-control"
                    placeholder="Masukkan total pembayaran"
                    required>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    💳 Metode Pembayaran
                </label>

                <select
                    name="metode"
                    class="form-control">

                    <option value="Transfer">
                        Transfer
                    </option>

                    <option value="Cash">
                        Cash
                    </option>

                    <option value="E-Wallet">
                        E-Wallet
                    </option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    📌 Status Pembayaran
                </label>

                <select
                    name="status"
                    class="form-control">

                    <option value="Lunas">
                        Lunas
                    </option>

                    <option value="Belum Lunas">
                        Belum Lunas
                    </option>

                </select>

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