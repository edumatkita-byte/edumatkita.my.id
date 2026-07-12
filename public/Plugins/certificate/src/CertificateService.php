<?php

namespace CertificatePlugin;

use App\Certificate;
use App\User;
use App\Course;

class CertificateService
{
    /**
     * Check if user can receive certificate for a course
     * 
     * @param User $user
     * @param Course $course
     * @return array ['can_receive' => bool, 'message' => string, 'percentage' => float]
     */
    public function canIssueCertificate($user, $course)
    {
        // Check if student is enrolled and has paid
        $enrollment = $user->enrolls()
            ->where('course_id', $course->id)
            ->wherePivot('status', 'success')
            ->first();

        if (!$enrollment) {
            return [
                'can_receive' => false,
                'message' => 'Anda belum terdaftar pada kursus ini',
                'percentage' => 0
            ];
        }

        // Get completion percentage
        $completionPercentage = $this->getCompletionPercentage($user, $course);

        if ($completionPercentage < 100) {
            return [
                'can_receive' => false,
                'message' => 'Anda belum menyelesaikan 100% dari kursus ini. Progress Anda: ' . number_format($completionPercentage, 2) . '%',
                'percentage' => $completionPercentage
            ];
        }

        // Additional check: ensure all assignments are evaluated and student passed according to assignment passing criteria
        // If an assignment has a passing rule (pass_number or pass_percentage), require submission to be evaluated and meet the rule.
        $assignments = $course->assignments()->get();
        foreach ($assignments as $assignment) {
            // load user's submission for this assignment
            $submission = $assignment->submissions()->where('user_id', $user->id)->first();

            if (!$submission) {
                return [
                    'can_receive' => false,
                    'message' => 'Sertifikat belum dapat dikeluarkan karena tugas "' . $assignment->title . '" belum dikumpulkan atau dievaluasi.',
                    'percentage' => $completionPercentage
                ];
            }

            if (empty($submission->is_evaluated) || $submission->is_evaluated != 1) {
                return [
                    'can_receive' => false,
                    'message' => 'Sertifikat menunggu penilaian untuk tugas "' . $assignment->title . '" oleh instruktur.',
                    'percentage' => $completionPercentage
                ];
            }

            $total_number = (int) $assignment->option('total_number');
            $pass_number = $assignment->option('pass_number') ?: $assignment->option('passing_number');
            $pass_percentage = $assignment->option('pass_percentage') ?: $assignment->option('passing_percentage');

            $earned = isset($submission->earned_numbers) ? (float) $submission->earned_numbers : 0;

            $passed = false;

            if ($pass_number !== null) {
                $passed = ($earned >= (float)$pass_number);
            } elseif ($pass_percentage !== null) {
                if ($total_number > 0) {
                    $required = ($total_number * ((float)$pass_percentage / 100));
                    $passed = ($earned >= $required);
                }
            } elseif ($total_number > 0) {
                // No explicit pass rule: require full marks by default
                $passed = ($earned >= $total_number);
            } else {
                // No grading info — consider not passed to be safe
                $passed = false;
            }

            if (! $passed) {
                return [
                    'can_receive' => false,
                    'message' => 'Anda belum lulus pada tugas "' . $assignment->title . '". Nilai Anda: ' . $earned . ', diperlukan: ' . ($pass_number ?: ($pass_percentage ? $pass_percentage . '% dari ' . $total_number : $total_number)) ,
                    'percentage' => $completionPercentage
                ];
            }
        }

        return [
            'can_receive' => true,
            'message' => 'Anda berhak menerima sertifikat',
            'percentage' => $completionPercentage
        ];
    }

    /**
     * Get course completion percentage for a user
     * 
     * @param User $user
     * @param Course $course
     * @return float
     */
    public function getCompletionPercentage($user, $course)
    {
        // Get user's options which contains completed courses info
        $userOptions = $user->get_option();
        
        if (isset($userOptions['completed_courses'][$course->id]['percent'])) {
            return $userOptions['completed_courses'][$course->id]['percent'];
        }

        // If not in user options, calculate from completes table
        $totalContents = $course->contents()
            ->where('status', 1)
            ->count();

        if ($totalContents == 0) {
            return 0;
        }

        $completedContents = \App\Complete::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->distinct('content_id')
            ->count('content_id');

        return ($completedContents / $totalContents) * 100;
    }

    /**
     * Create certificate for user
     * 
     * @param User $user
     * @param Course $course
     * @return Certificate|null
     */
    public function issueCertificate($user, $course)
    {
        // Check if certificate already exists
        $existingCertificate = Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        if ($existingCertificate) {
            return $existingCertificate;
        }

        // Get completion percentage
        $completionPercentage = $this->getCompletionPercentage($user, $course);

        // Get course completion date from completes table
        $courseCompletion = \App\Complete::where('user_id', $user->id)
            ->where('completed_course_id', $course->id)
            ->orderBy('completed_at', 'desc')
            ->first();

        $completedAt = $courseCompletion ? $courseCompletion->completed_at : now();

        // Create certificate
        $certificate = Certificate::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'certificate_number' => Certificate::generateCertificateNumber(),
            'issued_date' => now(),
            'completed_at' => $completedAt,
            'completion_percentage' => $completionPercentage,
            'additional_info' => [
                'course_title' => $course->title,
                'student_name' => $user->name,
                'student_email' => $user->email,
                'instructor_name' => $course->author ? $course->author->name : 'Administrator',
            ]
        ]);

        return $certificate;
    }

    /**
     * Get user certificates
     * 
     * @param User $user
     * @param int|null $courseId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUserCertificates($user, $courseId = null)
    {
        $query = $user->certificates();

        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        return $query->with('course')->orderBy('issued_date', 'desc')->get();
    }

    /**
     * Verify certificate authenticity
     * 
     * @param string $certificateNumber
     * @return Certificate|null
     */
    public function verifyCertificate($certificateNumber)
    {
        return Certificate::where('certificate_number', $certificateNumber)->first();
    }
}
