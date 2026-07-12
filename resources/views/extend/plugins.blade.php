@extends('layouts.admin')


@section('title-after')
    <a href="{{route('find_plugins')}}" class="btn btn-primary" > <i class="la la-plug"></i> Temukan Plugin Baru </a>
@endsection

@section('content')

    @php
        $allCount = count($plugins);
        $active_plugins = (array) json_decode(get_option('active_plugins'), true);
        $activeCount = count($active_plugins);
        $inActiveCount = $allCount - $activeCount;
    @endphp

    @if( $allCount)

        <div class="plugins-list-stats">
            <p>
                Semua ({{count($plugins)}}) | {{__a('active')}} ({{$activeCount}}) | {{__a('inactive')}} ({{$inActiveCount}})
            </p>
        </div>


        <table class="table border plugins-list">

            <thead>
            <tr>
                <th>{{__a('plugin')}}</th>
                <th>{{__a('description')}}</th>
            </tr>
            </thead>

            <tbody>

            @foreach($plugins as $plugin)

                <tr class="plugin-row-{{$plugin->activated ? 'activated' : 'deactivated'}}">
                    <td>
                        <p class="plugin-name">{{$plugin->name}}</p>

                        <p class="mb-0">
                            @if($plugin->activated)
                                <a class="activate-link" href="{{route('plugin_action', ['action' => 'deactivate', 'plugin' => $plugin->basename])}}">{{__a('deactivate')}}</a>
                            @else
                                <a class="activate-link" href="{{route('plugin_action', ['action' => 'activate', 'plugin' => $plugin->basename])}}">{{__a('activate')}}</a>
                            @endif
                        </p>

                    </td>
                    <td>

                        <div class="plugin-details">
                            <p>{{$plugin->description}}</p>

                            <p class="mb-0 font-weight-bold">{{__a('version')}} : {{$plugin->version}} | By
                                @if($plugin->author_url)
                                    <a href="{{$plugin->author_url}}" target="_blank">
                                        @endif
                                        @if($plugin->author)
                                            {!! $plugin->author !!}
                                        @endif
                                        @if($plugin->author_url)
                                    </a>
                                @endif

                                @if($plugin->url)
                                    | <a href="{{$plugin->url}}" target="_blank"> {{__a('view_details')}} </a>
                                @endif
                            </p>
                        </div>

                    </td>
                </tr>

            @endforeach

            </tbody>


        </table>

    @else

        <div class="alert alert-light bg-light d-flex">
            <div class="mr-3">
                <span class="no-plugin-icon"><i class="la la-info-circle"></i></span>
            </div>
            <div>
                <h4> Tidak ada plugin yang sesuai</h4>
                <p class="mb-0">Plugin memperluas fungsional Ʃdumαtkitα. Lihat plugin di bawah ini dan pertimbangkan untuk menggunakan plugin ini untuk membawa aplikasi Anda ke tingkat berikutnya.</p>
            </div>
        </div>

        @if(is_array($extended_plugins) && count($extended_plugins))
            <div class="extended-plugins find-plugins-lists">
                <div class="row">
                    
                </div>
            </div>
        @endif


    @endif

@endsection
