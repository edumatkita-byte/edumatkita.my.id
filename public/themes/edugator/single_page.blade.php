@extends('layouts.theme')

@section('content')

    <div class="blog-post-page-header bg-dark-blue text-white py-1">
        <div class="container py-1">
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    <h3 class="mb-1">{{$title}}</h3>
                </div>
            </div>
        </div>
    </div>


    <div class="blog-post-container-wrap py-3">
        <div class="container">
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    @if($post->feature_image)
                        <div class="post-feature-image-wrap mb-3">
                            <img src="{{$post->thumbnail_url->image_lg}}" alt="{{$post->title}}" class="img-fluid">
                        </div>
                    @endif

                    <div class="post-content">
                        {!! clean_html($post->post_content) !!}
                    </div>

                </div>
            </div>
        </div>
    </div>


@endsection
