<!-- Certificate Status Widget -->
<!-- Tempat: resources/views/certificate/widget.blade.php -->

@php
    $user = auth()->user();
    $canRender = $user && (function_exists('is_plugin_active') && is_plugin_active('certificate'));
@endphp

@if($canRender)
    @php
        $certificateService = new \CertificatePlugin\CertificateService();
        $status = $certificateService->canIssueCertificate($user, $course);
        $certificate = \App\Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();
    @endphp

<div class="certificate-widget card mb-3">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-certificate"></i> Status Sertifikat
            </h5>
            @if($status['can_receive'])
                <span class="badge bg-success">Tersedia</span>
            @else
                <span class="badge bg-warning">Belum Tersedia</span>
            @endif
        </div>
    </div>
    <div class="card-body">
        <!-- Progress Bar -->
        <div class="mb-3">
            <div class="d-flex justify-content-between mb-2">
                <small class="text-muted">Progres Penyelesaian</small>
                <small class="text-muted font-weight-bold">{{ number_format($status['percentage'], 2) }}%</small>
            </div>
            <div class="progress" style="height: 25px;">
                <div class="progress-bar progress-bar-striped" 
                     role="progressbar" 
                     style="width: {{ min($status['percentage'], 100) }}%"
                     aria-valuenow="{{ $status['percentage'] }}" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                    <span style="line-height: 25px; font-size: 0.85em;">
                        {{ number_format($status['percentage'], 0) }}%
                    </span>
                </div>
            </div>
        </div>

        <!-- Status Message -->
        <div class="alert {{ $status['can_receive'] ? 'alert-success' : 'alert-info' }} mb-3">
            <i class="fas {{ $status['can_receive'] ? 'fa-check-circle' : 'fa-info-circle' }}"></i>
            {{ $status['message'] }}
        </div>

        <!-- Certificate Actions -->
        @if($status['can_receive'])
            <div class="btn-group btn-group-sm d-flex" role="group">
                <a href="{{ route('certificate.show', $course->id) }}" 
                   class="btn btn-success flex-grow-1">
                    <i class="fas fa-download"></i> Download Sertifikat
                </a>
            </div>
        @else
            <div class="alert alert-light mb-0">
                <small class="text-muted">
                    <i class="fas fa-lightbulb"></i>
                    Lengkapi semua konten kursus untuk mendapatkan sertifikat otomatis.
                </small>
            </div>
        @endif
    </div>
</div>

<style>
    .certificate-widget .progress-bar {
        transition: width 0.6s ease;
    }
    
    .certificate-widget .alert {
        margin-bottom: 1rem;
    }
    
    .certificate-widget .btn-group {
        gap: 5px;
    }
</style>
@endif
