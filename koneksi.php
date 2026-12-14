<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "booking_lapangan"
);

if(!$koneksi){
    die("Koneksi gagal");
}
?>