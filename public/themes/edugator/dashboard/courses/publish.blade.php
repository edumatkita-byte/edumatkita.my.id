@extends(theme('dashboard.layout'))


@section('content')

    @include(theme('dashboard.courses.course_nav'))

    <form action="" method="post">
        @csrf

        <div class="row">
            <div class="col-md-10 offset-md-1 mt-3">
                <div class="publish-course-wrap">

                    @if( ! $course->status)
                        <div class="card">
                            <div class="card-header d-flex">
                                <h3>Draft</h3>
                            </div>
                            <div class="card-body  pt-3 pb-5 text-center">
                                <p class="course-publish-icon m-0">
                                    <i class="la la-pencil-square-o"></i>
                                </p>
                                <p class="pl-5 pr-5">
                                Materi Anda dalam status draft. Siswa tidak dapat melihat, membeli, atau mendaftar di materi ini. Untuk siswa yang sudah terdaftar, materi ini tidak akan muncul di Dashboard siswa.
                                </p>
                            </div>
                            <div class="card-footer text-center">
                                @if(get_option("lms_settings.instructor_can_publish_course"))
                                    <button type="submit" class="btn btn-dark btn-lg" name="publish_btn" value="publish"><i class="la la-arrow-circle-up"></i> Publish Materi</button>
                                @else
                                    <button type="submit" class="btn btn-dark btn-lg" name="publish_btn" value="publish"><i class="la la-arrow-circle-up"></i> Kirim untuk Melihat</button>
                                @endif
                            </div>
                        </div>

                    @elseif($course->status == 1)
                        <div class="text-center">
                            <div class="alert alert-success py-5">
                                <p class="course-publish-icon m-0"> <i class="la la-smile-o"></i></p>
                                <h3>Materi Anda telah diterbitkan</h3>
                            </div>

                            <button type="submit" class="btn btn-warning btn-lg mt-4" name="publish_btn" value="unpublish"><i class="la la-arrow-circle-down"></i> Jangan Publish Materi</button>
                        </div>
                    @elseif($course->status == 2)
                        <div class="card">
                            <div class="card-header d-flex">
                                <h3>Pending...</h3>
                            </div>
                            <div class="card-body  pt-3 pb-5 text-center">
                                <p class="course-publish-icon m-0">
                                    <i class="la la-clock-o"></i>
                                </p>
                                <p class="pl-5 pr-5">
                                    Materi Anda dalam status ditunda. Materi akan tersedia untuk umum setelah ditinjau oleh pengulas.
                                </p>
                            </div>
                        </div>

                    @elseif($course->status == 4)
                        <div class="text-center">
                            <div class="alert alert-warning py-5">
                                <p class="course-publish-icon m-0"> <i class="la la-exclamation-circle"></i></p>
                                <h3>Materi Anda dalam status tidak dipublikasikan </h3>
                            </div>

                            @if(get_option("lms_settings.instructor_can_publish_course"))
                                <button type="submit" class="btn btn-success btn-lg mt-4" name="publish_btn" value="publish"><i class="la la-arrow-circle-up"></i> Publish Materi</button>
                            @else
                                <button type="submit" class="btn btn-dark btn-lg mt-4" name="publish_btn" value="publish"><i class="la la-arrow-circle-up"></i> Kirim untuk Melihat</button>
                            @endif

                        </div>

                    @elseif($course->status == 3)
                        <div class="text-center">
                            <div class="alert alert-danger py-5">
                                <p class="course-publish-icon m-0"> <i class="la la-frown"></i></p>
                                <h3>Materi Anda telah diblokir </h3>
                            </div>
                        </div>
                    @endif



                </div>

            </div>
        </div>

    </form>



@endsection
