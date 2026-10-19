# Affiliate Hub

Affiliate Hub adalah aplikasi web berbasis Laravel untuk mengelola ekosistem affiliate marketing: merek, produk, affiliator, campaign, pendaftaran affiliator, pengumpulan konten video, persetujuan, dan analisis performa konten.

Dokumen ini menjelaskan fitur yang tersedia berdasarkan implementasi kode saat ini, cara instalasi, struktur data, endpoint, serta catatan penting untuk pengembangan lanjutan.

## Teknologi

- PHP `^8.3`
- Laravel `^13.8`
- Blade Templates
- Vite `^8`
- Tailwind CSS `^4`
- PostgreSQL sebagai konfigurasi database pada `.env.example`
- Laravel Session, Cache, dan Queue berbasis database
- PHPUnit untuk pengujian

## Fitur Utama

### Autentikasi dan profil affiliator

- Landing page pada `/`.
- Registrasi akun dengan nama, email, password, provinsi, gender, kontak, dan profil sosial media opsional (TikTok, Instagram, Shopee).
- Penyimpanan follower dan GMV TikTok/Shopee.
- Login, logout, hashing password, login otomatis setelah registrasi, invalidasi session, dan regenerasi CSRF token.
- Middleware `guest` dan `auth` melindungi route sesuai status login.

### Dashboard admin

- Total merek, produk, affiliator, dan video.
- Daftar video terbaru.
- Peringkat/top brand berdasarkan aktivitas konten.
- Ringkasan statistik dan navigasi modul admin.

### Dashboard affiliator

- Ringkasan follower TikTok, Instagram, dan Shopee.
- Informasi kelengkapan profil.
- Daftar campaign yang telah diikuti.
- Ringkasan aktivitas affiliate.

### Manajemen merek dan produk

Admin dapat menambah, melihat, mengubah, dan menghapus merek serta produk. Produk memiliki merek, nama, harga, dan URL produk. URL wajib valid dan nama produk maksimal 255 karakter. Admin juga dapat membuka daftar produk berdasarkan merek serta melihat affiliator/video yang terkait dengan produk.

Penghapusan merek/produk menggunakan foreign key cascade sesuai konfigurasi database.

### Manajemen campaign

Admin dapat membuat, melihat, mengubah, dan menghapus campaign dengan data:

- Nama, tanggal mulai, dan tanggal selesai.
- Produk, target jumlah video, serta komisi/rate per produk.
- Platform dan kriteria follower/GMV per platform.
- Tipe rate, deskripsi, dan SOW.
- Batas maksimal affiliator dan target total video.
- File brief.

File brief yang diterima: PDF, DOCX, PNG, JPG, atau JPEG, maksimal 5 MB. File disimpan pada disk `public` di direktori `campaign_briefs`. Saat diganti, file lama dihapus dari storage.

### Pendaftaran dan approval campaign

1. Affiliator melihat campaign aktif.
2. Affiliator mengirim pendaftaran.
3. Sistem mencegah pendaftaran campaign ganda untuk affiliator yang sama.
4. Admin melihat pendaftaran yang menunggu persetujuan.
5. Admin menyetujui affiliator.
6. Affiliator yang disetujui dapat mengakses dashboard campaign.

### Pendaftaran produk affiliate

Affiliator melihat produk yang belum terdaftar dan produk yang sudah menjadi etalase promosinya. Sistem mengecek pendaftaran ganda. Pada detail produk, affiliator dapat melihat target video, status kelengkapan, riwayat video, dan menambahkan URL video baru.

### Submission video campaign

Affiliator dapat mengirim URL video, hook, CTA, dan data submission lain yang digunakan oleh alur campaign. Affiliator dapat melihat progres per produk. Admin dapat melihat progres semua affiliator dan menambahkan catatan internal pada video.

### Analisis campaign

Halaman analisis menampilkan ringkasan performa campaign dan produk, konten yang masuk, serta analisis hook dan CTA yang tersedia pada submission video.

## Hak Akses

| Konteks | Kemampuan |
|---|---|
| Belum login | Landing page, registrasi, login |
| Sudah login | Dashboard, merek, produk, campaign, pendaftaran, submission, approval, analisis |

Saat ini belum ada middleware role admin/affiliator terpisah. Penentuan tampilan dilakukan oleh controller berdasarkan data pengguna dan alur halaman.

## Daftar Route

### Publik dan autentikasi

| Method | URL | Nama route | Keterangan |
|---|---|---|---|
| GET | `/` | `home` | Landing page |
| POST | `/register` | `register` | Registrasi akun dan profil affiliator |
| POST | `/login` | `login.post` | Login |
| POST | `/logout` | `logout` | Logout |

### Dashboard, merek, dan produk

| Method | URL | Nama route | Keterangan |
|---|---|---|---|
| GET | `/dashboard` | `dashboard` | Dashboard utama |
| GET | `/dashboard/merek` | `dashboard.merek` | Halaman merek dan produk |
| GET | `/dashboard/affiliator` | `admin.affiliator` | Direktori affiliator |
| Resource | `/merek` | `merek.*` | CRUD merek |
| Resource | `/produk` | `produk.*` | CRUD produk |
| GET | `/admin/merek/{id}/produk` | `admin.merek.produk` | Produk per merek |
| GET | `/admin/produk/{id}/affiliator` | `admin.produk.affiliator` | Affiliator/video per produk |
| GET | `/dashboard/produk` | `affiliator.produk` | Daftar produk affiliate |
| POST | `/dashboard/produk` | `affiliator.daftar` | Daftar produk |
| GET | `/affiliator/produk/{id}` | `affiliator.produk.detail` | Detail produk affiliate |
| POST | `/affiliator/produk` | `affiliator.produk.video` | Tambah URL video produk |

### Campaign

| Method | URL | Nama route | Keterangan |
|---|---|---|---|
| Resource | `/campaign` | `campaign.*` | CRUD campaign |
| GET | `/campaign/approve` | `campaign.approve` | Daftar approval |
| POST | `/campaign/approve/{id}` | `campaign.approve_affiliator` | Approve pendaftaran |
| GET | `/campaign/{id}/analisis` | `campaign.analisis` | Analisis campaign |
| GET | `/affiliator/campaign` | `affiliator.campaign` | Campaign aktif |
| POST | `/affiliator/campaign` | `affiliator.campaign.join` | Join campaign |
| GET | `/affiliator/campaign/{id}` | `affiliator.campaign.detail` | Dashboard campaign affiliator |
| GET | `/campaign/{id}/products` | `affiliator.campaign.products` | Produk campaign |
| GET | `/campaign/{id}/products/{id_produk}` | `affiliator.campaign.products.detail` | Detail submission affiliator |
| GET | `/campaign/{id}/products/admin/{id_produk}` | `affiliator.campaign.products.detail.admin` | Detail submission admin |
| POST | `/affiliator/video/store` | `affiliator.video.store` | Simpan submission video |
| PUT | `/admin/video/{id}/note` | - | Ubah catatan internal video |

## Struktur Database

| Tabel | Fungsi |
|---|---|
| `users` | Akun login |
| `affiliator` | Profil sosial media dan data demografi |
| `merek` | Data merek |
| `produk` | Produk milik merek |
| `campaign` | Detail campaign pemasaran |
| `aff_handle` | Relasi campaign/produk dengan affiliator dan status approval |
| `up_video` | Video yang dikirim affiliator |
| `sessions` | Session database |
| `cache`, `cache_locks` | Cache database |
| `jobs`, `job_batches`, `failed_jobs` | Queue database |

Relasi konseptual:

```text
users 1──1 affiliator
merek 1──n produk
campaign 1──n aff_handle
affiliator 1──n aff_handle
aff_handle 1──n up_video
produk 1──n up_video
```

Field penting: `campaign.produk` dan `campaign.platform` berupa JSON; `aff_handle.is_approved` menyimpan approval; `up_video.trafic` berupa JSON opsional; `up_video.note` menyimpan catatan admin.

## Instalasi

### Prasyarat

- PHP 8.3+.
- Composer.
- Node.js dan npm.
- PostgreSQL, atau database lain yang didukung Laravel.

### Setup

```bash
composer install
copy .env.example .env
php artisan key:generate
```

Sesuaikan database di `.env`, lalu jalankan:

```bash
php artisan migrate
npm install
npm run build
php artisan storage:link
```

Untuk development:

```bash
composer run dev
```

Perintah tersebut menjalankan server Laravel, queue listener, dan Vite secara bersamaan. Alternatif manual:

```bash
php artisan serve
php artisan queue:listen --tries=1
npm run dev
```

Aplikasi biasanya tersedia di `http://localhost:8000`.

## Environment

Variabel penting pada `.env`:

| Variabel | Default contoh | Fungsi |
|---|---|---|
| `APP_NAME` | `Laravel` | Nama aplikasi |
| `APP_URL` | `http://localhost` | URL aplikasi |
| `APP_DEBUG` | `true` | Detail error development |
| `DB_CONNECTION` | `pgsql` | Driver database |
| `DB_HOST` | `127.0.0.1` | Host database |
| `DB_PORT` | `5432` | Port database |
| `DB_DATABASE` | `affiliate` | Nama database |
| `DB_USERNAME` | `root` | User database |
| `DB_PASSWORD` | kosong | Password database |
| `SESSION_DRIVER` | `database` | Penyimpanan session |
| `FILESYSTEM_DISK` | `local` | Disk file default |
| `QUEUE_CONNECTION` | `database` | Backend queue |
| `CACHE_STORE` | `database` | Backend cache |

Untuk production, gunakan `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` aman, serta jangan menyimpan kredensial database di repository.

## Pengujian dan Build

```bash
php artisan test
composer run test
npm run build
```

`composer run test` membersihkan konfigurasi lalu menjalankan test Laravel. Test yang tersedia saat ini masih berupa example test; tambahkan feature test untuk autentikasi, CRUD, approval, upload, dan pembatasan akses.

## Struktur Direktori

```text
app/Http/Controllers/   Controller autentikasi, dashboard, master data, dan campaign
app/Models/              Model Eloquent
database/migrations/     Struktur database
database/seeders/        Seeder database
resources/views/         Blade view admin, affiliator, campaign, dan layout
resources/css/           CSS aplikasi
resources/js/            Entry point JavaScript
routes/web.php           Route web aplikasi
public/                  Entry point dan aset publik
storage/                 Log, cache, dan file upload
```

## Catatan Implementasi

Dokumentasi ini mengikuti kode saat ini. Ada beberapa ketidaksesuaian yang perlu diselaraskan sebelum production:

1. Migration `campaign` mewajibkan `status` dan `merek_id`, tetapi controller create/update campaign belum mengisi kedua field tersebut.
2. Migration `aff_handle` mewajibkan `id_campaign`, `id_affiliator`, dan `produk`, sedangkan alur pendaftaran produk affiliate memakai `id_produk`. Tentukan apakah tabel ini untuk relasi campaign atau relasi produk umum, lalu selaraskan migration dan controller.
3. Migration `up_video` memiliki field wajib `id_produk`, `status_video`, `hook`, dan `cta`, sedangkan alur upload video lama hanya mengirim `id_affhandle` dan `link_video`. Alur lama dan campaign perlu disatukan atau diberi default yang jelas.
4. Route auth sudah menggunakan middleware login, tetapi belum ada middleware role khusus untuk membatasi operasi admin secara eksplisit.
5. Belum ada seeder data bisnis atau akun demo bawaan.
6. `migrate:fresh` hanya aman untuk development karena menghapus seluruh data.

## Lisensi

Project menggunakan struktur dan komponen Laravel. Detail lisensi aplikasi dapat ditetapkan oleh pemilik project sesuai kebutuhan distribusi.
