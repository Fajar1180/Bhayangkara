# Saka Bhayangkara — SIAKAD PKT

Aplikasi web internal untuk manajemen data anggota, kegiatan, absensi, penilaian, materi, dan laporan di satu pangkalan Saka Bhayangkara.

---

## 🧩 Fitur Utama

- **Pembagian peran (RBAC):** Admin, Pembina, dan Anggota.
- **Manajemen anggota:** CRUD profil (NIA/NIS, foto, status), reset password, aktif/nonaktif.
- **Kegiatan:** CRUD kegiatan, publikasi, penugasan pembina (Admin & Pembina).
- **Absensi:** input massal per kegiatan, 4 status (Hadir/Izin/Sakit/Alpa), jejak audit.
- **Penilaian:** input nilai 0–100, 3 komponen (Disiplin/Keaktifan/Kerjasama), rata-rata otomatis.
- **Materi:** unggah berkas, pengelompokan kategori, tautan eksternal, unduhan.
- **Laporan:** rekapitulasi absensi dan nilai per kegiatan serta per anggota.
- **Jejak audit:** pencatatan perubahan pada absensi dan penilaian.
- **Landing page + dashboard** dan manajemen profil pengguna.

---

## 🛠️ Tech Stack

| Komponen | Teknologi |
|---|---|
| Framework | Laravel 12 |
| Bahasa | PHP 8.2+ |
| Basis data | MySQL 8.0 / MariaDB 10.4+ |
| Template | Blade |
| Front-end | Tailwind CSS 3, Alpine.js 3, Bootstrap Icons |
| Build tool | Vite |
| Node.js | 18+ (untuk Vite) |

---

## 🚀 Instalasi & Penyiapan

Prasyarat: PHP 8.2+, Composer, MySQL/MariaDB, dan Node.js 18+.

```bash
# 1. Salin konfigurasi lingkungan
cp .env.example .env

# 2. Buat aplikasi
composer install
php artisan key:generate

# 3. Siapkan basis data (buat database-nya dulu)
#    Nama DB: bhayangkara
CREATE DATABASE bhayangkara CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 4. Isi kredensial DB pada .env, lalu migrasi + seed
php artisan migrate
php artisan db:seed

# 5. Tautkan penyimpanan berkas
php artisan storage:link

# 6. Bangun aset front-end
npm install
npm run build
```

### Kredensial seed (hasil `db:seed`)

```
Admin    admin@bhayangkara.local    admin123
Pembina  pembina1@bhayangkara.local pembina123
Anggota  anggota1@bhayangkara.local anggota123
```

> Ganti kredensial tersebut untuk lingkungan produksi.

---

## ▶️ Menjalankan Aplikasi

```bash
# Server pengembangan
php artisan serve
# Akses: http://localhost:8000

# Mode produksi
composer install --no-dev
php artisan config:cache route:cache view:cache
npm run build
# Jalankan di balik web server (Apache/Nginx) dengan docroot `public/`
```

---

## 🚀 Cara Menjalankan (Live Demo)

Langkah singkat untuk menjalankan aplikasi secara lokal:

1. **Klon repo & masuk ke folder**
   ```bash
   git clone https://github.com/Fajar1180/Bhayangkara.git
   cd Bhayangkara
   ```
2. **Pasang dependensi PHP**
   ```bash
   composer install
   ```
3. **Siapkan environment**
   ```bash
   cp .env.example .env
   ```
   Edit `.env`:
   - `DB_CONNECTION=mysql`
   - `DB_DATABASE=bhayangkara_db` (buat dulu: `CREATE DATABASE bhayangkara_db;`)
   - `DB_USERNAME=root`
   - `DB_PASSWORD=` (sesuaikan password MySQL Anda)
4. **Generate key aplikasi**
   ```bash
   php artisan key:generate
   ```
5. **Migrasi & seed data**
   ```bash
   php artisan migrate --seed
   ```
6. **Bangun aset front-end**
   ```bash
   npm install
   npm run build
   ```
7. **Jalankan server**
   ```bash
   php artisan serve
   ```
8. **Buka di browser**
   ```
   http://localhost:8000
   ```
   Login pakai akun seed (lihat bagian [Kredensial seed](#kredensial-seed-hasil-dbseed)).

> Catatan: user hasil seed belum diverifikasi email. Jalankan sekali untuk
> memverifikasi semua user agar menu dashboard bisa diakses:
> `php artisan tinker` → `DB::table("users")->update(["email_verified_at" => now()]);`

---

## 📸 Tampilan Aplikasi

### Halaman Login

![Halaman login](docs/img/01-login.png)

Formulir masuk dengan email dan password.

---

### Dashboard

![Dashboard utama](docs/img/02-dashboard.png)

Ringkasan setelah login sebagai admin.

---

### Kegiatan

![Manajemen kegiatan](docs/img/03-kegiatan.png)

Daftar kegiatan Saka Bhayangkara.

---

### Absensi

![Rekap absensi](docs/img/04-absensi.png)

Input dan rekapitulasi kehadiran per kegiatan.

---

### Anggota

![Manajemen anggota](docs/img/05-anggota.png)

Kelola data anggota per pangkalan.

---

## 📁 Struktur Proyek

```
app/
├── Http/
│   ├── Controllers/        # Dashboard, Member, Event, Attendance, Score, Material, Report, Profile, Auth
│   ├── Middleware/         # CheckRole (pengecekan RBAC)
│   └── Requests/           # Form request (store/update per resource)
├── Models/                 # User, Role, Member, Event, Attendance, Score, Material, MaterialCategory, AuditLog
├── Policies/               # MemberPolicy
└── View/Components/        # AppLayout, GuestLayout

database/
├── migrations/            # Skema tabel (roles, users, members, events, attendances, scores, materials, audit_logs)
└── seeders/               # Seed roles, users, events, absensi, nilai, materi

resources/
├── views/                 # Blade (layouts, dashboard, members, events, attendances, scores, materials, reports)
├── css/app.css            # Tailwind
└── js/app.js              # Alpine.js

routes/
└── web.php                # Rute berbasiskan peran
```

---

## 🔗 Rute Utama (ringkas)

| Modul | Akses |
|---|---|
| Anggota (CRUD + reset pw + toggle status) | Admin |
| Kegiatan (CRUD) | Admin & Pembina |
| Absensi (input massal, kelola, rekap) | Admin & Pembina; rekap per anggota untuk semua |
| Penilaian (input massal, kelola, rekap) | Admin & Pembina; rekap per anggota untuk semua |
| Materi (unggah, kelola, unduh) | Kelola: Admin & Pembina; lihat/unduh: semua |
| Laporan (absensi, nilai, per anggota) | Admin & Pembina |

---

## 🗄️ Skema Database

- **users** — id, role_id, name, email, password, active, timestamps
- **roles** — id, name, slug, description, timestamps
- **members** — id, user_id, nia_nis, birth_place, birth_date, address, phone, photo_path, joined_date, status, timestamps
- **events** — id, pembina_id, title, date, start_time, end_time, location, description, status, timestamps
- **attendances** — id, event_id, member_id, status, notes, created_by, updated_by, timestamps
- **scores** — id, event_id, member_id, discipline, activeness, cooperation, notes, created_by, updated_by, timestamps
- **materials** — id, category_id, title, description, file_path, link, created_by, timestamps
- **material_categories** — id, name, description, timestamps
- **audit_logs** — id, user_id, action, model_type, model_id, old_values, new_values, description, ip_address, created_at

---

## 🐛 Pemecahan Masalah

```bash
# Bersihkan cache
php artisan cache:clear && php artisan config:clear

# Buat ulang autoloader
composer dump-autoload

# Reset basis data
php artisan migrate:fresh --seed

# Tautkan penyimpanan
php artisan storage:link
```

---

**Framework:** Laravel 12 · **Bahasa:** PHP 8.2+ · **Lisensi:** internal
