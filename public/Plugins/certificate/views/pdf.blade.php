<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sertifikat {{ $user->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: Georgia, serif;
            background: white;
            width: 100%;
            height: 100%;
        }
        
        .certificate-container {
            position: relative;
            width: 297mm;
            height: 210mm;
            margin: 0 auto;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .certificate-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .blanko-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }
        
        .certificate-content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        .certificate-name {
            position: absolute;
            top: 38%;
            left: 50%;
            transform: translateX(-50%);
            width: 65%;
            text-align: center;
            font-size: 42px;
            font-weight: 900;
            color: #1a1a1a;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            word-wrap: break-word;
        }
        
        .certificate-course {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translateX(-50%);
            width: 65%;
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            line-height: 1.2;
            word-wrap: break-word;
        }
        
        .certificate-score {
            position: absolute;
            top: 60%;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            font-size: 38px;
            font-weight: 800;
            color: #1a1a1a;
        }
        
        .admin-signature {
            position: absolute;
            bottom: 7.5%;
            left: 17%;
            width: 18%;
            text-align: center;
            font-size: 14px;
            font-weight: 700;
            color: #2b4726;
            text-transform: uppercase;
        }
        
        .instructor-signature {
            position: absolute;
            bottom: 7.5%;
            right: 17%;
            width: 18%;
            text-align: center;
            font-size: 14px;
            font-weight: 700;
            color: #2b4726;
            text-transform: uppercase;
        }
        
        .certificate-number {
            position: absolute;
            bottom: 5%;
            left: 50%;
            transform: translateX(-50%);
            font-size: 11px;
            color: #999;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="certificate-wrapper">
            @if(isset($blankUrl) && $blankUrl)
                <img src="{{ $blankUrl }}" class="blanko-image" alt="Sertifikat" />
            @endif
            
            <div class="certificate-content">
                <div class="certificate-name">
                    {{ $user->name }}
                </div>
                
                <div class="certificate-course">
                    {{ $course->title }}
                </div>
                
                <div class="certificate-score">
                    {{ number_format($certificate->completion_percentage, 2) }}%
                </div>
                
                <div class="admin-signature">
                    {{ optional(\DB::table('users')->where('user_type', 'admin')->first())->name }}
                </div>
                
                <div class="instructor-signature">
                    {{ $certificate->course->author ? $certificate->course->author->name : ($certificate->additional_info['instructor_name'] ?? 'Instructor') }}
                </div>
                
                <div class="certificate-number">
                    No. Sertifikat: {{ $certificate->certificate_number }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
