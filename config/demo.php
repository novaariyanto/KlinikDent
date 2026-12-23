<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Login Demo (Uji Coba)
    |--------------------------------------------------------------------------
    |
    | Menampilkan tombol "masuk sebagai ..." di halaman login dan landing page
    | agar calon pengguna bisa langsung mencoba aplikasi dengan akun demo.
    | Akun harus sudah ada (lihat UserSeeder) dan berstatus aktif; akun yang
    | tidak ditemukan otomatis disembunyikan. Matikan di produksi dengan
    | DEMO_LOGIN_ENABLED=false bila tidak ingin membuka akses demo.
    |
    */

    'enabled' => (bool) env('DEMO_LOGIN_ENABLED', true),

    'accounts' => [
        'owner' => [
            'email' => env('DEMO_OWNER_EMAIL', 'owner@klinikdent.test'),
            'label' => 'Owner Klinik',
            'icon' => 'bx-briefcase-alt-2',
            'description' => 'Laporan klinik, keuangan, cabang, pengguna, dan konfigurasi.',
        ],
        'operator' => [
            'email' => env('DEMO_OPERATOR_EMAIL', 'ops@klinikdent.test'),
            'label' => 'Operator Klinik',
            'icon' => 'bx-desktop',
            'description' => 'Pendaftaran pasien, antrean, farmasi, dan kasir.',
        ],
        'dokter' => [
            'email' => env('DEMO_DENTIST_EMAIL', 'dentist@klinikdent.test'),
            'label' => 'Dokter Gigi',
            'icon' => 'bx-plus-medical',
            'description' => 'Antrean pasien, rekam medis, odontogram, SOAP, dan resep.',
        ],
    ],

];
