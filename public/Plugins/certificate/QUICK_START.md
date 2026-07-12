<?php

/**
 * CERTIFICATE PLUGIN - QUICK START GUIDE
 * Panduan Cepat untuk Setup Certificate Plugin
 * 
 * Ikuti langkah-langkah di bawah ini untuk mengaktifkan plugin sertifikat
 */

?>

# 🚀 QUICK START GUIDE - Certificate Plugin

## Setup Checklist

Ikuti langkah-langkah berikut secara berurutan:

### ✅ Step 1: Copy Files (Sudah Selesai)
- [x] Model: `app/Certificate.php`
- [x] Migration: `database/migrations/2026_05_27_create_certificates_table.php`
- [x] Controller: `public/Plugins/certificate/src/CertificateController.php`
- [x] Service: `public/Plugins/certificate/src/CertificateService.php`
- [x] Views: `public/Plugins/certificate/views/*.blade.php`
- [x] Routes: `public/Plugins/certificate/routes.php`
- [x] Helpers: `public/Plugins/certificate/helpers.php`

### ✅ Step 2: Update User Model
**File:** `app/User.php`

```php
// Tambahkan relationship di class User:

/**
 * Get certificates for this user
 */
public function certificates()
{
    return $this->hasMany(Certificate::class);
}
```

**Status:** ✅ Sudah Dilakukan

### ⏳ Step 3: Run Migration

**Command:**
```bash
php artisan migrate
```

**Fungsi:**
- Membuat tabel `certificates` di database
- Tabel berisi fields untuk menyimpan data sertifikat

**Verifikasi:**
```bash
php artisan tinker
>>> DB::table('certificates')->count()
```

### ⏳ Step 4: Register Routes

**File:** `routes/web.php`

**Tambahkan di akhir file:**
```php
// Certificate Plugin Routes
Route::middleware(['web', 'auth'])->prefix('certificate')->name('certificate.')->group(function () {
    Route::get('/', 'CertificatePlugin\CertificateController@index')->name('index');
    Route::get('/course/{courseId}', 'CertificatePlugin\CertificateController@show')->name('show');
    Route::get('/download/{certificateId}', 'CertificatePlugin\CertificateController@download')->name('download');
    Route::get('/status/{courseId}', 'CertificatePlugin\CertificateController@getStatus')->name('status');
});

// Public certificate verification
Route::prefix('certificate')->name('certificate.')->group(function () {
    Route::get('/verify', 'CertificatePlugin\CertificateController@verify')->name('verify');
    Route::get('/api/{certificateNumber}', 'CertificatePlugin\CertificateController@api')->name('api');
});
```

**Atau, gunakan file routes yang sudah dibuat:**
```php
// Di routes/web.php, bisa include file routes plugin:
include base_path('public/Plugins/certificate/routes.php');
```

### ⏳ Step 5: Update CourseController

**File:** `app/Http/Controllers/CourseController.php`

**1. Add Use Statement:**
```php
use CertificatePlugin\CertificateService;
```

**2. Modify complete() method:**

Cari method `complete()` dan tambahkan kode berikut sebelum return statement:

```php
// Generate certificate if 100% complete
$certificateService = new CertificateService();
$canReceive = $certificateService->canIssueCertificate($user, $course);

if ($canReceive['can_receive']) {
    $certificate = $certificateService->issueCertificate($user, $course);
    $certificateService->generatePDF($certificate);
    
    return redirect()->back()->with('success', 
        'Selamat! Kursus selesai. <a href="' . route('certificate.show', $course->id) . '">Lihat Sertifikat</a>'
    );
}

return redirect()->back()->with('success', 'Progres kursus updated');
```

### ⏳ Step 6: Create Storage Directory

**Command:**
```bash
mkdir -p storage/app/public/certificates
php artisan storage:link
```

**Tujuan:**
- Membuat folder untuk menyimpan PDF sertifikat
- Membuat symbolic link agar file bisa diakses via URL

### ⏳ Step 7: Add Certificate Link to Dashboard

**File:** `resources/views/dashboard/student.blade.php` (atau dashboard siswa Anda)

**Tambahkan:**
```blade
<a href="{{ route('certificate.index') }}" class="btn btn-primary">
    <i class="fas fa-certificate"></i> Lihat Sertifikat Saya
</a>
```

### ⏳ Step 8: Add Certificate Widget to Course Page

**File:** `resources/views/course/show.blade.php`

**Tambahkan di bagian sidebar atau akhir page:**
```blade
@auth
    <div class="mb-3">
        @include('certificate.widget', ['course' => $course])
    </div>
@endauth
```

### ⏳ Step 9: Composer Dump Autoload

**Command:**
```bash
composer dump-autoload
```

**Tujuan:**
- Memastikan namespace `CertificatePlugin` teregister dengan benar

### ⏳ Step 10: Clear Cache

**Commands:**
```bash
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan config:clear
```

---

## 🔗 Akses Routes

Setelah setup selesai, Anda dapat mengakses:

### Public Routes (Tidak Perlu Login)
- **Verifikasi Sertifikat:** `http://your-domain.com/certificate/verify`
- **API Verifikasi:** `http://your-domain.com/certificate/api/CERT-2026-0527-12345`

### Protected Routes (Perlu Login)
- **Daftar Sertifikat:** `http://your-domain.com/certificate`
- **Detail Sertifikat:** `http://your-domain.com/certificate/course/{courseId}`
- **Download PDF:** `http://your-domain.com/certificate/download/{certificateId}`
- **Status Check:** `http://your-domain.com/certificate/status/{courseId}`

---

## 📝 Database Structure

Tabel `certificates` akan berisi:

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT | Primary Key |
| user_id | BIGINT | Foreign Key ke users |
| course_id | BIGINT | Foreign Key ke courses |
| certificate_number | VARCHAR | Nomor unik sertifikat |
| file_path | VARCHAR | Path ke file PDF |
| issued_date | TIMESTAMP | Tanggal penerbitan |
| completed_at | TIMESTAMP | Tanggal penyelesaian kursus |
| completion_percentage | DECIMAL | % penyelesaian kursus |
| additional_info | JSON | Info tambahan (nama, email, dll) |
| created_at | TIMESTAMP | Auto timestamp |
| updated_at | TIMESTAMP | Auto timestamp |

---

## 🧪 Testing

### Test 1: Verify Database
```bash
php artisan tinker
>>> DB::table('certificates')->first()
```

### Test 2: Access Certificate Page
Buka browser: `http://localhost/certificate`
(Harus login sebagai siswa terlebih dahulu)

### Test 3: Verify Public Certificate
Buka browser: `http://localhost/certificate/verify`
(Tidak perlu login)

### Test 4: Check Routes
```bash
php artisan route:list | grep certificate
```

---

## 🐛 Troubleshooting

### Error: Class not found "CertificatePlugin\CertificateController"
**Solusi:**
```bash
composer dump-autoload
php artisan route:clear
```

### Error: Table certificates doesn't exist
**Solusi:**
```bash
php artisan migrate
```

### Error: Storage directory not writable
**Solusi:**
```bash
chmod -R 755 storage/app/public
chown -R www-data:www-data storage/app/public
```

### Certificate PDF tidak generate
**Solusi:**
```bash
composer require barryvdh/laravel-dompdf
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

---

## 📚 Files Reference

| File | Location | Purpose |
|------|----------|---------|
| Certificate.php | app/ | Model untuk sertifikat |
| CertificateController.php | public/Plugins/certificate/src/ | Controller untuk handle routes |
| CertificateService.php | public/Plugins/certificate/src/ | Business logic sertifikat |
| routes.php | public/Plugins/certificate/ | Route definitions |
| helpers.php | public/Plugins/certificate/ | Helper functions |
| index.blade.php | public/Plugins/certificate/views/ | Daftar sertifikat |
| show.blade.php | public/Plugins/certificate/views/ | Detail sertifikat |
| verify.blade.php | public/Plugins/certificate/views/ | Halaman verifikasi |
| template.blade.php | resources/views/certificate/ | Template PDF |
| widget.blade.php | resources/views/certificate/ | Certificate widget |
| Migration | database/migrations/ | Database migration |

---

## 💡 Tips & Tricks

### 1. Custom Certificate Message
Di `resources/views/certificate/show.blade.php`, ubah template sesuai kebutuhan

### 2. Auto-Generate Certificate
Pastikan method `complete()` di CourseController memanggil CertificateService

### 3. Share Certificate
Tombol "Share" secara otomatis copy URL verifikasi ke clipboard

### 4. API Integration
Gunakan endpoint API untuk integrasi dengan sistem lain:
```bash
curl "http://your-domain.com/certificate/api/CERT-2026-0527-12345"
```

---

## 📞 Support

Jika ada pertanyaan atau masalah:
1. Baca file [README.md](README.md)
2. Cek [INTEGRATION_GUIDE.php](INTEGRATION_GUIDE.php)
3. Lihat [EXAMPLE_IMPLEMENTATION.php](EXAMPLE_IMPLEMENTATION.php)
4. Check [INSTALLATION.php](INSTALLATION.php)

---

## ✅ Summary

Certificate Plugin sudah siap digunakan untuk:
- ✅ Generate sertifikat otomatis saat 100% penyelesaian
- ✅ Download PDF sertifikat
- ✅ Verifikasi publik tanpa login
- ✅ API untuk integrasi
- ✅ Tracking sertifikat siswa
- ✅ Statistics dan reporting

Selamat menggunakan Certificate Plugin! 🎓

