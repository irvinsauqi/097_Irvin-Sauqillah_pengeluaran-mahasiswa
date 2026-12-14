<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Mengubah angka 15000 menjadi "Rp15.000".
if (!function_exists('rupiah')) {
    function rupiah($angka) {
        return 'Rp' . number_format((float) $angka, 0, ',', '.');
    }
}