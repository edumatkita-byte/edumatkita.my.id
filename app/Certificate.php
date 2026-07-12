<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'course_id',
        'certificate_number',
        'file_path',
        'issued_date',
        'completed_at',
        'completion_percentage',
        'additional_info',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'issued_date' => 'datetime',
        'completed_at' => 'datetime',
        'completion_percentage' => 'float',
        'additional_info' => 'array',
    ];

    /**
     * Get the user that earned this certificate.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the course for which this certificate was issued.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Generate unique certificate number
     * Format: CERT-YYYY-MMDD-XXXXX
     */
    public static function generateCertificateNumber()
    {
        $date = now();
        $random = str_pad(mt_rand(0, 99999), 5, '0', STR_PAD_LEFT);
        return 'CERT-' . $date->format('Y') . '-' . $date->format('md') . '-' . $random;
    }

    /**
     * Check if certificate is valid
     */
    public function isValid()
    {
        return $this->completion_percentage >= 100 && !is_null($this->issued_date);
    }

    /**
     * Get formatted issued date
     */
    public function getFormattedIssuedDate()
    {
        return $this->issued_date->format('d F Y');
    }

    /**
     * Get formatted completed date
     */
    public function getFormattedCompletedDate()
    {
        return $this->completed_at->format('d F Y');
    }
}
