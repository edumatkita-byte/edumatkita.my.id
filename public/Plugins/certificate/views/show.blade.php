@extends('layouts.theme')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div id="sertifikat-box" style="position:relative; display:block; width:100%; max-width:720px; margin:0 auto;">

                @if(isset($blankUrl) && $blankUrl)
                <img src="{{ $blankUrl }}"
                     id="blanko-img"
                     crossorigin="anonymous"
                     style="display:block; width:100%; height:auto;"
                     alt="blanko sertifikat" />
                @endif

                <div style="position:absolute; top:0; left:0; width:100%; height:100%;">

                    {{-- Nama User --}}
                    <div style="
                        position:absolute; top:42%; left:50%;
                        transform:translate(-50%,-50%);
                        width:65%; text-align:center;
                        font-family:Georgia,serif;
                        font-size:2.2vw; font-weight:900;
                        color:#1a1a1a; text-transform:uppercase;
                        letter-spacing:0.06em;
                    ">{{ $user->name }}</div>

                    {{-- Judul Kursus --}}
                    <div style="
                        position:absolute; top:53.7%; left:50%;
                        transform:translate(-50%,-50%);
                        width:65%; text-align:center;
                        font-family:Georgia,serif;
                        font-size:1.5vw; font-weight:700;
                        color:#1a1a1a; text-transform:uppercase;
                        letter-spacing:0.04em; line-height:1.2;
                    ">{{ $course->title }}</div>

                    {{-- Skor --}}
                    <div style="
                        position:absolute; top:63.3%; left:50%;
                        transform:translate(-50%,-50%);
                        text-align:center;
                        font-family:Georgia,serif;
                        font-size:2vw; font-weight:800;
                        color:#1a1a1a;
                    ">{{ number_format($certificate->completion_percentage, 2) }}%</div>

                    {{-- Admin kiri bawah --}}
                    <div style="
                        position:absolute; bottom:7%; left:20%;
                        width:18%; text-align:center;
                        font-family:Georgia,serif;
                        font-size:1.5vw; font-weight:700;
                        color:#2b4726; text-transform:uppercase;
                    ">{{ optional(\DB::table('users')->where('user_type', 'admin')->first())->name }}</div>

                    {{-- Tutor kanan bawah --}}
                    <div style="
                        position:absolute; bottom:7%; right:20%;
                        width:18%; text-align:center;
                        font-family:Georgia,serif;
                        font-size:1.5vw; font-weight:700;
                        color:#2b4726; text-transform:uppercase;
                    ">{{ $certificate->course->author ? $certificate->course->author->name : ($certificate->additional_info['instructor_name'] ?? 'Instructor') }}</div>

                </div>
            </div>

            <div class="mt-4 text-center">
                <button onclick="downloadSertifikat()" class="btn btn-success btn-lg me-2">
                    <i class="fas fa-download"></i> Download Sertifikat
                </button> 
                <a href="{{ route('certificate.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    @media print { .mt-4 { display: none !important; } }
</style>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
function downloadSertifikat() {
    var btn = document.querySelector('button[onclick="downloadSertifikat()"]');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

    try {
        var box = document.getElementById('sertifikat-box');
        
        html2canvas(box, {
            useCORS: true,
            allowTaint: true,
            scale: 2,
            backgroundColor: '#ffffff',
            logging: true,
            imageTimeout: 5000,
            onclone: function(clonedDocument) {
                // Ensure images are visible in the clone
                var images = clonedDocument.querySelectorAll('img');
                images.forEach(function(img) {
                    img.style.visibility = 'visible';
                    img.style.opacity = '1';
                });
            }
        }).then(function(canvas) {
            // Convert canvas to PNG
            var link = document.createElement('a');
            link.download = 'Sertifikat_{{ Str::slug($user->name) }}_{{ Str::slug($course->title) }}.png';
            link.href = canvas.toDataURL('image/png');
            link.click();

            // Reset button
            setTimeout(function() {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-download"></i> Download Sertifikat';
            }, 500);
            
        }).catch(function(error) {
            console.error('Download error:', error);
            alert('Gagal mendownload sertifikat. Error: ' + error.message);
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-download"></i> Download Sertifikat';
        });
    } catch(e) {
        console.error('Exception:', e);
        alert('Error: ' + e.message);
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-download"></i> Download Sertifikat';
    }
}
</script>
@endsection