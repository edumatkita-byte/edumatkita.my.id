@extends('layouts.admin')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Pengaturan Sertifikat</div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('certificate.settings.upload') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Blanko Sertifikat</label>
                        {!! image_upload_form('blanko_media_id', get_option('certificate_blanko_media_id')) !!}
                        <p class="form-text text-muted">Pilih gambar dari media yang tersedia. Jika belum ada, upload terlebih dahulu melalui Media Manager.</p>
                        @error('blanko_media_id')<div class="text-danger">{{ $message }}</div>@enderror
                    </div>

                    @if($blankUrl)
                        <div class="mb-3">
                            <label class="form-label">Preview Blanko Saat Ini</label>
                            <div>
                                <img src="{{ $blankUrl }}" alt="Blanko Sertifikat" class="img-fluid border" style="max-height:300px">
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <button class="btn btn-primary">Simpan</button>
                        <a href="{{ route('certificate.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
