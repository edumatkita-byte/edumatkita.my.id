@extends('layouts.theme')

<!-- Main Content -->
@section('content')

<div class="container my-5">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">

                <div class="card-body p-5">

                    <h3 class="mb-4">{{__t('reset_your_password')}}</h3>

                    @include('inc.flash_msg')

                    <form action="" class="form-horizontal" method="POST">
                        @csrf

                        <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                            <label for="email" class=" control-label">Alamat Email</label>

                            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>

                            @if ($errors->has('email'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('email') }}</strong>
                                </span>
                            @endif
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-block btn-lg">
                                Kirim Tautan Reset Password
                            </button>
                        </div>
                    </form>


                    <p class="text-muted">Tidak terdaftar? <a href="{{route('register')}}">Daftar</a></p>

                </div>


            </div>
        </div>
    </div>
</div>

@endsection
