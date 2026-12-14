<?php

class Pembayaran{

    public function prosesPembayaran($jumlah){

        return "Pembayaran berhasil sebesar Rp "
        . number_format($jumlah,0,",",".");

    }

}