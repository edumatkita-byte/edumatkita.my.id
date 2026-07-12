<?php

/**
 * README - Certificate Plugin
 * Plugin untuk mengelola dan download sertifikat penyelesaian kursus
 */

# Certificate Plugin untuk Laravel LMS

## 📋 Daftar Isi
- [Fitur Utama](#fitur-utama)
- [Persyaratan](#persyaratan)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Penggunaan](#penggunaan)
- [API Documentation](#api-documentation)
- [Troubleshooting](#troubleshooting)

## ✨ Fitur Utama

- ✅ Generate sertifikat otomatis ketika siswa menyelesaikan 100% kursus
- ✅ Download sertifikat dalam format PDF dengan tampilan profesional
- ✅ Verifikasi sertifikat publik (tidak perlu login)
- ✅ API untuk integrasi sistem lain
- ✅ Nomor sertifikat unik dan trackable
- ✅ Tracking tanggal penerbitan, penyelesaian, dan persentase
- ✅ Dashboard siswa untuk melihat semua sertifikat
- ✅ Share link verifikasi sertifikat
- ✅ Daftar sertifikat dengan statistik

## 🔧 Persyaratan

- Laravel 5.5+
- PHP 7.0+
- MySQL 5.7+ atau sesuai database Anda
- Package: `barryvdh/laravel-dompdf` (untuk PDF generation)

## 📦 Instalasi

### 1. Copy File Plugin

Semua file plugin sudah tersedia di struktur ini:
```
public/Plugins/certificate/
├── src/
│   ├── CertificateController.php
│   └── CertificateService.php
├── views/
│   ├── index.blade.php
│   ├── show.blade.php
│   └── verify.blade.php
├── routes.php
├── helpers.php
├── plugin.json
└── INSTALLATION.php
```

Model Certificate sudah dibuat di: `app/Certificate.php`
Migration sudah dibuat di: `database/migrations/2026_05_27_create_certificates_table.php`

### 2. Update User Model

Tambahkan relationship ke file `app/User.php`:

```php
/**
 * Get certificates for this user
 */
public function certificates()
{
    return $this->hasMany(Certificate::class);
}
```

### 3. Jalankan Migration

```bash
php artisan migrate
```

Ini akan membuat tabel `certificates` dengan struktur:
- `id` - Primary key
- `user_id` - Foreign key ke users
- `course_id` - Foreign key ke courses
- `certificate_number` - Nomor unik (format: CERT-YYYY-MMDD-XXXXX)
- `file_path` - Path ke file PDF
- `issued_date` - Tanggal penerbitan
- `completed_at` - Tanggal penyelesaian kursus
- `completion_percentage` - Persentase penyelesaian
- `additional_info` - Info tambahan (JSON)
- `timestamps` - created_at, updated_at

### 4. Register Routes

Tambahkan ke file `routes/web.php`:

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

### 5. (Opsional) Autoload Certificate Plugin Files

Di file `bootstrap/autoload.php` atau `config/app.php`, pastikan namespace `CertificatePlugin` terauto-load.

Atau tambahkan di `composer.json`:

```json
"autoload": {
    "psr-4": {
        "CertificatePlugin\\": "public/Plugins/certificate/src/"
    }
}
```

Kemudian jalankan:
```bash
composer dump-autoload
```

### 6. Create Storage Directory

```bash
mkdir -p storage/app/public/certificates
php artisan storage:link
```

## 🎯 Konfigurasi

### 6a. Integrate dengan Course Completion

Di file `app/Http/Controllers/CourseController.php`, tambahkan trigger certificate generation di method `complete()`:

```php
public function complete($id)
{
    $user = auth()->user();
    $course = Course::find($id);
    
    // ... existing completion code ...
    
    // Generate certificate if 100% complete
    $certificateService = new \CertificatePlugin\CertificateService();
    if ($certificateService->canIssueCertificate($user, $course)['can_receive']) {
        $certificateService->issueCertificate($user, $course);
    }
    
    return redirect()->back()->with('success', 'Kursus selesai!');
}
```

### 6b. Add Link ke Dashboard Siswa

Di file dashboard siswa (misalnya `resources/views/dashboard/student.blade.php`), tambahkan:

```blade
<a href="{{ route('certificate.index') }}" class="btn btn-primary">
    <i class="fas fa-certificate"></i> Lihat Sertifikat Saya
</a>
```

## 📖 Penggunaan

### Untuk Siswa

1. **Lihat Semua Sertifikat**
   - Buka: `/certificate`
   - Tampilkan daftar semua sertifikat yang sudah diterima

2. **Lihat Detail Sertifikat**
   - Buka: `/certificate/course/{courseId}`
   - Tampilkan tampilan sertifikat yang dapat di-print atau di-download

3. **Download PDF**
   - Klik tombol "Download PDF" di halaman detail sertifikat
   - File akan terdownload dengan nama: `Sertifikat_[NamaSiswa]_[NamaKursus].pdf`

### Untuk Publik / Verifikasi

1. **Verifikasi Sertifikat**
   - Buka: `/certificate/verify`
   - Masukkan nomor sertifikat (format: CERT-YYYY-MMDD-XXXXX)
   - Lihat detail sertifikat tanpa perlu login

2. **Share Link Verifikasi**
   - Dari halaman detail sertifikat, klik "Share"
   - Link akan otomatis disalin atau di-share via social media

### Dalam Kode

```php
// Get certificate service
$service = new \CertificatePlugin\CertificateService();

// Check if user can receive certificate
$result = $service->canIssueCertificate($user, $course);
// Result: ['can_receive' => bool, 'message' => string, 'percentage' => float]

// Get completion percentage
$percent = $service->getCompletionPercentage($user, $course);

// Issue certificate
$certificate = $service->issueCertificate($user, $course);

// Get user certificates
$certs = $service->getUserCertificates($user);

// Generate PDF
$service->generatePDF($certificate);

// Download certificate
$service->downloadCertificate($certificate);

// Verify certificate
$cert = $service->verifyCertificate('CERT-2026-0527-12345');
```

### Menggunakan Helper Functions

```php
// Check if can issue
if (canIssueCertificate($user, $course)) {
    // User berhak dapat sertifikat
}

// Get certificate
$cert = getCertificateForCourse($user, $course);

// Get completion percentage
$percent = getUserCompletionPercentage($user, $course);

// Get service
$service = certificateService();
```

## 🔌 API Documentation

### 1. Get Certificate Status (AJAX)

**Endpoint:** `GET /certificate/status/{courseId}`

**Response:**
```json
{
    "can_receive": true,
    "percentage": 100.5,
    "message": "Anda berhak menerima sertifikat",
    "certificate_issued": true,
    "certificate_id": 1,
    "certificate_number": "CERT-2026-0527-12345"
}
```

### 2. Verify Certificate (Public)

**Endpoint:** `GET /certificate/api/{certificateNumber}`

**Response Success:**
```json
{
    "status": "success",
    "data": {
        "certificate_number": "CERT-2026-0527-12345",
        "student_name": "Nama Siswa",
        "course_title": "Nama Kursus",
        "issued_date": "27 Mei 2026",
        "completion_percentage": 100,
        "instructor": "Nama Instruktur"
    }
}
```

**Response Error:**
```json
{
    "status": "error",
    "message": "Sertifikat tidak ditemukan"
}
```

## 🐛 Troubleshooting

### 1. Tabel certificates tidak ada

**Solusi:**
```bash
php artisan migrate
```

### 2. Class not found: CertificatePlugin\CertificateController

**Solusi:**
- Pastikan namespace sudah terdaftar di `composer.json`
- Jalankan: `composer dump-autoload`
- Restart Laravel development server

### 3. Certificate tidak bisa di-download

**Solusi:**
- Pastikan `storage/app/public/certificates` writable
- Jalankan: `chmod -R 755 storage/app/public/certificates`
- Jalankan: `php artisan storage:link`
- Restart server

### 4. PDF tidak generate otomatis

**Solusi:**
- Pastikan `barryvdh/laravel-dompdf` terinstall
- Jalankan: `composer require barryvdh/laravel-dompdf`
- Publish config: `php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"`

### 5. Route tidak ditemukan

**Solusi:**
- Clear route cache: `php artisan route:clear`
- Restart server
- Pastikan routes sudah di-register di `routes/web.php`

## 📋 Struktur Database

### Tabel: certificates

```sql
CREATE TABLE certificates (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    course_id BIGINT UNSIGNED NOT NULL,
    certificate_number VARCHAR(255) UNIQUE NOT NULL,
    file_path VARCHAR(255) NULL,
    issued_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NOT NULL,
    completion_percentage DECIMAL(5,2) DEFAULT 100,
    additional_info JSON NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    
    INDEX idx_user_id (user_id),
    INDEX idx_course_id (course_id),
    INDEX idx_user_course (user_id, course_id),
    INDEX idx_certificate_number (certificate_number)
);
```

## 📝 License

Dibuat khusus untuk LMS Platform Anda.

## 👨‍💻 Support

Jika mengalami masalah, silakan:
1. Check logs: `storage/logs/laravel.log`
2. Clear cache: `php artisan cache:clear`
3. Clear views: `php artisan view:clear`
4. Restart server

