<?php

include "../cek_login.php";
include "../koneksi.php";

$id = $_GET['id'];

mysqli_query(
$koneksi,
"DELETE FROM reservasi
WHERE id_reservasi='$id'"
);

header("Location:index.php");
exit;
?>