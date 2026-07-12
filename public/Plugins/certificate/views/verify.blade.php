@extends('layouts.theme')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-check-circle"></i> Verifikasi Sertifikat
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Search Form -->
                    <form method="GET" action="{{ route('certificate.verify') }}" class="mb-4">
                        <div class="input-group mb-3">
                            <input type="text" 
                                   class="form-control form-control-lg" 
                                   placeholder="Masukkan Nomor Sertifikat (contoh: CERT-2026-0527-12345)"
                                   name="number"
                                   value="{{ request('number') }}"
                                   required>
                            <button class="btn btn-primary btn-lg" type="submit">
                                <i class="fas fa-search"></i> Cari
                            </button>
                        </div>
                    </form>

                    @if(!is_null($message))
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @endif

                    @if($certificate)
                        <!-- Certificate Found -->
                        <div class="alert alert-success mb-4">
                            <i class="fas fa-check-circle"></i> Sertifikat ditemukan dan terverifikasi!
                        </div>

                        <div class="bg-light p-4 rounded mb-4">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong class="text-muted">Nama Siswa:</strong><br>
                                        <span class="text-dark" style="font-size: 1.1em;">
                                            {{ $certificate->user->name }}
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong class="text-muted">Email:</strong><br>
                                        <span class="text-dark">{{ $certificate->user->email }}</span>
                                    </p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong class="text-muted">Kursus:</strong><br>
                                        <span class="text-dark" style="font-size: 1.1em;">
                                            {{ $certificate->course->title }}
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong class="text-muted">Instruktur:</strong><br>
                                        <span class="text-dark">
                                            {{ $certificate->additional_info['instructor_name'] ?? 'Administrator' }}
                                        </span>
                                    </p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong class="text-muted">Tanggal Penerbitan:</strong><br>
                                        <span class="text-dark">{{ $certificate->getFormattedIssuedDate() }}</span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-2">
                                        <strong class="text-muted">Penyelesaian Kursus:</strong><br>
                                        <span class="badge bg-success" style="font-size: 1em;">
                                            {{ number_format($certificate->completion_percentage, 2) }}%
                                        </span>
                                    </p>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <p class="mb-0">
                                        <strong class="text-muted">Nomor Sertifikat:</strong><br>
                                        <code style="font-size: 1.1em; padding: 8px 12px; background: white; border: 1px solid #ddd; display: inline-block;">
                                            {{ $certificate->certificate_number }}
                                        </code>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Verification Badge -->
                        <div class="text-center mb-4">
                            <div style="font-size: 3em; color: #28a745; margin-bottom: 10px;">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <p class="text-success font-weight-bold">
                                ✓ Sertifikat Terverifikasi dan Sah
                            </p>
                            <p class="text-muted small">
                                Sertifikat ini telah diverifikasi dalam sistem {{ config('app.name', 'Learning Management System') }}
                            </p>
                        </div>

                        <!-- Share Button -->
                        <div class="text-center">
                            <button class="btn btn-outline-primary" onclick="shareLink()">
                                <i class="fas fa-share-alt"></i> Bagikan Link Verifikasi
                            </button>
                        </div>
                    @else
                        <!-- No Certificate -->
                        <div class="text-center py-5">
                            <div style="font-size: 3em; color: #ccc; margin-bottom: 20px;">
                                <i class="fas fa-search"></i>
                            </div>
                            <p class="text-muted">
                                Masukkan nomor sertifikat di atas untuk memverifikasinya
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Info Section -->
            <div class="mt-4">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle"></i> Tentang Verifikasi Sertifikat
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">
                            Halaman ini memungkinkan siapa saja untuk memverifikasi keaslian sertifikat 
                            yang dikeluarkan oleh platform kami. Setiap sertifikat memiliki nomor unik 
                            yang dapat dicari dan diverifikasi.
                        </p>
                        <ul class="text-muted" style="font-size: 0.95em;">
                            <li>Format nomor sertifikat: CERT-YYYY-MMDD-XXXXX</li>
                            <li>Sertifikat diterbitkan hanya untuk siswa yang menyelesaikan 100% dari kursus</li>
                            <li>Setiap sertifikat memiliki tanggal penerbitan dan data lengkap penerima</li>
                            <li>Verifikasi dapat dilakukan kapan saja tanpa batasan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function shareLink() {
    const url = window.location.href;
    const text = 'Verifikasi Sertifikat Saya di Platform Pembelajaran';
    
    if (navigator.share) {
        navigator.share({
            title: 'Verifikasi Sertifikat',
            text: text,
            url: url
        }).catch(err => console.log('Error sharing:', err));
    } else {
        // Fallback: copy to clipboard
        navigator.clipboard.writeText(url).then(() => {
            alert('Link verifikasi telah disalin ke clipboard!');
        });
    }
}
</script>
@endsection
