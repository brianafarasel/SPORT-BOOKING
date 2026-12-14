<?php

require_once "Lapangan.php";

class LapanganBadminton extends Lapangan{

    public function hitungTarif($jam){
        return $this->tarif * $jam;
    }

}