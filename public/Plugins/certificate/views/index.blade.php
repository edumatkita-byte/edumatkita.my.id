@extends('layouts.theme')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-award"></i> Sertifikat Saya
                    </h4>
                </div>
                <div class="card-body">
                    @if($certificates->isEmpty())
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            Anda belum memiliki sertifikat. Selesaikan kursus dengan 100% penyelesaian untuk mendapatkan sertifikat.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kursus</th>
                                        <th>Nomor Sertifikat</th>
                                        <th>Tanggal Penerbitan</th>
                                        <th>Penyelesaian</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($certificates as $cert)
                                        <tr>
                                            <td>
                                                <strong>{{ $cert->course->title }}</strong>
                                            </td>
                                            <td>
                                                <code>{{ $cert->certificate_number }}</code>
                                            </td>
                                            <td>
                                                {{ $cert->getFormattedIssuedDate() }}
                                            </td>
                                            <td>
                                                <span class="badge bg-success">
                                                    {{ number_format($cert->completion_percentage, 2) }}%
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('certificate.show', $cert->course_id) }}" 
                                                   class="btn btn-sm btn-info" title="Lihat">
                                                    <i class="fas fa-eye"></i> Lihat
                                                </a>
                                                
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Certificate Stats -->
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-primary">
                                            <i class="fas fa-certificate fa-2x"></i>
                                        </h5>
                                        <p class="card-text">
                                            <strong>{{ $certificates->count() }}</strong> Sertifikat Diterima
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-success">
                                            <i class="fas fa-check-circle fa-2x"></i>
                                        </h5>
                                        <p class="card-text">
                                            <strong>{{ $certificates->avg('completion_percentage') ? number_format($certificates->avg('completion_percentage'), 0) : 0 }}%</strong> Rata-rata Penyelesaian
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h5 class="card-title text-warning">
                                            <i class="fas fa-calendar fa-2x"></i>
                                        </h5>
                                        <p class="card-text">
                                            <strong>{{ $certificates->first() ? $certificates->first()->getFormattedIssuedDate() : '-' }}</strong> Sertifikat Terbaru
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <hr>
                    <div class="mt-3">
                        <h5>Informasi Berguna</h5>
                        <p class="text-muted">
                            <i class="fas fa-lightbulb text-warning"></i>
                            Sertifikat akan dihasilkan secara otomatis ketika Anda menyelesaikan 100% dari semua konten kursus. 
                            Anda dapat mengunduh dan membagikan sertifikat Anda kapan saja.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .table-hover tbody tr:hover {
        background-color: #f5f5f5;
    }
    
    code {
        background-color: #f4f4f4;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 0.85em;
    }
</style>
@endsection
