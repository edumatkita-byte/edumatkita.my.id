<?php

/**
 * INSTALLATION & INTEGRATION GUIDE
 * Certificate Plugin for Laravel LMS
 * 
 * Langkah-langkah instalasi plugin sertifikat:
 */

// ============================================================
// 1. DATABASE MIGRATION
// ============================================================
// 
// Jalankan perintah berikut untuk membuat tabel certificates:
// 
// php artisan migrate
// 
// File migration: database/migrations/2026_05_27_create_certificates_table.php
// 

// ============================================================
// 2. COPY MODEL FILE
// ============================================================
// 
// File model sudah ada di: app/Certificate.php
// Model ini berisi:
// - Relationships dengan User dan Course
// - Helper methods untuk generate nomor sertifikat
// - Casting untuk tipe data
// 

// ============================================================
// 3. UPDATE USER MODEL
// ============================================================
// 
// Tambahkan relationship ke User.php:
// 

/*
// Di file app/User.php, tambahkan method ini:

public function certificates()
{
    return $this->hasMany(Certificate::class);
}
*/

// ============================================================
// 4. REGISTER ROUTES
// ============================================================
// 
// Tambahkan ke file: routes/web.php
// 

/*
// Di bagian bawah routes/web.php, tambahkan:

// Certificate Plugin Routes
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
*/

// ============================================================
// 5. ADD TO COURSE CONTROLLER (INTEGRATION)
// ============================================================
// 
// Tambahkan di file: app/Http/Controllers/CourseController.php
// 
// Ketika siswa menyelesaikan kursus 100%, tambahkan trigger:
// 

/*
// Di method complete() CourseController, tambahkan:

public function complete($id)
{
    $user = auth()->user();
    $course = Course::find($id);
    
    // ... existing code ...
    
    // Trigger certificate generation if course is 100% complete
    $certificateService = new \CertificatePlugin\CertificateService();
    if ($certificateService->canIssueCertificate($user, $course)['can_receive']) {
        $certificateService->issueCertificate($user, $course);
    }
}
*/

// ============================================================
// 6. ADD LINK TO STUDENT DASHBOARD
// ============================================================
// 
// Di file: resources/views/dashboard/student.blade.php (atau dashboard Anda)
// Tambahkan tombol/link ke certificate page:
// 

/*
<a href="{{ route('certificate.index') }}" class="btn btn-primary">
    <i class="fas fa-certificate"></i> Lihat Sertifikat Saya
</a>
*/

// ============================================================
// 7. INSTALL PDF GENERATION PACKAGE (Opsional)
// ============================================================
// 
// Jika ingin generate PDF otomatis, pastikan barryvdh/laravel-dompdf sudah terinstall:
// 
// composer require barryvdh/laravel-dompdf
// 
// Atau update composer.json jika belum ada.
// Package ini sudah terlihat ada di vendor Anda.
// 

// ============================================================
// 8. STORAGE DIRECTORY
// ============================================================
// 
// Pastikan direktori storage/app/public/certificates dapat ditulis:
// 
// mkdir -p storage/app/public/certificates
// chmod -R 755 storage/app/public/certificates
// 
// Link symbolic jika belum ada:
// php artisan storage:link
// 

// ============================================================
// 9. ROUTES YANG TERSEDIA
// ============================================================
// 
// Public Routes:
// - GET /certificate/verify                 - Halaman verifikasi sertifikat
// - GET /certificate/api/{certificateNumber} - API untuk verifikasi programmatic
// 
// Protected Routes (Require Login):
// - GET /certificate/                       - Daftar semua sertifikat user
// - GET /certificate/course/{courseId}     - Lihat sertifikat untuk kursus tertentu
// - GET /certificate/download/{certId}     - Download PDF sertifikat
// - GET /certificate/status/{courseId}     - Check status sertifikat (AJAX)
// 

// ============================================================
// 10. FITUR-FITUR YANG TERSEDIA
// ============================================================
// 
// ✓ Generate sertifikat otomatis ketika siswa menyelesaikan 100% kursus
// ✓ Download PDF sertifikat
// ✓ Verifikasi sertifikat publik tanpa login
// ✓ API untuk integrasi sistem lain
// ✓ Nomor sertifikat unik
// ✓ Tracking tanggal penerbitan dan penyelesaian
// ✓ Tracking persentase penyelesaian
// ✓ Tampilan daftar sertifikat yang elegan
// ✓ Share link verifikasi
// 

?>
