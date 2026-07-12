
<div class="dashboard-wrap">

    <div class="container py-4">
        <div class="row">
            <div class="col-3 dashboard-menu-col">
                <ul class="dashboard-menu">

                    <li class="{{request()->is('dashboard') ? 'active' : ''}}"><a href="{{route('dashboard')}}"> <i class="la la-dashboard"></i> Dashboard </a></li>

                    @if($auth_user->isInstructor())
                        <li class="{{request()->is('dashboard/courses/*') ? 'active' : ''}}">
                            <a href="{{route('create_course')}}"> <i class="la la-chalkboard-teacher"></i> Buat Materi Baru </a>
                        </li>
                        <li class="{{request()->is('dashboard/my-courses*') ? 'active' : ''}}">
                            <a href="{{route('my_courses')}}"> <i class="la la-graduation-cap"></i> {{__t('my_courses')}} </a>
                        </li>

                        <li><a href="#"> <i class="la la-comment-dollar"></i> Penghasilan </a></li>
                        <li><a href="#"> <i class="la la-wallet"></i> Penarikan </a></li>
                        <li><a href="#"> <i class="la la-question"></i> Tes Kuis Siswa </a></li>
                        <li class="border-top"></li>
                    @endif

                    <li><a href="#"> <i class="la la-user-cog"></i> Profil Saya </a></li>
                    <li><a href="#"> <i class="la la-pencil-square-o"></i> Materi Terdaftar </a></li>
                    <li><a href="#"> <i class="la la-heart-o"></i> Keinginan </a></li>
                    <li><a href="#"> <i class="la la-star-half-alt"></i> Ulasan </a></li>
                    <li><a href="#"> <i class="la la-question-circle-o"></i> Tes Kuis Saya </a></li>
                    <li><a href="#"> <i class="la la-history"></i> History Pembelian </a></li>
                    <li><a href="#"> <i class="la la-clipboard-list"></i> Tugas </a></li>
                    <li><a href="#"> <i class="la la-tools"></i> Pengaturan </a></li>
                </ul>
            </div>

            <div class="col-9">
                @include(theme($view))
            </div>

        </div>
    </div>

</div>
