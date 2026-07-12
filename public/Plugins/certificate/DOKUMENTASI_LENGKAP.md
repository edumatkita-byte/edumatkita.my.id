# 📚 DOKUMENTASI LENGKAP - CERTIFICATE PLUGIN

## Daftar Isi

1. [Pengenalan](#pengenalan)
2. [Fitur Utama](#fitur-utama)
3. [Persyaratan Sistem](#persyaratan-sistem)
4. [Instalasi Lengkap](#instalasi-lengkap)
5. [Konfigurasi](#konfigurasi)
6. [Penggunaan](#penggunaan)
7. [Struktur Database](#struktur-database)
8. [API Documentation](#api-documentation)
9. [FAQ](#faq)
10. [Troubleshooting](#troubleshooting)

---

## 🎓 Pengenalan

Certificate Plugin adalah plugin untuk Laravel LMS yang memungkinkan siswa untuk:

- ✅ Mendapatkan sertifikat otomatis setelah menyelesaikan 100% kursus
- ✅ Download sertifikat dalam format PDF berkualitas tinggi
- ✅ Memverifikasi keaslian sertifikat (publik)
- ✅ Membagikan link verifikasi sertifikat
- ✅ Melihat riwayat semua sertifikat yang diterima

Plugin ini **fully integrated** dengan sistem LMS Anda yang sudah ada.

---

## ✨ Fitur Utama

### 1. **Generate Sertifikat Otomatis**
- Sertifikat dibuat otomatis ketika siswa menyelesaikan 100% kursus
- Tidak perlu input manual
- Terintegrasi dengan sistem progress tracking yang ada

### 2. **Download PDF**
- Tampilan profesional dan siap cetak
- Format A4 landscape
- Berisi semua informasi penting (nama siswa, kursus, instruktur, tanggal, nomor sertifikat)

### 3. **Verifikasi Publik**
- Siapa saja bisa memverifikasi sertifikat tanpa login
- Menggunakan nomor sertifikat unik (format: CERT-YYYY-MMDD-XXXXX)
- Menampilkan informasi sertifikat yang telah diverifikasi

### 4. **Dashboard Sertifikat**
- Siswa bisa melihat semua sertifikat yang sudah diterima
- Statistik penyelesaian kursus
- Tombol download dan share

### 5. **API Integration**
- Endpoint untuk verifikasi programmatic
- JSON response
- Bisa diintegrasikan dengan platform lain

---

## 🔧 Persyaratan Sistem

- **Laravel:** 5.5+
- **PHP:** 7.0+
- **Database:** MySQL 5.7+ (atau sesuai yang Anda gunakan)
- **Packages:**
  - `barryvdh/laravel-dompdf` (untuk PDF generation)
  - (Sudah ada di vendor Anda)

---

## 📦 Instalasi Lengkap

### Step-by-Step Installation

#### **Step 1: Verify Files Exist**

Pastikan file-file berikut sudah tersedia di folder proyek:

```
✓ app/Certificate.php
✓ database/migrations/2026_05_27_create_certificates_table.php
✓ public/Plugins/certificate/
  ├── src/CertificateController.php
  ├── src/CertificateService.php
  ├── views/index.blade.php
  ├── views/show.blade.php
  ├── views/verify.blade.php
  ├── routes.php
  ├── helpers.php
  ├── plugin.json
  └── README.md
✓ resources/views/certificate/
  ├── widget.blade.php
  └── template.blade.php
```

#### **Step 2: Run Database Migration**

```bash
php artisan migrate
```

**Output yang diharapkan:**
```
Migrating: 2026_05_27_create_certificates_table
Migrated:  2026_05_27_create_certificates_table
```

**Verifikasi:**
```bash
php artisan tinker
>>> DB::table('certificates')->count()
=> 0
```

#### **Step 3: Update User Model**

File: `app/User.php`

Tambahkan method relationship di class User:

```php
/**
 * Get all certificates for this user
 */
public function certificates()
{
    return $this->hasMany(Certificate::class);
}
```

Tempatkan setelah method `enrolls()` (sekitar line 143).

#### **Step 4: Register Routes**

File: `routes/web.php`

Tambahkan di akhir file (sebelum `});` terakhir):

```php
// ============ Certificate Plugin Routes ============
Route::middleware(['web', 'auth'])->prefix('certificate')->name('certificate.')->group(function () {
    Route::get('/', 'CertificatePlugin\CertificateController@index')->name('index');
    Route::get('/course/{courseId}', 'CertificatePlugin\CertificateController@show')->name('show');
    Route::get('/download/{certificateId}', 'CertificatePlugin\CertificateController@download')->name('download');
    Route::get('/status/{courseId}', 'CertificatePlugin\CertificateController@getStatus')->name('status');
});

Route::prefix('certificate')->name('certificate.')->group(function () {
    Route::get('/verify', 'CertificatePlugin\CertificateController@verify')->name('verify');
    Route::get('/api/{certificateNumber}', 'CertificatePlugin\CertificateController@api')->name('api');
});
// ============================================
```

**Verifikasi Routes:**
```bash
php artisan route:list | grep certificate
```

#### **Step 5: Update CourseController**

File: `app/Http/Controllers/CourseController.php`

**5a. Add Use Statement:**

Di bagian atas file (setelah namespace), tambahkan:
```php
use CertificatePlugin\CertificateService;
```

**5b. Modify complete() Method:**

Cari method `complete()` dan modifikasi seperti ini:

```php
public function complete($id)
{
    $user = auth()->user();
    $course = Course::find($id);
    
    if(!$course){
        return redirect()->back()->with('error','Course not found');
    }

    // ... existing completion code ...
    
    // Mark course as complete
    $user->complete_course($id);

    // ============ ADD THIS ============
    // Generate certificate if 100% complete
    $certificateService = new CertificateService();
    $canReceive = $certificateService->canIssueCertificate($user, $course);
    
    if ($canReceive['can_receive']) {
        $certificate = $certificateService->issueCertificate($user, $course);
        $certificateService->generatePDF($certificate);
        
        return redirect()->back()->with('success', 
            'Selamat! Kursus selesai. <a href="' . route('certificate.show', $course->id) . '" class="alert-link">Lihat Sertifikat Anda</a>'
        );
    }
    // ====================================

    return redirect()->back()->with('success', 'Course completed successfully');
}
```

#### **Step 6: Create Storage Directory**

```bash
mkdir -p storage/app/public/certificates
chmod -R 755 storage/app/public/certificates
php artisan storage:link
```

#### **Step 7: Add Certificate Link to Student Dashboard**

File: `resources/views/dashboard/student.blade.php` (atau dashboard Anda)

Tambahkan di tempat yang sesuai:

```blade
<div class="mb-3">
    <a href="{{ route('certificate.index') }}" class="btn btn-primary btn-lg btn-block">
        <i class="fas fa-certificate"></i> Lihat Sertifikat Saya
    </a>
</div>
```

#### **Step 8: Add Certificate Widget to Course Page**

File: `resources/views/course/show.blade.php` (atau halaman detail kursus)

Tambahkan di sidebar atau bagian kanan:

```blade
@auth
    <div class="mb-3">
        @include('certificate.widget', ['course' => $course])
    </div>
@endauth
```

#### **Step 9: Composer Dump Autoload**

```bash
composer dump-autoload
```

#### **Step 10: Clear Cache**

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

#### **Step 11: Restart Development Server**

```bash
# Stop server (Ctrl+C)
# Then restart
php artisan serve
```

---

## 🎯 Konfigurasi

### Konfigurasi Database

Certificate plugin menggunakan tabel `certificates` dengan struktur:

```sql
CREATE TABLE certificates (
    id BIGINT UNSIGNED PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    course_id BIGINT UNSIGNED,
    certificate_number VARCHAR(255) UNIQUE,
    file_path VARCHAR(255),
    issued_date TIMESTAMP,
    completed_at TIMESTAMP,
    completion_percentage DECIMAL(5,2),
    additional_info JSON,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (course_id) REFERENCES courses(id)
);
```

### Konfigurasi Laravel DomPDF

Jika belum ada, install:
```bash
composer require barryvdh/laravel-dompdf
```

Publish config:
```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

---

## 📖 Penggunaan

### Untuk Siswa

#### **1. Lihat Semua Sertifikat**
- Buka: `/certificate`
- Tampilkan daftar sertifikat yang sudah diterima
- Lihat statistik penyelesaian

#### **2. Lihat Detail Sertifikat**
- Dari daftar, klik "Lihat" pada sertifikat yang ingin dilihat
- Atau buka: `/certificate/course/{courseId}`
- Tampilkan sertifikat dalam format yang siap cetak

#### **3. Download PDF**
- Di halaman detail, klik "Download PDF"
- File akan terdownload dengan nama: `Sertifikat_[NamaSiswa]_[NamaKursus].pdf`
- File bisa disimpan atau langsung dicetak

#### **4. Share Sertifikat**
- Di halaman detail, ada tombol "Share"
- Link verifikasi akan disalin ke clipboard
- Bisa dishare ke media sosial atau email

### Untuk Admin/Instruktur

#### **1. Monitor Sertifikat Siswa**
Database memiliki record lengkap:
```bash
php artisan tinker
>>> Certificate::with('user', 'course')->get()
```

#### **2. Generate Report**
```php
// Get all certificates issued
$certificates = Certificate::with('user', 'course')
    ->orderBy('issued_date', 'desc')
    ->get();

foreach ($certificates as $cert) {
    echo $cert->user->name . " - " . $cert->course->title . "\n";
}
```

### Untuk Publik / Verifikasi

#### **1. Verifikasi Sertifikat**
- Buka: `/certificate/verify`
- Masukkan nomor sertifikat (format: CERT-YYYY-MMDD-XXXXX)
- Lihat detail sertifikat yang terverifikasi
- **TIDAK PERLU LOGIN**

#### **2. Share Link Verifikasi**
```
https://your-domain.com/certificate/verify?number=CERT-2026-0527-12345
```

---

## 📊 Struktur Database

### Tabel: certificates

| Column | Type | Null | Default | Description |
|--------|------|------|---------|-------------|
| id | BIGINT | NO | auto_increment | Primary key |
| user_id | BIGINT | NO | - | FK ke users table |
| course_id | BIGINT | NO | - | FK ke courses table |
| certificate_number | VARCHAR(255) | NO | - | Nomor unik sertifikat |
| file_path | VARCHAR(255) | YES | NULL | Path ke PDF file |
| issued_date | TIMESTAMP | NO | CURRENT | Tanggal penerbitan |
| completed_at | TIMESTAMP | NO | - | Tanggal penyelesaian |
| completion_percentage | DECIMAL(5,2) | NO | 100 | % penyelesaian |
| additional_info | JSON | YES | NULL | Info tambahan |
| created_at | TIMESTAMP | NO | - | Auto timestamp |
| updated_at | TIMESTAMP | NO | - | Auto timestamp |

### Indexes

- **Primary Key:** id
- **Unique:** certificate_number
- **Index:** user_id, course_id, (user_id, course_id)

### Relationships

```
certificates
├── belongs to users
├── belongs to courses
```

---

## 🔌 API Documentation

### 1. Get Certificate Status

**Endpoint:** `GET /certificate/status/{courseId}`

**Auth:** Required (login)

**Parameters:**
- `courseId` (integer) - Course ID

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

**Status Codes:**
- 200 - Success
- 401 - Unauthorized (not logged in)
- 404 - Course not found

### 2. Verify Certificate (Public)

**Endpoint:** `GET /certificate/api/{certificateNumber}`

**Auth:** NOT required

**Parameters:**
- `certificateNumber` (string) - Certificate number (e.g., CERT-2026-0527-12345)

**Response Success:**
```json
{
    "status": "success",
    "data": {
        "certificate_number": "CERT-2026-0527-12345",
        "student_name": "John Doe",
        "course_title": "Advanced Laravel Development",
        "issued_date": "27 Mei 2026",
        "completion_percentage": 100,
        "instructor": "Jane Instructor"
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

**Status Codes:**
- 200 - Success
- 404 - Certificate not found

### 3. Get User Certificates

**Endpoint:** `GET /certificate`

**Auth:** Required (login)

**Response:** HTML page dengan daftar sertifikat

### 4. Show Certificate

**Endpoint:** `GET /certificate/course/{courseId}`

**Auth:** Required (login)

**Response:** HTML page dengan detail sertifikat

### 5. Download Certificate

**Endpoint:** `GET /certificate/download/{certificateId}`

**Auth:** Required (login)

**Response:** PDF file download

---

## ❓ FAQ

### Q: Bagaimana cara sertifikat dibuat?
**A:** Sertifikat dibuat otomatis ketika siswa menyelesaikan 100% dari semua konten kursus. Sistem akan mendeteksi dan membuat sertifikat secara otomatis.

### Q: Apakah siswa bisa download sertifikat berkali-kali?
**A:** Ya, siswa bisa download sertifikat kapan saja setelah mendapatkannya.

### Q: Bagaimana format nomor sertifikat?
**A:** Format: CERT-YYYY-MMDD-XXXXX
- CERT = prefix
- YYYY = tahun (4 digit)
- MM = bulan (2 digit)
- DD = tanggal (2 digit)
- XXXXX = random number (5 digit)

Contoh: CERT-2026-0527-12345

### Q: Bisakah publik memverifikasi sertifikat?
**A:** Ya, siapa saja bisa memverifikasi sertifikat menggunakan nomor sertifikat tanpa perlu login.

### Q: Apa yang terjadi jika siswa tidak 100% menyelesaikan kursus?
**A:** Sistem akan menampilkan persentase penyelesaian dan pesan bahwa siswa belum berhak mendapatkan sertifikat. Tombol untuk mendapatkan sertifikat akan disabled.

### Q: Bisakah sertifikat dihapus?
**A:** Tidak, sertifikat yang sudah diterbitkan tidak bisa dihapus. Ini adalah fitur keamanan untuk menjaga integritas sertifikat.

### Q: Bisakah admin edit data sertifikat?
**A:** Untuk mengedit, gunakan Tinker atau buat migration baru. Tidak ada UI admin untuk editing karena alasan keamanan.

---

## 🐛 Troubleshooting

### Error 1: Class not found "CertificatePlugin\CertificateController"

**Penyebab:** Namespace belum terdaftar atau autoload belum diupdate.

**Solusi:**
```bash
composer dump-autoload
php artisan route:clear
php artisan cache:clear
```

Kemudian restart development server.

### Error 2: Table certificates doesn't exist

**Penyebab:** Migration belum dijalankan.

**Solusi:**
```bash
php artisan migrate
```

**Verifikasi:**
```bash
php artisan tinker
>>> DB::table('certificates')->count()
=> 0
```

### Error 3: Storage directory not writable

**Penyebab:** Folder tidak memiliki permission write.

**Solusi:**
```bash
mkdir -p storage/app/public/certificates
chmod -R 755 storage/app/public/certificates
chown -R www-data:www-data storage/app/public/certificates
```

### Error 4: Certificate PDF tidak generate

**Penyebab:** DomPDF package tidak terinstall atau tidak ada content.

**Solusi:**
```bash
composer require barryvdh/laravel-dompdf
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### Error 5: Route tidak ditemukan

**Penyebab:** Routes belum di-register.

**Solusi:**
1. Pastikan `routes/web.php` sudah berisi certificate routes
2. Jalankan `php artisan route:clear`
3. Verifikasi dengan `php artisan route:list | grep certificate`

### Error 6: Certificate relationship tidak ditemukan

**Penyebab:** User model belum diupdate.

**Solusi:**
```php
// Tambahkan ke app/User.php:

public function certificates()
{
    return $this->hasMany(Certificate::class);
}
```

### Error 7: View "certificate.index" not found

**Penyebab:** View files tidak ditemukan.

**Solusi:**
1. Pastikan `public/Plugins/certificate/views/` sudah ada semua file `.blade.php`
2. Jalankan `php artisan view:clear`
3. Check path: `resources/views/certificate/` untuk template.blade.php

---

## 📞 Support

Untuk bantuan lebih lanjut:

1. **Baca README:** `public/Plugins/certificate/README.md`
2. **Cek Integration Guide:** `public/Plugins/certificate/INTEGRATION_GUIDE.php`
3. **Lihat Examples:** `public/Plugins/certificate/EXAMPLE_IMPLEMENTATION.php`
4. **Check Logs:** `storage/logs/laravel.log`

---

## 📝 Version History

- **v1.0.0** (27 May 2026) - Initial release
  - ✅ Auto generate certificate
  - ✅ PDF download
  - ✅ Public verification
  - ✅ API integration

---

## ✅ Checklist Instalasi Akhir

```
□ Database migration sudah berjalan
□ User model sudah diupdate
□ Routes sudah di-register
□ CourseController sudah dimodifikasi
□ Storage directory sudah dibuat
□ Dashboard sudah ditambahkan link
□ Course page sudah ditambahkan widget
□ Cache dan route sudah di-clear
□ Development server sudah di-restart
□ Semua file sudah di-copy dengan benar
□ Permissions sudah di-set dengan benar
```

---

Selamat menggunakan Certificate Plugin! 🎓

Jika ada pertanyaan atau masalah, silakan cek troubleshooting section di atas.

