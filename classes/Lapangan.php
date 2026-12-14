<?php

class Lapangan{

    protected $tarif;

    public function __construct($tarif){
        $this->tarif = $tarif;
    }

    public function hitungTarif($jam){
        return 0;
    }
}