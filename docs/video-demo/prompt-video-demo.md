# Prompt Video Demo KlinikDent — 3 Role

Tiga video demo yang merekam **halaman asli** aplikasi (bukan mockup):

| # | Role | Akun demo | Inti video | Durasi target |
|---|------|-----------|------------|---------------|
| 1 | Operator Klinik | `ops@klinikdent.test` | Pendaftaran → antrean → SOAP (S/O) → farmasi → kasir → ringkasan pulang | 3–4 menit |
| 2 | Dokter Gigi | `dentist@klinikdent.test` | Antrean → SOAP → odontogram → tindakan → resep → ringkasan pulang → selesaikan kunjungan | 3–4 menit |
| 3 | Owner Klinik | `owner@klinikdent.test` | Alur singkat pendaftaran → SOAP → ringkasan pulang, lalu **laporan** | 4–5 menit |

Semua login lewat tombol **"Masuk sebagai …"** di `/login` atau section **#uji-coba** di landing page. Penonton tidak perlu melihat password.

---

## Aturan umum (berlaku untuk ketiga prompt)

Tempelkan blok ini di awal setiap prompt:

```text
KONTEKS
- Aplikasi: KlinikDent, software manajemen klinik gigi (Laravel, tema Skote).
- URL dasar: {BASE_URL}  (contoh: http://127.0.0.1:8000)
- Rekam layar browser saja, resolusi 1920x1080, zoom browser 100%, tanpa bookmark bar,
  tanpa notifikasi OS. Kursor terlihat, gerakan pelan dan jelas.
- Bahasa narasi: Bahasa Indonesia, nada ramah-profesional, tempo ±140 kata/menit.
- Pakai hanya data fiktif. Pasien demo: "Siti Rahayu", perempuan, 32 tahun,
  NIK dummy 3374000000000001, HP 081200000001, keluhan "gigi geraham kanan atas
  ngilu saat minum dingin sejak 1 minggu". Diagnosis contoh: karies gigi 16.
- Jangan tampilkan password, token, atau data pasien asli. Jika muncul data asli,
  hentikan rekaman dan ganti data.
- Setiap scene: tunggu halaman selesai dimuat (tidak ada spinner) sebelum aksi;
  jeda 1–2 detik setelah tiap klik penting agar penonton bisa membaca.
- Tambahkan caption singkat (lower-third) di tiap scene sesuai kolom "Caption".
- Jika sebuah tombol/label di layar berbeda dari naskah, ikuti label di layar dan
  catat perbedaannya di akhir; jangan mengarang fitur yang tidak ada.

FORMAT OUTPUT YANG DIMINTA
1. Rekaman layar per scene (atau satu rekaman utuh dengan penanda waktu).
2. Naskah voice-over final dengan timestamp.
3. Daftar caption on-screen dengan timestamp.
4. Catatan perbedaan naskah vs. layar (jika ada).
```

### Urutan perekaman yang disarankan

Data saling bergantung, jadi rekam dengan urutan ini pada database demo yang sama:

1. **Video 1 bagian A** (operator: daftar pasien → isi S/O) — berhenti saat pasien siap diperiksa dokter.
2. **Video 2** (dokter memeriksa pasien yang sama sampai kunjungan selesai).
3. **Video 1 bagian B** (operator: farmasi → kasir → ringkasan pulang).
4. **Video 3** (owner) — boleh memakai pasien kedua ("Budi Santoso") agar alurnya utuh dalam satu video, lalu laporan.

Reset data demo sebelum sesi rekam ulang: `php artisan migrate:fresh --seed` (hanya di server demo/lokal).

---

## Prompt 1 — Operator Klinik

```text
[TEMPEL ATURAN UMUM DI SINI]

PERAN: Operator Klinik (Admin Operasional) — akun ops@klinikdent.test.
TUJUAN VIDEO: Menunjukkan bahwa satu operator bisa menangani pasien dari meja
pendaftaran, pengisian SOAP awal, farmasi, sampai kasir dan ringkasan pulang,
tanpa berpindah aplikasi.
PENONTON: Pemilik/manajer klinik gigi yang sedang memilih software.

SCENE 1 — Pembuka (0:00–0:15)
- Layar: landing page {BASE_URL}/ → scroll ke section "Coba langsung sebagai owner,
  operator, atau dokter gigi" → klik "Masuk sebagai Operator Klinik".
- Narasi: "Ini KlinikDent dari sudut pandang operator klinik: orang yang menerima
  pasien, menyiapkan pemeriksaan, menyerahkan obat, dan menerima pembayaran."
- Caption: "Login demo: Operator Klinik"

SCENE 2 — Dashboard Operasional (0:15–0:30)
- Layar: Dashboard Operasional. Sorot kartu Kunjungan hari ini, Antrean menunggu,
  Resep menunggu, Tagihan terbuka, Shift kasir, lalu menu samping
  (Pasien & Pendaftaran, Farmasi & Resep, Kasir & Pembayaran).
- Narasi: "Dashboard operasional merangkum antrean, resep, dan tagihan hari ini."
- Caption: "Dashboard Operasional"

SCENE 3 — Pendaftaran pasien baru (0:30–1:15)
- Layar: menu Pendaftaran → /registration/new.
- Aksi: "Cari pasien" ketik "Siti" (tidak ada hasil) → kosongkan lagi; form
  "Pasien Baru" sudah tampil di bawahnya (tidak ada tombol terpisah). Isi
  "Nama lengkap (sesuai KTP)", NIK dummy, tanggal lahir, jenis kelamin, telepon.
  Tunjukkan "Alamat KTP (SATUSEHAT)": provinsi → kab/kota → kecamatan →
  desa/kelurahan (dropdown bertingkat dengan pencarian), RT/RW.
- Bagian "Kunjungan": Cabang, Penjamin Kunjungan "Umum", Tanggal Kunjungan
  (otomatis hari ini), "Poli / Ruangan", Dokter → klik "Daftarkan".
- Hasil: halaman "Kunjungan Siti Rahayu" dengan pesan "Pendaftaran berhasil.
  Nomor antrean 001." Sorot No. RM, Nomor Antrean, Status "Menunggu".
- Narasi: "Pasien baru didaftarkan sekali, lengkap dengan alamat sesuai KTP untuk
  SatuSehat. Dokter yang tampil hanya yang sedang praktik di poli tersebut."
- Caption: "Pendaftaran pasien + kunjungan"

SCENE 4 — Antrean (1:15–1:35)
- Layar: menu "Pemeriksaan" → "Pemeriksaan — Kunjungan Hari Ini"
  (/examinations/initial). Menu operator TIDAK punya item "Antrean"; daftar ini
  yang berfungsi sebagai antrean. Tunjukkan baris 001 Siti Rahayu → klik
  "Panggil" (muncul "Nomor 001 dipanggil.").
- Narasi: "Begitu terdaftar, pasien langsung masuk daftar pemeriksaan hari ini.
  Satu klik untuk memanggil pasien."
- Caption: "Antrean otomatis"

SCENE 5 — SOAP awal: Subjektif & Objektif (1:35–2:15)
- Layar: di baris pasien klik "Skrining" → halaman Pelayanan, tab "SOAP".
  Operator hanya melihat tab SOAP · Resep · Ringkasan pulang.
- Aksi: isi "Anamnesia / Keluhan" dengan keluhan pasien, lalu "Vital Sign"
  (Sistole 120, Diastole 80, Nadi 82, Napas 18, Suhu 36.6, Berat 55, Tinggi 158,
  Keadaan umum "Baik", Kesadaran "Compos mentis").
  Sorot indikator di kanan atas tab: "Siap diisi" → "✓ Tersimpan" (simpan
  otomatis, tidak ada tombol simpan), dan tab SOAP berubah menjadi ✓.
- Narasi: "Operator atau perawat mengisi bagian Subjektif dan Objektif. Data
  tersimpan otomatis dan langsung terlihat oleh dokter."
- Caption: "SOAP — Subjektif & Objektif"
- >>> AKHIR BAGIAN A. Berhenti merekam; lanjut rekam Video 2 (dokter). <<<

SCENE 6 — Farmasi: resep masuk (2:15–2:45)  [BAGIAN B, setelah dokter selesai]
- Layar: menu "Resep Masuk" → baris Siti Rahayu (status "Terkirim") → "Proses".
- Aksi: tunjukkan obat, signa 1-1-0-1, stok cabang, dan batch FEFO beserta
  tanggal kedaluwarsa → klik "Proses & Serahkan" → jawab OK di dialog konfirmasi
  browser → muncul "Resep diserahkan. Stok dipotong dan obat masuk tagihan."
- Narasi: "Resep dari dokter masuk ke farmasi tanpa kertas. Stok berkurang otomatis
  saat obat diserahkan."
- Caption: "Farmasi — resep elektronik"

SCENE 7 — Kasir (2:45–3:20)
- Layar: menu "Tagihan Hari Ini" → baris tagihan Siti Rahayu (Belum dibayar) → "Buka".
- Aksi: modal "Konfirmasi tindakan dan obat" terbuka otomatis → klik "Konfirmasi"
  (tindakan) dan "Konfirmasi diserahkan" (obat) sampai tertulis 1/1 · 1/1 →
  tutup modal. Sorot rincian: tindakan 150.000 + Paracetamol 9 × 1.500 =
  163.500. Di panel "Terima pembayaran": Metode "Tunai", Uang diterima 200.000 →
  "Uang kembalian: Rp 36.500" → "Proses pembayaran". Status menjadi "Lunas" dan
  muncul modal "Cetak bukti" (Termal 58 mm / 80 mm / A5 / A4).
  Shift kasir harus sudah terbuka (di data demo saat ini sudah terbuka).
- Narasi: "Tagihan tersusun otomatis dari tindakan dan obat. Kasir tinggal
  konfirmasi dan menerima pembayaran."
- Caption: "Kasir — tagihan otomatis"

SCENE 8 — Ringkasan pulang (3:20–3:45)
- Layar: tombol "SOAP" di halaman tagihan → tab "Ringkasan pulang". Status
  pasien "SELESAI", Cara Keluar "BEROBAT JALAN".
- Aksi: scroll tabel "Ringkasan Pasien Pulang / Rencana Pulang" → klik
  "Cetak resume pulang" → tampilkan PDF.
- Narasi: "Di akhir kunjungan, ringkasan pulang siap dicetak atau dibagikan ke
  pasien: keluhan, pemeriksaan, diagnosis, tindakan, obat, dan rencana kontrol."
- Caption: "Ringkasan pulang & resume"

SCENE 9 — Penutup (3:45–4:00)
- Layar: kembali ke Dashboard Operasional.
- Narasi: "Dari pendaftaran sampai pasien pulang, semua di satu layar operator.
  Coba sendiri lewat tombol 'Masuk sebagai Operator Klinik'."
- Caption: "Coba gratis — klinikdent"
```

---

## Prompt 2 — Dokter Gigi

```text
[TEMPEL ATURAN UMUM DI SINI]

PERAN: Dokter Gigi — akun dentist@klinikdent.test.
TUJUAN VIDEO: Menunjukkan pemeriksaan klinis lengkap dalam satu halaman Pelayanan:
SOAP, odontogram FDI, tindakan ICD-9, resep elektronik, sampai ringkasan pulang.
PENONTON: Dokter gigi (praktik mandiri atau di klinik).
PRASYARAT: Pasien Siti Rahayu sudah terdaftar dan S/O sudah diisi (Video 1 bag. A).

SCENE 1 — Pembuka (0:00–0:15)
- Layar: {BASE_URL}/login → bagian "Uji coba tanpa daftar" → klik
  "Masuk sebagai Dokter Gigi".
- Narasi: "Sekarang dari sisi dokter gigi. Fokusnya satu: memeriksa pasien dengan
  cepat, rekam medis tetap lengkap."
- Caption: "Login demo: Dokter Gigi"

SCENE 2 — Dashboard & antrean dokter (0:15–0:40)
- Layar: Dashboard Dokter (Pasien hari ini, Menunggu, Kunjungan bulan ini,
  Tindakan bulan ini) → menu "Pemeriksaan". Baris 001 Siti Rahayu sudah
  "Dilayani" (perawat Selesai, dokter Proses) karena operator sudah memanggil →
  klik "Skrining" untuk membuka Pelayanan.
- Narasi: "Dokter melihat pasien yang sudah disiapkan di meja depan, lengkap
  dengan status skrining. Satu klik membuka lembar pelayanan."
- Caption: "Pasien hari ini"

SCENE 3 — SOAP (0:40–1:30)
- Layar: tab "SOAP". Sorot header pasien (identitas, alergi) dan panel asesmen.
- Aksi: tunjukkan Subjektif dan Vital Sign yang sudah diisi operator (tampil
  sebagai ringkasan "TD 120/80 mmHg · Nadi 82 · …") → tombol edit di
  "Pemeriksaan Fisik" → modal Ekstraoral/Intraoral, pilih "Normal" (tersimpan
  otomatis, tutup dengan X) → "Diagnosa utama" ketik "K02.1", pilih
  "K02.1 — Caries of dentine" → di "Planning" centang Kontrol 1 minggu,
  Jaga kebersihan gigi, Minum obat sesuai aturan, lalu isi "Tujuan perawatan".
- Narasi: "Keluhan dan tanda vital sudah diisi di depan. Dokter cukup melengkapi
  pemeriksaan, memilih diagnosis ICD-10, dan menulis rencana asuhan."
- Caption: "SOAP — Asesmen ICD-10 & Planning"

SCENE 4 — Odontogram (1:30–2:05)
- Layar: tab "Odontogram".
- Aksi: klik gigi 16 → panel "GIGI 16" → klik kondisi "Karies" → permukaan
  "O Oklusal" sudah terpilih → klik "Selesai". Daftar temuan menampilkan
  "16 Karies O" dan gigi berwarna di chart.
- Narasi: "Odontogram standar FDI terhubung langsung ke rekam medis. Klik gigi,
  pilih kondisi, selesai."
- Caption: "Odontogram digital FDI"

SCENE 5 — Tindakan (2:05–2:30)
- Layar: tab "Tindakan".
- Aksi: "Tambah" → modal "Tambah tindakan" → "Cari tindakan" ketik nama
  tindakan → pilih → "Gigi (opsional)" pilih "16 — Karies (O)" dari temuan
  odontogram → tarif terisi otomatis → "Simpan" → "Tindakan ditambahkan.
  Tarif pasien Rp …".
  PERHATIAN: master tindakan demo saat ini hanya Cabut Gigi, Konsultasi Dokter
  Gigi, dan Scaling. Tambahkan "Tumpatan komposit" di Master Data → Tindakan/Tarif
  sebelum merekam, atau ganti naskah ke "Konsultasi Dokter Gigi".
- Narasi: "Tindakan tercatat dengan kode ICD-9-CM dan tarif klinik, langsung jadi
  dasar tagihan kasir."
- Caption: "Tindakan + tarif otomatis"

SCENE 6 — Resep (2:30–3:00)
- Layar: tab "Resep".
- Aksi: "+ Non Racik" → kolom Barang ketik "para" → pilih "Paracetamol (Tablet)
  · 500 mg" (tampil harga dan stok) → signa Pagi 1, Siang 1, Malam 1, Waktu
  "Sesudah Makan", JHO 3 → Qty otomatis 9 dan "Estimasi Biaya: Rp 13.500" →
  "Simpan Resep" ("✓ Resep tersimpan"). Sebut tombol "Simpan Sebagai Template".
  Tab ini tidak punya tombol "Kirim ke farmasi"; resep terkirim saat kunjungan
  diselesaikan (scene 7).
- Narasi: "Resep elektronik dengan signa lengkap, jumlah obat dihitung otomatis,
  dan bisa disimpan sebagai template."
- Caption: "Resep elektronik"

SCENE 7 — Ringkasan pulang & selesai (3:00–3:40)
- Layar: tab "Ringkasan pulang" → tabel "Ringkasan Pasien Pulang / Rencana Pulang".
- Aksi: scroll ringkasan (terisi otomatis dari SOAP, odontogram, tindakan, dan
  resep; IMT dihitung otomatis) → klik "Cetak resume pulang" (PDF sebentar) →
  tutup → klik "Simpan & Selesaikan Kunjungan" → modal verifikasi menampilkan
  tindakan dan obat → centang persetujuan → "Ya, Kirim Resep & Finalisasi".
  Pesan: "Pelayanan kunjungan diselesaikan… Tagihan INV-… dibuat. 1 resep
  dikirim ke farmasi." Status pasien menjadi "SELESAI".
- Narasi: "Ringkasan pulang tersusun sendiri dari pemeriksaan tadi. Sekali klik,
  resep terkirim ke farmasi, tagihan dibuat, dan rekam medis difinalisasi."
- Caption: "Ringkasan pulang & finalisasi RME"

SCENE 8 — Penutup (3:40–3:55)
- Layar: menu "Laporan Pribadi" (kinerja dokter yang login), sekilas.
- Narasi: "Dokter juga bisa memantau kinerjanya sendiri. Coba lewat tombol
  'Masuk sebagai Dokter Gigi'."
- Caption: "Coba gratis — klinikdent"
```

---

## Prompt 3 — Owner Klinik (alur + laporan)

```text
[TEMPEL ATURAN UMUM DI SINI]

PERAN: Owner Klinik — akun owner@klinikdent.test (akses penuh tenant).
TUJUAN VIDEO: Owner melihat seluruh alur pasien berjalan, lalu memantau kinerja
klinik lewat laporan.
PENONTON: Pemilik klinik gigi / investor klinik.
DATA: Pakai pasien kedua "Budi Santoso", laki-laki, 41 tahun, NIK dummy
3374000000000002, keluhan "gusi berdarah saat sikat gigi", diagnosis gingivitis
(K05.1), tindakan scaling. Pastikan sudah ada beberapa kunjungan & pembayaran
di data seed agar grafik laporan tidak kosong.

BAGIAN A — ALUR SINGKAT (0:00–2:00), tempo lebih cepat dari video lain

SCENE 1 — Pembuka (0:00–0:15)
- Layar: landing page → section #uji-coba → "Masuk sebagai Owner Klinik".
- Narasi: "Sebagai owner, Anda melihat semuanya: alur pasien, keuangan, dan
  kinerja tim."
- Caption: "Login demo: Owner Klinik"

SCENE 2 — Dashboard owner (0:15–0:35)
- Layar: Dashboard. Sorot kartu Kunjungan hari ini, Pendapatan hari ini,
  Tagihan terbuka, Antrean menunggu, dan Laba bulan ini.
- Narasi: "Dashboard owner merangkum kunjungan, pendapatan, dan operasional
  semua cabang."
- Caption: "Dashboard Owner"

SCENE 3 — Pendaftaran cepat (0:35–1:00)
- Layar: /registration/new → "Pasien Baru" Budi Santoso → pilih poli & dokter →
  "Daftarkan". (Boleh dipercepat 2x di editing.)
- Narasi: "Pendaftaran pasien dan kunjungan cukup satu formulir."
- Caption: "1. Pendaftaran"

SCENE 4 — SOAP (1:00–1:35)
- Layar: "Buka Pelayanan" → tab "SOAP": isi keluhan, vital sign, Diagnosa utama
  "K05.1 — Chronic gingivitis". Lompat ke tab "Tindakan": tambah "Scaling"
  (Rp 350.000).
  Owner TIDAK punya tombol "Simpan & Selesaikan Kunjungan" (khusus dokter), jadi
  jangan menyebut finalisasi di video ini.
- Narasi: "Owner bisa melihat persis apa yang dicatat dokter: SOAP lengkap dengan
  diagnosis berstandar ICD-10."
- Caption: "2. SOAP & tindakan"

SCENE 5 — Ringkasan pulang (1:35–2:00)
- Layar: tab "Ringkasan pulang" → "Cetak resume pulang" (PDF sekilas).
- Narasi: "Setiap kunjungan berakhir dengan ringkasan pulang yang rapi dan siap
  dicetak."
- Caption: "3. Ringkasan pulang"

BAGIAN B — LAPORAN (2:00–4:30), tempo lebih pelan, sorot angka

SCENE 6 — Pusat laporan (2:00–2:20)
- Layar: menu Laporan → /reports. Tunjukkan kartu: Kunjungan, Pendapatan,
  Tindakan, Pasien, Farmasi, Operasional, Medis, Keuangan.
- Narasi: "Semua laporan klinik ada di satu tempat."
- Caption: "Pusat Laporan"

SCENE 7 — Kunjungan (2:20–2:45)
- Layar: "Kunjungan" → /reports/visits. Kartu Total/Menunggu/Dilayani/Selesai/
  Batal, filter Dari–Sampai dan Cabang, serta tombol CSV dan PDF.
- Narasi: "Pantau volume kunjungan per periode dan per cabang."
- Caption: "Laporan Kunjungan"

SCENE 8 — Pendapatan (2:45–3:15)
- Layar: "Pendapatan" → /reports/revenue. Sorot tabel "Per hari", "Per metode",
  dan "Per dokter".
- Narasi: "Pendapatan harian, per metode bayar, dan per dokter: dasar untuk
  bagi hasil dan evaluasi."
- Caption: "Laporan Pendapatan"

SCENE 9 — Tindakan & Medis (3:15–3:40)
- Layar: "Tindakan" (/reports/procedures) lalu "Medis" (/reports/medical):
  tindakan terbanyak, diagnosis terbanyak, rujukan.
- Narasi: "Lihat tindakan paling sering dan pola diagnosis pasien Anda."
- Caption: "Tindakan & Medis"

SCENE 10 — Operasional & Keuangan (3:40–4:15)
- Layar: "Operasional" (/reports/operational: antrean, tagihan, resep menunggu),
  lalu "Keuangan" (/reports/finance: Pendapatan, Pengeluaran, HPP, Laba/Rugi,
  dan tautan Laba rugi rinci · Arus kas · Piutang · Pengeluaran).
  Klik "PDF" untuk menunjukkan laporan laba rugi siap diunduh.
- Narasi: "Owner tahu di mana alur tersendat, dan bagaimana kesehatan keuangan
  klinik, tanpa menunggu rekap manual."
- Caption: "Operasional & Keuangan"

SCENE 11 — Penutup (4:15–4:30)
- Layar: kembali ke Dashboard.
- Narasi: "Dari meja pendaftaran sampai laporan laba rugi: KlinikDent. Coba
  sekarang lewat tombol 'Masuk sebagai Owner Klinik'."
- Caption: "Coba gratis — klinikdent"
```

---

## Catatan hak akses (supaya naskah tidak salah klik)

- **Operator** (`clinic-ops`) = gabungan pendaftaran + perawat + farmasi + kasir. Ia bisa mengisi Subjektif/Objektif di SOAP, tapi **tidak** mengisi diagnosis, odontogram, atau tindakan.
- **Dokter gigi** tidak bisa mendaftarkan pasien baru. Pasien harus sudah didaftarkan operator.
- **Owner** punya semua izin tenant: bisa mendaftarkan pasien dan mengisi SOAP, odontogram, tindakan, serta resep, dan bisa melihat semua laporan. Tombol "Simpan & Selesaikan Kunjungan" hanya muncul untuk dokter, jadi owner tidak bisa memfinalisasi kunjungan.
- Tab di halaman Pelayanan: **SOAP → Odontogram → Tindakan → Resep → Ringkasan pulang**.

---

## Hasil uji coba alur (23 Des 2026, server lokal)

Seluruh alur sudah dijalankan di browser memakai akun demo: pasien Siti Rahayu (operator → dokter → operator) dan Budi Santoso (owner). Semua langkah berhasil, dan angka di laporan cocok dengan transaksinya: pendapatan 163.500, HPP 13.500, laba 150.000. Label di naskah di atas sudah disesuaikan dengan layar.

### Siapkan sebelum merekam

1. **Data demo terlalu tipis.** Laporan hanya berisi 2 kunjungan. Isi data kunjungan, pembayaran, dan tindakan beberapa bulan terakhir agar laporan owner terlihat hidup.
2. **Bersihkan data uji.** Hapus atau ganti template resep "tesst template". Daftar Resep Masuk juga memuat pasien lama bernama orang sungguhan; ganti dengan nama fiktif.
3. **Master tindakan.** Saat ini hanya ada Cabut Gigi, Konsultasi, dan Scaling. Tambahkan "Tumpatan komposit" (beserta tarifnya) agar cocok dengan cerita karies gigi 16.
4. **Jadwal dokter.** Untuk salah satu poli, form pendaftaran menampilkan "Belum ada jadwal poli pada tanggal ini. Menampilkan semua dokter." Lengkapi jadwal poli. Daftar dokter juga memuat "Perawat", jadi rapikan data tenaga medisnya.
5. **Rekam di 1920×1080.** Pada layar sempit, tabel resep dan tabel pemeriksaan meluber ke samping.
6. **Laporan tidak punya grafik**, hanya kartu angka dan tabel. Narasi sebaiknya menyorot angka.
7. Reset data (`php artisan migrate:fresh --seed`) sebelum rekam ulang, karena kunjungan yang sudah selesai tidak bisa diulang.

### Bug yang ditemukan saat uji coba

| Lokasi | Masalah | Status |
|---|---|---|
| Laporan Keuangan | Tombol CSV dan PDF tidak mengunduh file karena `ReportController::finance()` tidak memakai `respond()`. | Sudah diperbaiki |
| Modal "Simpan & Selesaikan Kunjungan" | Judul tampil "Verifikasi &amp;amp; selesaikan kunjungan" (ter-escape dua kali di component `x-modal`). | Sudah diperbaiki |
| Halaman Kunjungan → "Buka Pelayanan" | URL berisi `&amp;amp;from=pelayanan` (ter-escape dua kali di component `x-button`, berlaku untuk semua tombol yang URL-nya memuat lebih dari satu parameter). | Sudah diperbaiki |
| Tambah tindakan | Nama tindakan tampil dengan kode dobel: "KSL-01 — KSL-01 — Konsultasi Dokter Gigi". | Sudah diperbaiki |
| Farmasi "Proses & Serahkan" dan konfirmasi kasir | Memakai dialog `confirm()` bawaan browser. Dialog ini kurang rapi di video, dan sebagian alat rekam otomatis langsung membatalkannya. | Belum diubah (bukan bug) |
