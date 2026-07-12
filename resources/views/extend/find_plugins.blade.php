@extends('layouts.admin')

@section('content')

    @if(is_array($extended_plugins) && count($extended_plugins))
        <div class="extended-plugins find-plugins-lists">

            <p>Belum ada plugin yang tersedia untuk memperluas situs web LMS Anda.</p>

            
        </div>
    @else
        {!! no_data(__a('no_plugins_msg')) !!}
    @endif


@endsection
