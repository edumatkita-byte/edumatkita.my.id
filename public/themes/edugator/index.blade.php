@extends('layouts.theme')

 
@section('content')

    <div class="hero-banner py-3">

        <div class="container">
            <div class="row">
                <div class="col-md-12 col-lg-6">

                    <div class="hero-left-wrap">
                        <h1 class="hero-title mb-4">{{__t('hero_title')}}</h1>
                        <p class="hero-subtitle  mb-4">
                            {!! __t('hero_subtitle') !!}
                        </p>
                        <a href="{{route('categories')}}" class="btn btn-theme-primary btn-lg">Temukan Materi</a>
                    </div>

                </div>


                <div class="col-md-12 col-lg-6 hero-right-col">
                    <div class="hero-right-wrap">
                        <img src="{{theme_url('images/hero-image.png')}}" class="img-fluid" />
                    </div>
                </div>
            </div>
        </div>


    </div>


    <div class="home-section-wrap home-info-box-wrapper py-5">
        <div class="container">
            <div class="row">

                <div class="col-md-3">
                    <div class="home-info-box">
                        <img src="{{theme_url('images/skills.svg')}}">
                        <h3 class="info-box-title">Belajar matematika dengan cara terbaru</h3>
                        <p class="info-box-desc">seperti belajar konsep tertulis, pembahasan materi langsung dalam bentuk video, dan mengerjakan soal kuis evaluasi </p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="home-info-box">
                        <img src="{{theme_url('images/career-goal.svg')}}">
                        <h3 class="info-box-title">Siap untuk berkarir</h3>
                        <p class="info-box-desc">permintaan tenaga kerja yang tinggi seperti tutor, guru, dan administrasi</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="home-info-box">
                        <img src="{{theme_url('images/instructions.svg')}}">
                        <h3 class="info-box-title">Bimbingan dari tutor handal</h3>
                        <p class="info-box-desc">Setiap materi dirancang tutor handal</p>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="home-info-box">
                        <img src="{{theme_url('images/cartificate.svg')}}">
                        <h3 class="info-box-title">Dapatkan sertifikat</h3>
                        <p class="info-box-desc">Dapatkan sertifikasi setelah menyelesaikan materi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @if($featured_courses->count())
        <div class="home-section-wrap home-featured-courses-wrapper py-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-header-wrap">
                            <h3 class="section-title">
                                {{__t('featured_courses')}}

                                <a href="{{route('featured_courses')}}" class="btn btn-link float-right"><i class="la la-bookmark"></i> {{__t('all_featured_courses')}}</a>
                            </h3>

                            <p class="section-subtitle">{{__t('featured_courses_desc')}}</p>
                        </div>
                    </div>
                </div>
                <div class="popular-courses-cards-wrap mt-3">
                    <div class="row">
                        @foreach($featured_courses as $course)
                            {!! course_card($course, 'col-md-4') !!}
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif


    <div class="mid-callto-action-wrap text-white text-center py-7">
        <div class="container py-3">
            <div class="row">
                <div class="col-md-12">
                    <h2 class="mb-3">Temukan materi terbaik untuk Anda</h2>
                    <h4 class="mb-3 mid-callto-action-subtitle">Pilih dari sekian banyak video materi matematika <br /> dengan penambahan publikasi setiap hari</h4>

                    <a href="{{route('courses')}}" class="btn btn-warning btn-lg" >Temukan Materi Baru</a>
                </div>
            </div>
        </div>
    </div>

    @if($popular_courses->count())
        <div class="home-section-wrap home-fatured-courses-wrapper py-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-header-wrap">
                            <h3 class="section-title">{{__t('popular_courses')}}

                                <a href="{{route('popular_courses')}}" class="btn btn-link float-right"><i class="la la-bolt"></i> {{__t('all_popular_courses')}}</a>
                            </h3>
                            <p class="section-subtitle">{{__t('popular_courses_desc')}}</p>
                        </div>
                    </div>
                </div>
                <div class="popular-courses-cards-wrap mt-3">
                    <div class="row">
                        @foreach($featured_courses as $course)
                            {!! course_card($course) !!}
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif


    @if($new_courses->count())
        <div class="home-section-wrap home-new-courses-wrapper py-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="section-header-wrap">
                            <h3 class="section-title">{{__t('new_arrival')}}

                                <a href="{{route('courses')}}" class="btn btn-link float-right"><i class="la la-list"></i> {{__t('all_courses')}}</a>
                            </h3>
                            <p class="section-subtitle">{{__t('new_arrival_desc')}}</p>
                        </div>
                    </div>
                </div>

                <div class="popular-courses-cards-wrap mt-3">
                    <div class="row">
                        @foreach($new_courses as $course)
                            {!! course_card($course) !!}
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($posts->count())
    <div class="home-section-wrap home-blog-section-wrapper py-5">

        <div class="container">

            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="section-header-wrap">
                        <h3 class="section-title">{{__t('latest_blog_text')}}</h3>
                        <p class="section-subtitle">{{__t('latest_blog_desc')}}</p>
                    </div>
                </div>
            </div>


            <div class="row">
                @foreach($posts as $post)
                    <div class="col-lg-4 mb-4">
                        <div class="home-blog-card">
                            <a href="{{$post->url}}">
                                <img src="{{$post->thumbnail_url->image_md}}" alt="{{$post->title}}" class="img-fluid">
                            </a>
                            <div class="excerpt px-4">
                                <h2><a href="{{$post->url}}">{{$post->title}}</a></h2>
                                <div class="post-meta d-flex justify-content-between">
                                    <span>
                                        <i class="la la-user"></i>
                                        <a href="{{route('profile', $post->user_id)}}">
                                            {{$post->author->name}}
                                        </a>
                                    </span>
                                    <span>&nbsp;<i class="la la-calendar"></i>&nbsp; 
                                    {{ \Carbon\Carbon::parse($post->published_time)->locale('id')->isoFormat('D MMMM Y') }}</span>
                                </div>
                                <p class="mt-4">
                                    <a href="{{$post->url}}"><strong>Baca Selengkapnya <i class="la la-arrow-right"></i> </strong></a>
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="btn-see-all-posts-wrapper pt-4">
                <div class="row">
                    <div class="col-md-12 d-flex">
                        <a href="{{route('blog')}}" class="btn btn-lg btn-theme-primary ml-auto mr-auto">
                            <i class="la la-blog"></i> Lihat Semua Postingan
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @endif

    <div class="home-section-wrap home-cta-wrapper py-5 ">

        
    <div class="home-partners-logo-section pb-5 mb-5 text-center">
            <div class="container">

                <h5 class="home-partners-title mb-5">Perusahaan yang berafiliasi dengan kami untuk berkembang bersama.</h5>

                <div class="home-partners-logo-wrap">
                    <div class="logo-item">
                        <a href="https://www.bi.go.id/"><img src="{{theme_url('images/bank-indonesia.png')}}" alt="bank indonesia" /></a>
                    </div>
                    <div class="logo-item">
                        <a href="https://alhazenschool.com/"><img src="{{theme_url('images/alhazen.png')}}" alt="alhazen" /></a>
                    </div>
                    <div class="logo-item">
                        <a href="https://isef.co.id/"><img src="{{theme_url('images/isef.png')}}" alt="isef" /></a>
                    </div>
                    <div class="logo-item">
                        <a href=""><img src="{{theme_url('images/fesyar.png')}}" alt="fesyar" /></a>
                    </div>
                    <div class="logo-item">
                        <a href="https://www.ekonomisyariah.org/"><img src="{{theme_url('images/ekosyar.png')}}" alt="ekosyar" /></a>
                    </div>
                </div>

            </div>
        </div>

                

        <div class="container">
            <div class="row">
                <div class="col-sm-6 home-cta-left-col">

                    <div class="home-cta-text-wrapper px-5 text-center">
                        <h4>Jadi seorang Tutor</h4>
                        <p>Sebarkan pengetahuan Anda ke banyak siswa melalui platform pengajaran Ʃdumαtkitα. Anda dapat mengajarkan materi apapun yang Anda kuasai.
                        </p>
                        <a href="{{route('create_course')}}" class="btn btn-theme-primary">Mulai Mengajar Sekarang</a>

                    </div>

                </div>

                <div class="col-sm-6">

                    <div class="home-cta-text-wrapper px-5 text-center">
                        <h4>Temukan materi terbaru</h4>
                        <p>Dapatkan pengetahuan baru dan daftar ke materi baru. Belajar terus-menerus adalah satu-satunya kunci untuk menjaga diri Anda tetap uptodate dengan IPTEK modern.

                        </p>
                        <a href="{{route('courses')}}" class="btn btn-theme-primary">{{__t('find_new_courses')}}</a>
                    </div>

                </div>

            </div>
        </div>

    </div>

@endsection