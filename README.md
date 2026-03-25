# Saka Bhayangkara - Sistem Informasi Pangkalan

Aplikasi web internal untuk manajemen data anggota, kegiatan, absensi, dan penilaian di satu pangkalan Saka Bhayangkara.

---

## 🔧 Spesifikasi Teknis

| Item | Versi |
|------|-------|
| **Laravel** | 12.x |
| **PHP** | 8.2+  |
| **Database** | MySQL 8.0 / MariaDB 10.4+ |
| **Node.js** | 18+ (untuk Vite) |
| **UI Framework** | Bootstrap 5 + Blade |

---

## 🚀 Setup Cepat

### 1. Install Dependencies
```bash
composer install
npm install
```

### 2. Setup Environment & Database
```bash
# Database configuration di .env sudah ada:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bhayangkara
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Create Database (Via MySQL Console)
```sql
CREATE DATABASE bhayangkara CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Run Migrations & Seeders
```bash
php artisan migrate
php artisan db:seed
```

### 5. Setup File Storage
```bash
php artisan storage:link
```

### 6. Run Development Server
```bash
php artisan serve
# Akses: http://localhost:8000
```

---

## 🔐 Login Credentials

```
Admin:
  Email: admin@bhayangkara.local
  Password: admin123

Pembina 1:
  Email: pembina1@bhayangkara.local
  Password: pembina123

Anggota 1:
  Email: anggota1@bhayangkara.local
  Password: anggota123
```

---

## ✨ Fitur Utama

- ✅ **RBAC:** Admin, Pembina, Anggota
- ✅ **Manajemen Anggota:** CRUD profil, NIA/NIS, foto, status
- ✅ **Kegiatan:** CRUD, publikasi, assign pembina
- ✅ **Absensi:** Input bulk, 4 status (Hadir/Izin/Sakit/Alpa), audit trail
- ✅ **Penilaian:** Input nilai (0-100), 3 komponen (Disiplin/Keaktifan/Kerjasama), auto average
- ✅ **Materi:** Upload file, kategori, link eksternal
- ✅ **Laporan:** Rekap absensi & nilai per kegiatan/anggota
- ✅ **Audit Log:** Track perubahan absensi & penilaian

---

## 📁 Project Structure

```
app/Http/
├── Controllers/
│   ├── DashboardController.php
│   ├── MemberController.php
│   ├── EventController.php
│   ├── AttendanceController.php
│   ├── ScoreController.php
│   ├── MaterialController.php
│   └── ReportController.php
├── Middleware/
│   └── CheckRole.php
└── Requests/
    ├── StoreMemberRequest.php
    ├── StoreEventRequest.php
    ├── StoreAttendanceRequest.php
    ├── StoreScoreRequest.php
    └── StoreMaterialRequest.php

app/Models/
├── User.php
├── Role.php
├── Member.php
├── Event.php
├── Attendance.php
├── Score.php
├── Material.php
├── MaterialCategory.php
└── AuditLog.php

database/migrations/
├── create_roles_table.php
├── create_members_table.php
├── create_events_table.php
├── create_attendances_table.php
├── create_scores_table.php
├── create_material_categories_table.php
├── create_materials_table.php
└── create_audit_logs_table.php

resources/views/
├── layouts/
│   ├── app.blade.php
│   └── navigation.blade.php
├── dashboard.blade.php
├── members/
│   ├── index.blade.php (✅ Done)
│   ├── create.blade.php (TODO)
│   ├── edit.blade.php (TODO)
│   └── show.blade.php (TODO)
├── events/
├── attendances/
├── scores/
├── materials/
└── reports/
```

---

## 📋 Views yang Perlu Dibuat

Gunakan template di bawah untuk membuat views yang belum ada:

### Template: Form Input
```blade
@extends('layouts.app')

@section('content')
<x-app-layout>
    <x-slot name="header">
        <h2>{{ isset($model) ? 'Edit' : 'Tambah' }} [Resource Name]</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </div>
            @endif

            <form action="{{ isset($model) ? route('resource.update', $model) : route('resource.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data"
                  class="bg-white shadow rounded-lg p-6">
                @csrf
                @if(isset($model))
                    @method('PATCH')
                @endif

                <!-- Form fields here -->

                <div class="mt-6 flex gap-4">
                    <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded">Simpan</button>
                    <a href="{{ route('resource.index') }}" class="bg-gray-600 text-white py-2 px-4 rounded">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
@endsection
```

**Views Todo:**
- members/{create, edit, show}
- events/{index, create, edit, show}
- attendances/{index, input-by-event, show, edit, report-member}
- scores/{index, input-by-event, show, edit, report-member}
- materials/{create, edit, show}
- reports/{attendance, score, member}
- errors/{403, 404}

---

## 🔗 API Routes

**Members (Admin):**
- `GET /members` - List
- `POST /members` - Create
- `GET /members/{id}` - View
- `PATCH /members/{id}` - Update
- `DELETE /members/{id}` - Delete
- `POST /members/{id}/reset-password` - Reset pw
- `POST /members/{id}/toggle-status` - Toggle aktif

**Events (Admin & Pembina):**
- `GET /events` - List
- `POST /events` - Create
- `PATCH /events/{id}` - Update
- `DELETE /events/{id}` - Delete

**Attendances:**
- `GET /attendances` - List
- `GET /events/{event}/attendances/input` - Bulk input form
- `POST /events/{event}/attendances` - Bulk save
- `GET /members/{member}/attendances` - Report per anggota

**Scores:**
- `GET /scores` - List
- `GET /events/{event}/scores/input` - Bulk input form
- `POST /events/{event}/scores` - Bulk save
- `GET /members/{member}/scores` - Report per anggota

**Materials:**
- `GET /materials` - List (all)
- `POST /materials` - Create (admin/pembina)
- `GET /materials/{id}` - View (all)
- `GET /materials/{id}/download` - Download (all)

**Reports:**
- `GET /reports/attendance` - Laporan absensi
- `GET /reports/score` - Laporan nilai
- `GET /reports/member` - Laporan per anggota (admin)

---

## 🐛 Troubleshooting

```bash
# Clear cache
php artisan cache:clear && php artisan config:clear

# Regenerate autoload
composer dump-autoload

# Reset database
php artisan migrate:reset
php artisan migrate
php artisan db:seed

# Storage
php artisan storage:link

# Different port
php artisan serve --port=8001
```

---

## 📖 Documentation

Untuk dokumentasi lengkap tentang struktur database, lihat bagian "DATABASE SCHEMA" di bawah.

### Database Schema

**users:** id, role_id, name, email, password, active, timestamps

**roles:** id, name, slug, description, timestamps

**members:** id, user_id, nia_nis, birth_place, birth_date, address, phone, photo_path, joined_date, status, timestamps

**events:** id, pembina_id, title, date, start_time, end_time, location, description, status, timestamps

**attendances:** id, event_id, member_id, status, notes, created_by, updated_by, timestamps

**scores:** id, event_id, member_id, discipline, activeness, cooperation, notes, created_by, updated_by, timestamps

**materials:** id, category_id, title, description, file_path, link, created_by, timestamps

**material_categories:** id, name, description, timestamps

**audit_logs:** id, user_id, action, model_type, model_id, old_values, new_values, description, ip_address, created_at

---

**Created:** 2024
**Framework:** Laravel 12
**License:** Internal Use

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
