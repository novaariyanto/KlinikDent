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

    /*
    |--------------------------------------------------------------------------
    | Video Demo (/video-demo)
    |--------------------------------------------------------------------------
    |
    | Satu video per role, key-nya sama dengan 'accounts' agar tombol
    | "Coba langsung" bisa login ke akun demo yang sesuai. 'url' boleh berisi
    | link YouTube (watch, youtu.be, shorts, embed) atau file video langsung
    | (mis. /videos/demo-owner.mp4 di folder public). Selama 'url' kosong,
    | halaman menampilkan "Video segera hadir" beserta daftar alurnya.
    |
    | 'chapters' memakai detik dari awal video; sesuaikan setelah video final
    | direkam (nilai awal mengikuti naskah docs/video-demo/prompt-video-demo.md).
    | 'uploaded_at' (Y-m-d) dan 'poster' dipakai untuk schema VideoObject.
    |
    */

    'videos' => [
        'owner' => [
            'title' => 'Owner Klinik: alur pasien dan laporan klinik',
            'summary' => 'Pantau pasien dari pendaftaran, SOAP, sampai ringkasan pulang, lalu baca laporan kunjungan, pendapatan, tindakan, medis, operasional, dan laba rugi.',
            'url' => env('DEMO_VIDEO_OWNER_URL'),
            'poster' => env('DEMO_VIDEO_OWNER_POSTER'),
            'duration' => 270,
            'uploaded_at' => env('DEMO_VIDEO_OWNER_DATE'),
            'chapters' => [
                [0, 'Login sebagai owner'],
                [15, 'Dashboard owner'],
                [35, 'Pendaftaran pasien'],
                [60, 'SOAP dan tindakan'],
                [95, 'Ringkasan pulang'],
                [120, 'Pusat laporan'],
                [140, 'Laporan kunjungan'],
                [165, 'Laporan pendapatan'],
                [195, 'Tindakan dan medis'],
                [220, 'Operasional dan laba rugi'],
            ],
        ],
        'operator' => [
            'title' => 'Operator Klinik: dari pendaftaran sampai kasir',
            'summary' => 'Daftarkan pasien baru, panggil antrean, isi Subjektif dan tanda vital, serahkan obat di farmasi, terima pembayaran, lalu cetak ringkasan pulang.',
            'url' => env('DEMO_VIDEO_OPERATOR_URL'),
            'poster' => env('DEMO_VIDEO_OPERATOR_POSTER'),
            'duration' => 240,
            'uploaded_at' => env('DEMO_VIDEO_OPERATOR_DATE'),
            'chapters' => [
                [0, 'Login sebagai operator'],
                [15, 'Dashboard operasional'],
                [30, 'Pendaftaran pasien baru'],
                [75, 'Panggil pasien'],
                [95, 'SOAP: subjektif dan tanda vital'],
                [135, 'Farmasi: serahkan obat'],
                [165, 'Kasir: tagihan dan pembayaran'],
                [200, 'Ringkasan pulang'],
            ],
        ],
        'dokter' => [
            'title' => 'Dokter Gigi: SOAP, odontogram, sampai ringkasan pulang',
            'summary' => 'Periksa pasien dalam satu lembar pelayanan: SOAP dengan diagnosis ICD-10, odontogram FDI, tindakan, resep elektronik, lalu finalisasi rekam medis.',
            'url' => env('DEMO_VIDEO_DENTIST_URL'),
            'poster' => env('DEMO_VIDEO_DENTIST_POSTER'),
            'duration' => 235,
            'uploaded_at' => env('DEMO_VIDEO_DENTIST_DATE'),
            'chapters' => [
                [0, 'Login sebagai dokter gigi'],
                [15, 'Pasien hari ini'],
                [40, 'SOAP dan diagnosis ICD-10'],
                [90, 'Odontogram'],
                [125, 'Tindakan'],
                [150, 'Resep elektronik'],
                [180, 'Ringkasan pulang dan finalisasi'],
                [220, 'Laporan pribadi'],
            ],
        ],
    ],

];
