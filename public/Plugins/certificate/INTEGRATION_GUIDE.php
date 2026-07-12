<?php

/**
 * Integration Guide untuk Certificate Plugin
 * 
 * File: app/Http/Controllers/CourseController.php
 * 
 * Tambahkan code berikut ke dalam CourseController untuk mengintegrasikan
 * certificate generation ketika siswa menyelesaikan kursus.
 */

// ============================================================
// LANGKAH 1: TAMBAHKAN USE STATEMENT DI ATAS FILE
// ============================================================

/*
use CertificatePlugin\CertificateService;
*/

// ============================================================
// LANGKAH 2: MODIFY METHOD complete() 
// ============================================================

/*
Cari method complete() di CourseController, kemudian modifikasi seperti ini:

public function complete($id)
{
    $user = auth()->user();
    $course = Course::find($id);
    
    if (!$course) {
        return redirect()->back()->with('error', 'Kursus tidak ditemukan');
    }
    
    // Check if user is enrolled
    $isEnrolled = $user->enrolls()->where('course_id', $id)->first();
    if (!$isEnrolled) {
        return redirect()->back()->with('error', 'Anda belum terdaftar pada kursus ini');
    }
    
    // ... existing completion logic ...
    
    // Mark course as complete
    $user->complete_course($id);
    
    // ==== TAMBAHKAN INI ====
    // Trigger certificate generation
    $certificateService = new CertificateService();
    $canReceive = $certificateService->canIssueCertificate($user, $course);
    
    if ($canReceive['can_receive']) {
        $certificate = $certificateService->issueCertificate($user, $course);
        
        return redirect()->back()->with('success', 'Selamat! Anda telah menyelesaikan kursus dan berhak mendapatkan sertifikat. 
                                        <a href="' . route('certificate.show', $course->id) . '">Lihat Sertifikat Anda</a>');
    } else {
        return redirect()->back()->with('warning', $canReceive['message']);
    }
    // ==== AKHIR TAMBAHAN ====
}
*/

// ============================================================
// LANGKAH 3: TAMBAHKAN METHOD getCertificateStatus()
// ============================================================

/*
Tambahkan method baru di CourseController untuk mendapatkan status sertifikat via AJAX:

public function getCertificateStatus($courseId)
{
    $user = auth()->user();
    
    if (!$user) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }
    
    $course = Course::find($courseId);
    if (!$course) {
        return response()->json(['error' => 'Course not found'], 404);
    }
    
    $certificateService = new CertificateService();
    $status = $certificateService->canIssueCertificate($user, $course);
    $certificate = Certificate::where('user_id', $user->id)
        ->where('course_id', $course->id)
        ->first();
    
    return response()->json([
        'can_receive' => $status['can_receive'],
        'percentage' => $status['percentage'],
        'message' => $status['message'],
        'has_certificate' => $certificate ? true : false,
        'certificate_id' => $certificate ? $certificate->id : null,
    ]);
}
*/

// ============================================================
// LANGKAH 4: TAMBAHKAN ROUTE (di routes/web.php)
// ============================================================

/*
Tambahkan route baru untuk get certificate status:

Route::get('/course/{id}/certificate-status', 'CourseController@getCertificateStatus')
    ->middleware('auth')
    ->name('course.certificate-status');
*/

// ============================================================
// LANGKAH 5: TAMBAHKAN KE COURSE SHOW VIEW
// ============================================================

/*
Di resources/views/course/show.blade.php atau halaman detail kursus,
tambahkan widget status sertifikat:

<div id="certificate-widget">
    @include('certificate.widget', ['course' => $course])
</div>

Atau jika menggunakan Blade component:

<x-certificate-widget :course="$course" />
*/

// ============================================================
// LANGKAH 6: UPDATE DATABASE SEEDING (OPTIONAL)
// ============================================================

/*
Jika Anda ingin membuat data test untuk certificate, tambahkan ke seeder:

use App\Certificate;

$certificate = Certificate::create([
    'user_id' => 1,
    'course_id' => 1,
    'certificate_number' => Certificate::generateCertificateNumber(),
    'issued_date' => now(),
    'completed_at' => now()->subDays(5),
    'completion_percentage' => 100,
    'additional_info' => [
        'course_title' => 'Sample Course',
        'student_name' => 'John Doe',
        'instructor_name' => 'Jane Instructor',
    ]
]);
*/

?>
