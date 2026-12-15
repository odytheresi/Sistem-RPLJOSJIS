<?php

return [
    'max_login_gagal' => 5,     // NFR-01: batas login gagal
    'kunci_menit' => 2,    // lama akun terkunci setelah 5x gagal
    'timeout_menit' => 2,    // NFR-01.2: logout otomatis 15 menit
    'max_harga_per_kwh' => 100000, // batas atas tarif per kWh (Rp)
];
