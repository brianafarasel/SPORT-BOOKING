<?php

require_once "Lapangan.php";

class LapanganFutsal extends Lapangan{

    public function hitungTarif($jam){
        return $this->tarif * $jam;
    }

}