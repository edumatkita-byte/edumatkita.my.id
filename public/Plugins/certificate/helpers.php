<?php

/**
 * Certificate Plugin Facade Helper
 * Gunakan helper ini untuk memudahkan akses ke certificate service
 */

if (!function_exists('certificateService')) {
    /**
     * Get Certificate Service instance
     * 
     * Usage: certificateService()->canIssueCertificate($user, $course)
     * 
     * @return \CertificatePlugin\CertificateService
     */
    function certificateService() {
        return new \CertificatePlugin\CertificateService();
    }
}

if (!function_exists('canIssueCertificate')) {
    /**
     * Check if user can receive certificate
     * 
     * Usage: if (canIssueCertificate($user, $course)) { ... }
     * 
     * @param User $user
     * @param Course $course
     * @return bool
     */
    function canIssueCertificate($user, $course) {
        $result = certificateService()->canIssueCertificate($user, $course);
        return $result['can_receive'];
    }
}

if (!function_exists('getCertificateForCourse')) {
    /**
     * Get certificate for a course
     * 
     * Usage: $cert = getCertificateForCourse($user, $course);
     * 
     * @param User $user
     * @param Course $course
     * @return Certificate|null
     */
    function getCertificateForCourse($user, $course) {
        return \App\Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();
    }
}

if (!function_exists('getUserCompletionPercentage')) {
    /**
     * Get user's course completion percentage
     * 
     * Usage: $percent = getUserCompletionPercentage($user, $course);
     * 
     * @param User $user
     * @param Course $course
     * @return float
     */
    function getUserCompletionPercentage($user, $course) {
        return certificateService()->getCompletionPercentage($user, $course);
    }
}
