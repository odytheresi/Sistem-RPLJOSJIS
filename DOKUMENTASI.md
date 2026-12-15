# Dokumentasi Sistem EV Charging (JOSJIS)

## 1. Ringkasan Proyek

- Aplikasi web manajemen pengisian daya kendaraan listrik (EV Charging) berbasis Laravel.
- Menghubungkan tiga aktor: **Admin**, **Operator**, dan **Pengemudi**.
- Cakupan fitur: stasiun charging, charger, tarif, sesi charging, transaksi/pembayaran, keluhan, maintenance, notifikasi, audit log, dan laporan.
- Autentikasi web memakai session; endpoint admin memakai token **Laravel Sanctum**.
- Hak akses berbasis role (`role`, `hak_akses`) yang dibatasi middleware.

## 2. Stack Teknologi

- **Backend**: PHP >= 8.3, Laravel 13.17
- **Database**: MySQL 8 (Docker) / MySQL lokal
- **Autentikasi**: Laravel Session + Laravel Sanctum 4
- **PDF**: barryvdh/laravel-dompdf 3.1
- **Frontend**: Blade, Bootstrap 5.3, Bootstrap Icons, Tailwind CSS 4, Vite 8
- **Pengujian**: PHPUnit 12
- **Deployment lokal**: Docker Compose (app PHP, Vite/Node, MySQL)

## 3. Aktor & Hak Akses

### 3.1 Peran

| Peran | Deskripsi |
|---|---|
| Admin | Mengelola akun, memantau dashboard, laporan, audit log, dan konfigurasi sistem |
| Operator | Mengelola stasiun, charger, tarif, keluhan, dan jadwal maintenance |
| Pengemudi | Registrasi mandiri, mengelola kendaraan, melakukan charging, pembayaran, dan keluhan |

### 3.2 Matriks Hak Akses (`hak_akses`)

| Fitur | Admin | Operator | Pengemudi |
|---|---|---|---|
| dashboard | Penuh | Lihat | Lihat |
| manajemen_user | Penuh | - | - |
| role_hak_akses | Penuh | - | - |
| konfigurasi_sistem | Penuh | - | - |
| audit_log | Lihat | - | - |
| operator / pengemudi | Penuh | - | - |
| charging_station | Penuh | Lihat + ubah | Lihat |
| charger | Penuh | Penuh | Lihat |
| tarif | Penuh | Penuh | Lihat (implisit) |
| perbaikan | Penuh | Lihat + tambah + ubah | - |
| kendaraan | Penuh | - | Penuh |
| sesi_charge | Penuh | - | Lihat + tambah |
| transaksi | Penuh | - | Lihat + tambah |
| keluhan | Penuh | Lihat + ubah | Lihat + tambah |
| notifikasi | Penuh | Lihat | Lihat + ubah status baca |
| laporan | Lihat | - | - |

## 4. Fitur per Peran

### 4.1 Admin

- Login web (`/login`) dan token API Sanctum (berlaku 15 menit).
- Dashboard ringkasan: total user, user aktif, total role, aktivitas hari ini, sesi hari ini, pendapatan bulan ini, gangguan aktif, user per role, dan log terbaru.
- Manajemen user: daftar akun dan aktif/nonaktifkan akun.
- Pengamanan manajemen user: tidak bisa menonaktifkan akun sendiri dan tidak bisa menonaktifkan admin aktif terakhir.
- Akun yang dinonaktifkan otomatis dicabut tokennya (force logout).
- Laporan: filter periode (default 3 bulan terakhir) dan unduh PDF.
- Audit log aktivitas penting sistem.
- Tabel konfigurasi sistem (`konfig_sistem`) tersedia untuk pengaturan lanjutan; route web/API-nya belum aktif.

### 4.2 Operator

- Dashboard operasional dan peta lokasi stasiun.
- CRUD charging station (stasiun milik operator).
- CRUD charger dan ubah status charger (`tersedia`, `digunakan`, `error`, `perbaikan`).
- CRUD tarif per charger (`harga_per_kWh`, `berlaku_mulai`).
- Keluhan: daftar sesuai stasiun milik operator, detail, ubah status, dan balas keluhan.
- Balasan keluhan otomatis membuat notifikasi untuk pengemudi.
- Maintenance/perbaikan: jadwal, proses, selesai, dan sinkronisasi status charger.
- Status perbaikan `dijadwalkan`/`proses` membuat charger berstatus `perbaikan`; status `selesai` mengembalikan charger ke `tersedia`.

### 4.3 Pengemudi

- Registrasi mandiri (`/pengemudi/register`) dan login melalui `/login`.
- Profil: lihat dan ubah nama, email/identifier, no HP, no SIM, serta password.
- Kendaraan: CRUD kendaraan dan relasi tipe konektor kendaraan.
- Melihat daftar stasiun, charger, konektor, dan lokasi stasiun.
- Charging: pilih kendaraan, charger, dan target energi; sistem membuat estimasi tagihan.
- Pembayaran: Transfer Bank, DANA, OVO, GoPay, Tunai, atau QRIS (scan simulasi).
- Bukti pembayaran HTML dan PDF.
- Riwayat sesi charging dan riwayat keluhan.
- Keluhan baru ke operator.
- Notifikasi pembayaran, charging selesai, dan balasan keluhan.
- Dashboard aktivitas charging terakhir.

## 5. Alur Bisnis Utama

1. Pengemudi memilih kendaraan, charger yang tersedia pada stasiun aktif, dan target energi.
2. Sistem memvalidasi kepemilikan kendaraan, status charger, sesi aktif, dan tarif berlaku.
3. Sistem membuat sesi berstatus `menunggu` dan transaksi berstatus `menunggu` dengan estimasi biaya = target energi x `harga_per_kWh`.
4. Pengemudi memilih metode pembayaran; transaksi menjadi `berhasil` dan notifikasi dibuat.
5. Pengemudi menekan mulai charging; sesi menjadi `berlangsung` dan charger menjadi `digunakan`.
6. Pengemudi mengakhiri charging dengan mengisi energi aktual (tidak boleh melebihi target).
7. Sistem menghitung durasi, total biaya aktual, dan selisih pembayaran (simulasi pengembalian dana).
8. Status sesi menjadi `selesai`, charger kembali `tersedia`, dan notifikasi charging selesai dikirim.
9. Jika terjadi masalah, pengemudi mengirim keluhan; operator membalas dan menjadwalkan perbaikan.
10. Admin memantau ringkasan, laporan, audit log, dan status akun.

### 5.1 Status Penting

| Entitas | Nilai Status |
|---|---|
| `sesi_charger.status` | `menunggu`, `berlangsung`, `selesai`, `dibatalkan` |
| `charger.status` | `tersedia`, `digunakan`, `error`, `perbaikan` |
| `transaksi.status_byr` | `menunggu`, `berhasil`, `gagal` |
| `keluhan.status` | `menunggu`, `diproses`, `selesai`, `ditolak` |
| `perbaikan.status` | `dijadwalkan`, `proses`, `selesai`, `dibatalkan` |

## 6. Aturan Bisnis & Validasi

- `identifier` user unik; registrasi pengemudi memakai email unik maksimal 50 karakter.
- Password minimal 6 karakter dan disimpan dalam bentuk hash.
- Satu pengemudi hanya boleh memiliki satu sesi `berlangsung`.
- Satu charger hanya boleh dipakai satu sesi `berlangsung`.
- Charger harus `tersedia` dan stasiun harus `aktif` untuk memulai charging.
- Tarif diambil dari tarif charger yang berlaku (`berlaku_mulai` kosong atau sudah lewat).
- Target energi saat mulai charging: 0.01 sampai 9999 kWh.
- Energi aktual saat mengakhiri charging tidak boleh melebihi target.
- Biaya sesi = energi aktual x `harga_per_kWh`; selisih dengan pembayaran awal adalah simulasi refund.
- Metode pembayaran valid: `Transfer Bank`, `DANA`, `OVO`, `GoPay`, `Tunai`, `QRIS`.
- QRIS simulasi harus sesuai format `EVCHARGING|TRX=<id_transaksi>|AMOUNT=<jumlah>`.
- Charger harus sesuai dengan stasiun yang dipilih saat membuat keluhan.
- Operator hanya dapat mengakses keluhan dari stasiun miliknya.
- Sesi lama yang masih `menunggu` dan belum dibayar akan diperbarui saat pengemudi membuat tagihan baru.

## 7. Keamanan & NFR

- Batas login gagal: 5 kali; akun terkunci 15 menit (`config/ev.php`).
- Masa berlaku token admin: 15 menit.
- Timeout inaktivitas endpoint API: 15 menit sejak request terakhir; token dihapus oleh middleware `sesi.aktif`.
- Middleware:
  - `auth`: wajib login.
  - `cekrole`: membatasi akses berdasarkan role.
  - `akses`: membatasi fitur dan aksi admin melalui `hak_akses`.
  - `sesi.aktif`: memastikan token Sanctum masih valid dan sesi aktif.
- Password di-hash otomatis (cast `hashed` pada model `User`).
- Audit log mencatat login berhasil, login gagal, logout, aktivitas admin, dan aksi penting lain.
- Akun nonaktif tidak bisa login dan tokennya dicabut.
- Role nonaktif juga menggagalkan login.

## 8. Ringkasan Struktur Database

### 8.1 Akun & Hak Akses

- `role`: daftar peran (admin, operator, pengemudi).
- `user`: akun login dengan `identifier`, password, status, dan data lockout.
- `admin`, `operator`, `pengemudi`: profil per peran (relasi 1:1 ke `user`).
- `hak_akses`: izin fitur per role (`lihat`, `tambah`, `ubah`, `hapus`).
- `audit_log`: jejak aktivitas pengguna.
- `konfig_sistem`: konfigurasi sistem.

### 8.2 Data Operasional

- `charging_station`: stasiun charging milik operator.
- `charger`: unit charger pada stasiun dengan tipe konektor.
- `tipe_konektor`: jenis konektor dan jenis charging.
- `tarifs`: tarif per charger dan tanggal berlaku.
- `kendaraan`: kendaraan milik pengemudi.
- `kendaraan_konektor`: pivot kendaraan dan tipe konektor.
- `keluhan`: keluhan pengemudi terhadap stasiun/charger.
- `perbaikan`: jadwal dan hasil maintenance charger.

### 8.3 Transaksi & Notifikasi

- `sesi_charger`: sesi charging beserta energi, durasi, biaya, dan status.
- `transaksi`: pembayaran sesi charging.
- `notifikasi`: pemberitahuan untuk pengguna.

## 9. ERD (Entity Relationship Diagram)

```mermaid
erDiagram
    ROLE ||--o{ USER : "dimiliki"
    ROLE ||--o{ HAK_AKSES : "memiliki"
    USER ||--o| ADMIN : "profil"
    USER ||--o| OPERATOR : "profil"
    USER ||--o| PENGEMUDI : "profil"
    USER ||--o{ NOTIFIKASI : "menerima"
    USER ||--o{ AUDIT_LOG : "mencatat"
    USER ||--o{ SESI_CHARGER : "melakukan"
    PENGEMUDI ||--o{ KENDARAAN : "memiliki"
    PENGEMUDI ||--o{ KELUHAN : "mengirim"
    KENDARAAN ||--o{ KENDARAAN_KONEKTOR : "mendukung"
    TIPE_KONEKTOR ||--o{ KENDARAAN_KONEKTOR : "dipakai"
    TIPE_KONEKTOR ||--o{ CHARGER : "tipe"
    OPERATOR ||--o{ CHARGING_STATION : "mengelola"
    CHARGING_STATION ||--o{ CHARGER : "memiliki"
    CHARGING_STATION ||--o{ KELUHAN : "menerima"
    CHARGER ||--o{ TARIFS : "berlaku"
    CHARGER ||--o{ SESI_CHARGER : "dipakai"
    CHARGER ||--o{ PERBAIKAN : "dijadwalkan"
    TARIFS ||--o{ SESI_CHARGER : "dipakai"
    KENDARAAN ||--o{ SESI_CHARGER : "dipakai"
    SESI_CHARGER ||--o| TRANSAKSI : "menghasilkan"
    SESI_CHARGER ||--o{ KELUHAN : "dirujuk"
    KELUHAN ||--o{ PERBAIKAN : "menghasilkan"

    ROLE {
        bigint id_role PK
        string nma_role UK
        enum status
    }

    USER {
        bigint id_user PK
        bigint id_role FK
        string identifier UK
        string password
        enum status
        tinyint failed_login
        timestamp locked_until
    }

    HAK_AKSES {
        bigint id_akses PK
        bigint id_role FK
        string nm_fitur
        boolean lihat
        boolean tambah
        boolean ubah
        boolean hapus
    }

    ADMIN {
        bigint id_admin PK
        bigint id_user FK
        string nm_admin
        string no_hp
    }

    OPERATOR {
        bigint id_operator PK
        bigint id_user FK
        string nama_operator
        string no_hp
    }

    PENGEMUDI {
        bigint id_pengemudi PK
        bigint id_user FK
        string nama_pengemudi
        string no_hp
        string no_sim
    }

    KENDARAAN {
        bigint id_kendaraan PK
        bigint id_pengemudi FK
        string no_plat
        string merk
        string model
        year tahun
        decimal kapasitas_baterai
    }

    TIPE_KONEKTOR {
        bigint id_konektor PK
        string nama_konektor
        string jenis_charging
    }

    KENDARAAN_KONEKTOR {
        bigint id_kendaraan PK
        bigint id_konektor PK
    }

    CHARGING_STATION {
        bigint id_station PK
        bigint id_operator FK
        string nama_st
        text alamat
        decimal longitude
        decimal latitude
        string status
    }

    CHARGER {
        bigint id_charger PK
        bigint id_station FK
        bigint id_konektor FK
        string kd_charger
        int daya_maks
        enum status
    }

    TARIFS {
        bigint id PK
        bigint id_charger FK
        decimal harga_per_kWh
        date berlaku_mulai
    }

    SESI_CHARGER {
        bigint id_sesi PK
        bigint id_user FK
        bigint id_charger FK
        bigint id_kendaraan FK
        bigint id_tarif FK
        timestamp wkt_mulai
        timestamp wkt_selesai
        decimal energi_pakai
        int durasi
        decimal total_bayar
        enum status
    }

    TRANSAKSI {
        bigint id_transaksi PK
        bigint id_sesi FK
        string mtd_bayar
        decimal jumlah
        enum status_byr
        timestamp wkt_byr
    }

    NOTIFIKASI {
        bigint id_notif PK
        bigint id_user FK
        string jenis
        string judul
        text isi
        boolean status_baca
        timestamp waktu
    }

    KELUHAN {
        bigint id_keluhan PK
        bigint id_pengemudi FK
        bigint id_station FK
        bigint id_charger FK
        bigint id_sesi FK
        text isi_keluhan
        text balasan
        timestamp dibalas_at
        string status
    }

    PERBAIKAN {
        bigint id_perbaikan PK
        bigint id_charger FK
        bigint id_keluhan FK
        datetime tgl_jadwal
        string jenis_maintenance
        text keterangan
        string status
        datetime tgl_selesai
    }

    AUDIT_LOG {
        bigint id_audit PK
        bigint id_user FK
        string aktivitas
        string entitas_terkait
        string id_referensi
        timestamp waktu
        text keterangan
    }

    KONFIG_SISTEM {
        bigint id_konfig PK
        string nm_konfig UK
        text nilai
        text deskripsi
    }
```

## 10. Sequence Diagram

### 10.1 Login, Lockout, dan Redirect per Role

```mermaid
sequenceDiagram
    actor P as Pengguna
    participant A as AuthController
    participant DB as Database
    participant AL as Audit Log
    participant S as Session dan Sanctum

    P->>A: GET /login
    A-->>P: Form login
    P->>A: POST /login dengan identifier dan password
    A->>DB: Cari user beserta role dan hak akses

    alt Akun sedang terkunci
        A->>AL: Catat login_gagal
        A-->>P: 423 Akun terkunci sementara
    else Kredensial salah
        A->>DB: Tambah failed_login atau set locked_until setelah 5 kali gagal
        A->>AL: Catat login_gagal
        A-->>P: 401 Identifier atau password salah
    else Akun atau role nonaktif
        A->>AL: Catat login_gagal
        A-->>P: 403 Akun dinonaktifkan
    else Role tidak dikenal
        A->>AL: Catat login_gagal
        A-->>P: 403 Role tidak dikenali
    else Login valid
        A->>DB: Reset failed_login dan locked_until
        A->>S: Auth login dan regenerate session
        A->>AL: Catat login berhasil
        opt Admin login melalui JSON
            A->>S: Buat token Sanctum 15 menit
        end
        A-->>P: Redirect sesuai role admin, operator, atau pengemudi
    end
```

### 10.2 Registrasi Pengemudi

```mermaid
sequenceDiagram
    actor P as Pengunjung
    participant A as PengemudiAuthController
    participant DB as Database

    P->>A: GET /pengemudi/register
    A-->>P: Form registrasi
    P->>A: POST data nama, email, no HP, no SIM, password
    A->>A: Validasi input dan unique email
    A->>DB: Ambil role pengemudi

    alt Role pengemudi tidak ada
        A-->>P: Error role belum tersedia
    else Role tersedia
        A->>DB: BEGIN TRANSACTION
        A->>DB: INSERT user dengan password hash dan status aktif
        A->>DB: INSERT pengemudi dengan id_user
        A->>DB: COMMIT

        alt Transaksi berhasil
            A-->>P: Redirect /login dengan pesan sukses
        else Transaksi gagal
            A->>DB: ROLLBACK
            A-->>P: Error registrasi
        end
    end
```

### 10.3 Mulai Charging dan Pembuatan Tagihan

```mermaid
sequenceDiagram
    actor P as Pengemudi
    participant C as ChargingController
    participant DB as Database

    P->>C: POST /pengemudi/charging/mulai
    Note over P,C: id_kendaraan, id_charger, energi_pakai
    C->>DB: Validasi kendaraan milik pengemudi
    C->>DB: Validasi charger tersedia dan stasiun aktif
    C->>DB: Cek sesi berlangsung, sesi sudah dibayar, charger dipakai
    C->>DB: Ambil tarif yang berlaku
    C->>C: Hitung estimasi = energi x harga_per_kWh

    alt Masih ada sesi menunggu yang belum dibayar
        C->>DB: UPDATE sesi_charger dan transaksi lama
    else Belum ada sesi
        C->>DB: INSERT sesi_charger status menunggu
        C->>DB: INSERT transaksi status menunggu
    end

    C-->>P: Redirect ke halaman pembayaran dengan id transaksi
```

### 10.4 Pembayaran dan Bukti Pembayaran

```mermaid
sequenceDiagram
    actor P as Pengemudi
    participant PC as PembayaranController
    participant DB as Database

    P->>PC: GET /pengemudi/pembayaran?id
    PC->>DB: Validasi transaksi milik pengemudi dan status menunggu
    PC-->>P: Halaman pembayaran

    P->>PC: POST /pengemudi/pembayaran/{id}/bayar
    alt Metode QRIS
        PC-->>P: Redirect halaman scan QR
        P->>PC: POST konfirmasi scan QR
        PC->>PC: Validasi format EVCHARGING TRX AMOUNT
        alt QR tidak sesuai
            PC-->>P: Error QR tidak sesuai transaksi
        end
    else Metode lain
        PC->>PC: Validasi metode pembayaran
    end

    Note over PC,DB: Lanjut hanya jika validasi pembayaran berhasil
    PC->>DB: BEGIN TRANSACTION
    PC->>DB: UPDATE transaksi status berhasil dan wkt_byr
    PC->>DB: INSERT notifikasi pembayaran berhasil
    PC->>DB: COMMIT
    PC-->>P: Redirect bukti pembayaran

    P->>PC: GET bukti atau bukti PDF
    PC->>DB: Ambil transaksi dan sesi terkait
    PC-->>P: Bukti pembayaran HTML atau PDF
```

### 10.5 Mulai dan Mengakhiri Sesi Charging

```mermaid
sequenceDiagram
    actor P as Pengemudi
    participant C as ChargingController
    participant DB as Database

    P->>C: POST /pengemudi/charging/mulai-aktif
    C->>DB: Validasi sesi milik pengemudi, status menunggu, transaksi berhasil
    C->>DB: Cek tidak ada sesi berlangsung dan charger masih tersedia
    C->>DB: BEGIN TRANSACTION
    C->>DB: UPDATE sesi_charger status berlangsung dan wkt_mulai
    C->>DB: UPDATE charger status digunakan
    C->>DB: COMMIT
    C-->>P: Charging berhasil dimulai

    Note over P,C: Proses pengisian energi berlangsung

    P->>C: POST /pengemudi/charging/akhiri dengan energi_terisi
    C->>DB: Ambil sesi berlangsung dan transaksi berhasil
    C->>C: Validasi energi aktual tidak melebihi target
    C->>C: Hitung durasi, total biaya aktual, dan selisih pembayaran
    C->>DB: BEGIN TRANSACTION
    C->>DB: UPDATE sesi_charger status selesai, wkt_selesai, energi, durasi, total_bayar
    C->>DB: UPDATE charger status tersedia
    C->>DB: INSERT notifikasi charging selesai
    C->>DB: COMMIT
    C-->>P: Redirect dashboard charging dengan pesan sukses
```

### 10.6 Keluhan, Balasan Operator, dan Perbaikan

```mermaid
sequenceDiagram
    actor P as Pengemudi
    actor O as Operator
    participant KC as Keluhan Controller
    participant PR as Perbaikan Controller
    participant DB as Database
    participant NC as Notifikasi Controller

    P->>KC: POST /pengemudi/keluhan
    KC->>DB: Validasi charger sesuai stasiun
    KC->>DB: INSERT keluhan status menunggu
    KC-->>P: Keluhan terkirim

    O->>KC: GET daftar dan detail keluhan stasiun miliknya
    KC->>DB: Cek kepemilikan stasiun operator
    O->>KC: PATCH balas keluhan
    KC->>DB: BEGIN TRANSACTION
    KC->>DB: UPDATE balasan, dibalas_at, status diproses
    KC->>DB: INSERT notifikasi balasan untuk pengemudi
    KC->>DB: COMMIT
    KC-->>O: Balasan terkirim

    O->>PR: POST maintenance dengan id_charger dan id_keluhan
    PR->>DB: INSERT perbaikan
    alt Status dijadwalkan atau proses
        PR->>DB: UPDATE charger status perbaikan
    else Status selesai
        PR->>DB: UPDATE perbaikan tgl_selesai dan charger status tersedia
    end
    PR-->>O: Data maintenance tersimpan

    P->>NC: Buka notifikasi dan tandai dibaca
    NC->>DB: UPDATE status_baca
    NC-->>P: Redirect ke riwayat atau detail terkait
```

## 11. Struktur Folder Inti

- `app/Http/Controllers/AuthController.php`: login, logout, lockout, redirect role.
- `app/Http/Controllers/Api/`: endpoint admin, autentikasi API, hak akses, stasiun.
- `app/Http/Controllers/Pengemudi/`: fitur pengemudi (auth, kendaraan, charging, pembayaran, riwayat, keluhan, notifikasi, stasiun).
- `app/Http/Controllers/`: fitur operator (stasiun, charger, tarif, keluhan, perbaikan) dan admin.
- `app/Http/Middleware/`: `CekRole`, `CekHakAkses`, `SesiAktif`.
- `app/Models/`: model Eloquent sesuai tabel utama.
- `database/migrations/`: skema database.
- `database/seeders/`: data awal role, user, stasiun, charger, tarif, hak akses.
- `resources/views/admin`, `operator`, `pengemudi`, `auth`, `layouts`: tampilan per peran.
- `routes/web.php`: route web per peran.
- `routes/api.php`: route API admin dengan Sanctum dan middleware akses.
- `config/ev.php`: batas login gagal, durasi kunci, dan timeout sesi.

## 12. Cara Menjalankan Proyek

### 12.1 Prasyarat

- PHP 8.3 atau lebih baru
- Composer
- Node.js 22 atau lebih baru dan npm
- MySQL 8 (atau gunakan Docker Compose)

### 12.2 Menjalankan Lokal

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

- Aplikasi berjalan di `http://127.0.0.1:8000`.
- Untuk mode pengembangan frontend: `npm run dev`.
- Menjalankan pengujian: `php artisan test`.

### 12.3 Menjalankan dengan Docker

```bash
docker compose up -d --build
docker compose exec app php artisan db:seed
```

- Aplikasi: `http://localhost:8000`
- Vite: `http://localhost:5173`
- MySQL: `localhost:3307` (di dalam container memakai host `db`)

### 12.4 Akun Demo dari Seeder

| Peran | Identifier | Password |
|---|---|---|
| Admin | AN001 | admin01 |
| Admin | AN002 | admin02 |
| Admin | AN003 | admin03 |
| Admin | AN004 | admin04 |
| Operator | OP001 | operator123 |
| Operator | OP002 | hendra2026 |
| Operator | OP003 | Mayales123 |
| Operator | OP004 | Fajar2026 |
| Pengemudi | rafael@gmail.com | rafael2026 |
| Pengemudi | rafius@gmail.com | rafius2026 |
| Pengemudi | wuli@gmail.com | wuli2026 |
| Pengemudi (nonaktif) | hujan@gmail.com | hujan2026 |
| Pengemudi (nonaktif) | samlaut@gmail.com | samlaut2026 |

## 13. Endpoint API Admin

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/api/login` | Login API dan pembuatan token |
| POST | `/api/logout` | Logout dan hapus token |
| GET | `/api/user` | Data user aktif |
| GET | `/api/me/hak-akses` | Hak akses user aktif |
| GET | `/api/stations/{id}` | Detail stasiun |
| GET | `/api/admin/ringkasan` | Ringkasan dashboard |
| GET | `/api/admin/user` | Daftar user |
| PUT | `/api/admin/user/{id}/status` | Aktif/nonaktifkan user |
| GET | `/api/admin/laporan` | Data laporan |
| GET | `/api/admin/laporan/pdf` | Laporan PDF |
| GET | `/api/admin/audit-log` | Daftar audit log |

## 14. Catatan Teknis

- Tabel akun memakai nama `user` (bukan `users` bawaan Laravel).
- Penamaan tabel tidak seragam: sebagian singular (`charger`, `keluhan`, `transaksi`) dan satu plural (`tarifs`).
- Beberapa relasi hanya berupa kolom index tanpa foreign key constraint, yaitu `charging_station.id_operator`, `sesi_charger.id_user`, `sesi_charger.id_tarif`, `keluhan.id_station`, `keluhan.id_charger`, `keluhan.id_sesi`, `perbaikan.id_keluhan`, `notifikasi.id_user`, `tarifs.id_charger`, dan pivot `kendaraan_konektor`.
- Model `Transaksi` masih kosong; sebagian besar query transaksi memakai query builder.
- Login web dan API berbagi controller yang sama; token Sanctum hanya dibuat untuk role admin.
- Estimasi biaya memakai target energi saat mulai, sedangkan biaya akhir memakai energi aktual saat sesi diakhiri.
- Kelebihan pembayaran tidak dikembalikan secara nyata, hanya dicatat sebagai simulasi pengembalian dana pada notifikasi.
- Dashboard operator menampilkan data seluruh stasiun; halaman kelola stasiun dan daftar keluhan dibatasi pada stasiun milik operator.
