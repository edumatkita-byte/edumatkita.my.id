<head>
<link rel="shortcut icon" href="{{theme_url('favicon.png')}}"/>
</head>

@extends(theme('layout-full'))

@section('content')

    @include(theme('template-part.content-navigation'), ['content' => $quiz])
    <div class="lecture-container-wrap d-flex">
        @include(theme('template-part.curriculum_item_sidebar'), ['content' => $quiz])
        <div class="lecture-container">
            <h2 class="lecture-title mb-4"> {!! $quiz->icon_html !!} {{$title}}</h2>
            @if($isEnrolled)

                <div class="quiz-instruction-wrapper">

                    @php
                        $attempt = $auth_user->get_attempt($quiz->id);
                    @endphp

                    @if(! $attempt || $attempt->status !== 'finished')
                        <div class="assignment-header-info mb-4 p-3">
                            <h4 class="mb-4">Instruksi</h4>

                            <p class="assignment-basic-info mb-2">
                                <span class="mr-4"> <i class="la la-clock"></i> <strong> Durasi : </strong> {{$quiz->option('time_limit')}} Menit </span>

                                <span class="mr-4"><i class="la la-chart-pie"></i> <strong> Total Pertanyaan : </strong> {{$quiz->option('questions_limit')}}</span>
                                <span class="mr-4"><i class="la la-check-circle"></i> <strong> Nilai Kelulusan Minimum : </strong> {{$quiz->option('passing_score')}}%</span>
                            </p>

                            <p class="font-italic text-muted m-0">
                                Harus selesai dalam sekali kerja. Anda tidak dapat menyimpan dan menyelesaikannya nanti. Tidak akan membiarkan Anda selesai apabila semua pertanyaan belum dicoba.    
                            </p>
                        </div>
                    @endif



                    @if($attempt)
                        @if($attempt->status == 'started')
                            <div class="alert alert-warning">
                                Kuis Anda telah dimulai
                            </div>
                            <div id="start-quiz-btn-wrapper" class="mt-5">
                                <button id="btn-start-quiz" class="btn btn-success btn-lg" data-quiz-id="{{$quiz->id}}">
                                    <i class="la la-play-circle"></i> Lanjutkan Kuis
                                </button>
                            </div>
                        @endif

                        @if($attempt->status === 'in_review')
                            <div class="bg-light-sky p-4 border d-flex quiz-submitted-alert">
                                <h1 class="mr-3">
                                    <i class="la la-info-circle"></i>
                                </h1>
                                <div>
                                    <h3>Hasil kuis sedang diperiksa</h3>
                                    <p>Anda telah mengirimkan kuis ini dan hasilnya sedang ditinjau, dan tutor akan segera meninjau hasil Anda, setelah itu, Anda dapat melihat hasilnya.</p>
                                </div>
                            </div>
                        @endif

                        @if($attempt->status === 'finished')

                            <div class="quiz-attempt-time-wrap bg-white p-2 border mb-3">
                                <p class="mb-0">
                                    <strong><i class="la la-clock"></i> Waktu Mulai:</strong>
                                    {{ \Carbon\Carbon::parse($attempt->created_at)->locale('id')->isoFormat('D MMMM Y') }},
                                    <strong><i class="la la-clock"></i> Waktu Selesai:</strong> 
                                    {{ \Carbon\Carbon::parse($attempt->ended_at)->locale('id')->isoFormat('D MMMM Y') }},
                                    <span class="text-info">
                    <strong><i class="la la-clock"></i> Waktu dibutuhkan:</strong>
                    {{$attempt->ended_at->diffInMinutes($attempt->created_at)}} {{__t('minutes')}}
                </span>
                                </p>
                            </div>

                            <div class="quiz-attempt-stats mb-3">
                                <ul class="list-group list-group-horizontal">
                                    <li class="list-group-item">
                                        <p class="mb-2"><strong>Total Pertanyaan</strong></p>
                                        <p class="mb-1">{{$attempt->questions_limit}}</p>
                                    </li>
                                    <li class="list-group-item">
                                        <p class="mb-2"><strong>Total Skor</strong></p>
                                        <p class="mb-1">{{$attempt->total_scores}}</p>
                                    </li>
                                    <li class="list-group-item">
                                        <p class="mb-2"><strong>Total Dijawab</strong></p>
                                        <p class="mb-1">{{$attempt->total_answered}}</p>
                                    </li>
                                    <li class="list-group-item">
                                        <p class="mb-2"><strong>Hitung di kelas?</strong></p>

                                        @if($attempt->quiz_gradable)
                                            <p class="mb-1 text-success">Ya</p>
                                        @else
                                            <p class="mb-1 text-muted">Tidak</p>
                                        @endif
                                    </li>
                                </ul>
                                <ul class="list-group list-group-horizontal">

                                    <li class="list-group-item">
                                        <p class="mb-2"><strong>Skor Kelulusan</strong></p>
                                        <p class="mb-1">
                                            @php
                                                $passing_percent = (int) $attempt->quiz->option('passing_score');

                                                $passing_score = 0;
                                                if ($passing_percent){
                                                    $passing_score = ($attempt->total_scores * $attempt->quiz->option('passing_score')) / 100;
                                                }
                                            @endphp
                                            {{$passing_score}} ({{$passing_percent}}%)
                                        </p>
                                    </li>

                                    <li class="list-group-item">
                                        <p class="mb-2"><strong>Skor diperoleh</strong></p>
                                        <p class="mb-1">{{$attempt->earned_scores}} ({{$attempt->earned_percent}}%)</p>
                                    </li>
                                    <li class="list-group-item">
                                        <p class="mb-2"><strong>Hasil</strong></p>
                                        @if($attempt->earned_percent >= $passing_percent)
                                            <p class="mb-1 text-success"> <strong> <i class="la la-check-circle"></i> Lulus</strong> </p>
                                        @else
                                            <p class="mb-1 text-danger"> <strong> <i class="la la-exclamation-circle"></i> Gagal</strong> </p>
                                        @endif
                                    </li>
                                    <li class="list-group-item">
                                        <p class="mb-2"><strong>Status</strong></p>
                                        <p class="mb-1">
                                            {!! $attempt->status_html !!}
                                        </p>
                                    </li>
                                </ul>

                            </div>


                            <div class="quiz-result-gretings">
                                @if($attempt->passed)
                                    <div class="bg-success text-white p-3 border text-center">
                                        <span class="greetings-icon"><i class="la la-trophy"></i> </span>
                                        <h2>Selamat</h2>
                                        <h3 class="mb-3">Anda lulus dengan skor <strong>{{$passing_score}} ({{$passing_percent}}%)</strong></h3>
                                    </div>
                                @else
                                    <div class="bg-warning p-3 border text-center">
                                        <span class="greetings-icon"><i class="la la-exclamation-circle"></i> </span>
                                        <h2>Gagal</h2>
                                        <h3 class="mb-3">Sayangnya, Anda tidak bisa lulus saat ini.</h3>
                                    </div>
                                @endif
                            </div>

                            <!-- Mark Complete Button -->
                            @php
                                $completed_percent = $course->completed_percent();
                            @endphp
                            @if($attempt->passed && $completed_percent >= 100)
                                <div class="mt-4 text-center">
                                    <form action="{{route('course_complete', $course->id)}}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i class="fas fa-check-circle"></i> Tandai Kursus Selesai & Ambil Sertifikat
                                        </button>
                                    </form>
                                </div>
                            @endif

                            <h4 class="my-4">Anda dapat meninjau jawaban Anda di bawah ini</h4>

                            @php
                                $answers = $attempt->answers()->with('question', 'question.options')->get();
                            @endphp

                            @if($answers->count())

                                <div class="attempt-given-answers-wrap">
                                    <div class="row">

                                        @foreach($answers as $answer)
                                            @php
                                                $qtype = $answer->question->type;
                                            @endphp


                                            <div class="col-md-6">
                                                <div class="view-attempted-answer border p-3 mb-3">

                                                    <p class="text-success mb-0">
                                                        <span class="badge badge-info mr-3"> <i class="la la-question-{{$qtype}}"></i> {{$qtype}}</span>

                                                        @if($answer->is_correct)
                                                            <span class="text-success"><i class="la la-check-circle"></i> Benar</span>
                                                        @endif

                                                    </p>

                                                    <p class="mt-3">
                                                        {{$answer->question->title}}
                                                    </p>

                                                    <h4 class="text-muted">Jawab</h4>

                                                    @if($qtype === 'text' || $qtype === 'textarea')
                                                        <p>{!! nl2br($answer->answer) !!}</p>
                                                    @elseif($qtype === 'radio' || $qtype === 'checkbox')
                                                        @php
                                                            $options = $answer->question->options->pluck('title', 'id')->toArray()
                                                        @endphp

                                                        @if($qtype === 'radio' &&  $answer->answer)
                                                            <p class="mb-0"> <i class="la la-question-{{$qtype}}"></i>
                                                                {{array_get($options, $answer->answer)}}
                                                            </p>
                                                        @elseif($qtype === 'checkbox' &&  $answer->answer)
                                                            @foreach(json_decode($answer->answer, true) as $answeredKey)
                                                                <p class="mb-0"> <i class="la la-question-{{$qtype}}"></i> {{array_get($options, $answeredKey)}}</p>
                                                            @endforeach
                                                        @endif
                                                    @endif

                                                </div>
                                            </div>

                                        @endforeach

                                    </div>
                                </div>

                            @endif

                        @endif

                    @else
                        <div id="start-quiz-btn-wrapper" class="mt-5">
                            <button id="btn-start-quiz" class="btn btn-success btn-lg" data-quiz-id="{{$quiz->id}}">
                                <i class="la la-play-circle"></i> Mulai Kuis
                            </button>
                        </div>
                    @endif

                </div>

            @else
                <div class="lecture-contents-locked text-center mt-5">
                    <div class="lecture-lock-icon mb-4">
                        <i class="la la-lock"></i>
                    </div>
                    <h4 class="lecture-lock-title mb-4">{{__t('content_locked')}}</h4>
                    @if( ! auth()->check())
                        <p class="lecture-lock-desc mb-4">
                            {!! sprintf(__t('if_enrolled_login_text'), '<a href="'.route('login').'" class="open_login_modal">', '</a>') !!}
                        </p>
                    @endif
                    <a href="{{route('course', $course->slug)}}" class="btn btn-theme-primary btn-lg">Daftar di Materi untuk Membuka Kunci</a>
                </div>
            @endif
        </div>
    </div>

@endsection

