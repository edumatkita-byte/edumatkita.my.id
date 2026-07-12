<?php

/**
 * Example Integration Code
 * Contoh implementasi certificate plugin di CourseController
 * 
 * COPY KODE INI KE app/Http/Controllers/CourseController.php
 */

// ============================================================
// 1. TAMBAHKAN USE STATEMENT DI ATAS FILE CourseController.php:
// ============================================================

use CertificatePlugin\CertificateService;

// ============================================================
// 2. MODIFIKASI METHOD complete() - CONTOH IMPLEMENTASI
// ============================================================

/**
 * SEBELUM (original):
 */
/*
public function complete($id)
{
    $user = auth()->user();
    $course = Course::find($id);
    
    if(!$course){
        return redirect()->back()->with('error','Invalid Request');
    }

    // ... rest of code ...

    $user->complete_course($id);

    return redirect()->back()->with('success', 'Course Completed Successfully');
}
*/

/**
 * SESUDAH (dengan certificate integration):
 */
/*
public function complete($id)
{
    $user = auth()->user();
    $course = Course::find($id);
    
    if(!$course){
        return redirect()->back()->with('error','Invalid Request');
    }

    // ... existing code ...

    // Mark course as complete
    $user->complete_course($id);

    // ======== TAMBAHKAN KODE BERIKUT ========
    // Initialize certificate service
    $certificateService = new CertificateService();
    
    // Check if user can receive certificate
    $canReceive = $certificateService->canIssueCertificate($user, $course);
    
    if ($canReceive['can_receive']) {
        // Issue certificate
        $certificate = $certificateService->issueCertificate($user, $course);
        
        // Generate PDF
        $certificateService->generatePDF($certificate);
        
        // Success message with certificate link
        return redirect()->back()->with('success', 
            'Selamat! Kursus telah diselesaikan. <a href="' . route('certificate.show', $course->id) . '" class="alert-link">Lihat Sertifikat Anda</a>'
        );
    } else {
        // Warn message if not 100% complete yet
        return redirect()->back()->with('warning', $canReceive['message']);
    }
    // ======== AKHIR TAMBAHAN ========
}
*/

// ============================================================
// 3. TAMBAHKAN METHOD BARU DI CourseController
// ============================================================

/**
 * Get certificate status for a course (for AJAX/API)
 */
/*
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
        ->where('course_id', $courseId)
        ->first();
    
    return response()->json([
        'can_receive' => $status['can_receive'],
        'percentage' => $status['percentage'],
        'message' => $status['message'],
        'has_certificate' => $certificate ? true : false,
        'certificate_id' => $certificate ? $certificate->id : null,
        'certificate_number' => $certificate ? $certificate->certificate_number : null,
    ]);
}
*/

// ============================================================
// 4. ROUTE CONFIGURATION (di routes/web.php)
// ============================================================

/**
Tambahkan route baru:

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
*/

// ============================================================
// 5. FRONT-END INTEGRATION (Blade View)
// ============================================================

/**
Di resources/views/course/show.blade.php atau halaman detail kursus,
tambahkan widget ini di bagian akhir:

<div class="row mt-4">
    <div class="col-md-8">
        <!-- Course content -->
    </div>
    <div class="col-md-4">
        <!-- Certificate Widget -->
        @auth
            @include('certificate.widget', ['course' => $course])
        @endauth
    </div>
</div>
*/

// ============================================================
// 6. JAVASCRIPT UNTUK CEK STATUS REAL-TIME (OPTIONAL)
// ============================================================

/**
<script>
// Check certificate status every 5 seconds
setInterval(function() {
    var courseId = {{ $course->id }};
    
    fetch('/certificate/status/' + courseId, {
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        // Update progress bar
        var progressBar = document.querySelector('.progress-bar');
        if (progressBar) {
            progressBar.style.width = data.percentage + '%';
            progressBar.innerHTML = Math.round(data.percentage) + '%';
        }
        
        // Update certificate status
        if (data.can_receive) {
            console.log('Certificate available!');
            // Bisa trigger notification atau update UI
        }
    })
    .catch(error => console.error('Error:', error));
}, 5000);
</script>
*/

?>
