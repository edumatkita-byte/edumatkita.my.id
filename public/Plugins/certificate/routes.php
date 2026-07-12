<?php

/**
 * Certificate Plugin Routes
 */

Route::middleware(['web', 'auth'])->prefix('certificate')->name('certificate.')->group(function () {
    // View all certificates
    Route::get('/', [\CertificatePlugin\CertificateController::class, 'index'])->name('index');
    
    // Show specific certificate for course
    Route::get('/course/{courseId}', [\CertificatePlugin\CertificateController::class, 'show'])->name('show');
    
    // Download certificate PDF
    Route::get('/download/{certificateId}', [\CertificatePlugin\CertificateController::class, 'download'])->name('download');
    
    // Get certificate status (AJAX)
    Route::get('/status/{courseId}', [\CertificatePlugin\CertificateController::class, 'getStatus'])->name('status');

    // Settings for admin: upload blanko
    Route::get('/settings', [\CertificatePlugin\CertificateController::class, 'settings'])->name('settings');
    Route::post('/settings/upload', [\CertificatePlugin\CertificateController::class, 'uploadSettings'])->name('settings.upload');
});

// Public routes
Route::prefix('certificate')->name('certificate.')->group(function () {
    // Verify certificate
    Route::get('/verify', [\CertificatePlugin\CertificateController::class, 'verify'])->name('verify');
    
    // Certificate API
    Route::get('/api/{certificateNumber}', [\CertificatePlugin\CertificateController::class, 'api'])->name('api');
});
