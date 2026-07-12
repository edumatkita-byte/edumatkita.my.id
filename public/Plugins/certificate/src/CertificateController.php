<?php

namespace CertificatePlugin;

use App\Http\Controllers\Controller;
use App\Certificate;
use App\User;
use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Dompdf\Dompdf;

class CertificateController extends Controller
{
    protected $certificateService;

    public function __construct()
    {
        $this->certificateService = new CertificateService();
        $this->middleware('auth')->except(['verify', 'api']);
    }

    /**
     * Show all certificates for logged-in user
     */
    public function index()
    {
        $user = Auth::user();
        $certificates = $this->certificateService->getUserCertificates($user);

        return view('plugin:certificate::index', [
            'certificates' => $certificates,
            'user' => $user,
            'auth_user' => $user,
        ]);
    }

    /**
     * Show certificate for a specific course
     */
    public function show($courseId)
    {
        $user = Auth::user();
        $course = Course::findOrFail($courseId);

        // Check if user is enrolled
        $enrollment = $user->enrolls()
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return redirect()->back()->with('error', 'Anda tidak terdaftar pada kursus ini');
        }

        // Check if can receive certificate
        $canReceive = $this->certificateService->canIssueCertificate($user, $course);

        if (!$canReceive['can_receive']) {
            return redirect()->back()->with('warning', $canReceive['message']);
        }

        // Issue certificate if not exists
        $certificate = $this->certificateService->issueCertificate($user, $course);

        $blankUrl = null;
        $blankMediaId = get_option('certificate_blanko_media_id');
        if ($blankMediaId && is_numeric($blankMediaId)) {
            $blankMedia = \App\Media::find($blankMediaId);
            if ($blankMedia) {
                $blankUrl = media_image_uri($blankMedia)->original;
            }
        }

        if (! $blankUrl) {
            $blankExists = \Illuminate\Support\Facades\Storage::disk('public')->exists('certificates/blanko.png');
            $blankUrl = $blankExists ? \Illuminate\Support\Facades\Storage::disk('public')->url('certificates/blanko.png') : null;
        }

        return view('plugin:certificate::show', [
            'certificate' => $certificate,
            'user' => $user,
            'auth_user' => $user,
            'course' => $course,
            'blankUrl' => $blankUrl,
        ]);
    }

    /**
     * Get certificate status for a course (for AJAX)
     */
    public function getStatus($courseId)
    {
        $user = Auth::user();
        $course = Course::findOrFail($courseId);

        $status = $this->certificateService->canIssueCertificate($user, $course);
        $certificate = Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        return response()->json([
            'can_receive' => $status['can_receive'],
            'percentage' => $status['percentage'],
            'message' => $status['message'],
            'certificate_issued' => $certificate ? true : false,
            'certificate_id' => $certificate ? $certificate->id : null,
            'certificate_number' => $certificate ? $certificate->certificate_number : null,
        ]);
    }

    /**
     * Verify certificate by certificate number
     */
    public function verify(Request $request)
    {
        $certificateNumber = $request->query('number');

        if (!$certificateNumber) {
return view('plugin:certificate::verify', [
                'certificate' => null,
                'message' => 'Silakan masukkan nomor sertifikat',
                'auth_user' => Auth::user(),
            ]);
        }

        $certificate = $this->certificateService->verifyCertificate($certificateNumber);

        return view('plugin:certificate::verify', [
            'certificate' => $certificate,
            'message' => $certificate ? null : 'Sertifikat tidak ditemukan',
            'auth_user' => Auth::user(),
        ]);
    }

    /**
     * API endpoint for certificate information
     */
    public function api($certificateNumber)
    {
        $certificate = $this->certificateService->verifyCertificate($certificateNumber);

        if (!$certificate) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sertifikat tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'certificate_number' => $certificate->certificate_number,
                'student_name' => $certificate->user->name,
                'course_title' => $certificate->course->title,
                'issued_date' => $certificate->getFormattedIssuedDate(),
                'completion_percentage' => $certificate->completion_percentage,
                'instructor' => $certificate->course->author ? $certificate->course->author->name : 'N/A',
            ]
        ]);
    }

    /**
     * Show certificate settings (upload blanko image)
     */
    public function settings()
    {
        // simple admin check: only allow users with is_admin flag if available
        $user = Auth::user();
        if (isset($user->is_admin) && !$user->is_admin) {
            return redirect()->back()->with('error', 'Anda tidak berhak mengakses halaman ini');
        }

        $blankUrl = null;
        $blankMediaId = get_option('certificate_blanko_media_id');
        if ($blankMediaId && is_numeric($blankMediaId)) {
            $blankMedia = \App\Media::find($blankMediaId);
            if ($blankMedia) {
                $blankUrl = media_image_uri($blankMedia)->original;
            }
        }

        if (! $blankUrl) {
            $blankExists = \Illuminate\Support\Facades\Storage::disk('public')->exists('certificates/blanko.png');
            $blankUrl = $blankExists ? \Illuminate\Support\Facades\Storage::disk('public')->url('certificates/blanko.png') : null;
        }

        return view('plugin:certificate::settings', [
            'auth_user' => $user,
            'blankUrl' => $blankUrl,
        ]);
    }

    /**
     * Handle blanko image selection
     */
    public function uploadSettings(Request $request)
    {
        $user = Auth::user();
        if (isset($user->is_admin) && !$user->is_admin) {
            return redirect()->back()->with('error', 'Anda tidak berhak mengakses halaman ini');
        }

        $request->validate([
            'blanko_media_id' => 'required|integer|exists:media,id'
        ]);

        update_option('certificate_blanko_media_id', $request->input('blanko_media_id'));

        return redirect()->route('certificate.settings')->with('success', 'Blanko sertifikat berhasil disimpan');
    }

    /**
     * Download certificate PDF
     */
    public function download($certificateId)
    {
        $user = Auth::user();
        $certificate = Certificate::findOrFail($certificateId);

        // Verify ownership
        if ($certificate->user_id !== $user->id) {
            return redirect()->back()->with('error', 'Anda tidak berhak mengakses sertifikat ini');
        }

        // Get blank certificate image URL
        $blankUrl = null;
        $blankMediaId = get_option('certificate_blanko_media_id');
        if ($blankMediaId && is_numeric($blankMediaId)) {
            $blankMedia = \App\Media::find($blankMediaId);
            if ($blankMedia) {
                $blankUrl = media_image_uri($blankMedia)->original;
            }
        }

        if (!$blankUrl) {
            $blankExists = \Illuminate\Support\Facades\Storage::disk('public')->exists('certificates/blanko.png');
            $blankUrl = $blankExists ? \Illuminate\Support\Facades\Storage::disk('public')->url('certificates/blanko.png') : null;
        }

        // Get course
        $course = $certificate->course;

        // Generate HTML for PDF
        $html = view('plugin:certificate::pdf', [
            'certificate' => $certificate,
            'user' => $user,
            'course' => $course,
            'blankUrl' => $blankUrl,
        ])->render();

        // Create PDF using Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = 'Certificate_' . $certificate->certificate_number . '.pdf';

        return $dompdf->stream($filename);
    }
}
