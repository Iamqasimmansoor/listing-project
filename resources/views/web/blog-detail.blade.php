@extends('web.layout.master')

@section('title','Blog Detail')

@section('content')
<section class="our-blog pt40">
    <div class="container">
      <div class="row wow fadeInUp" data-wow-delay="100ms">
        <div class="col-lg-12">
          <h2 class="blog-title">{{ $blog->title }}</h2>
          <div class="blog-single-meta">
            <div class="post-author d-sm-flex align-items-center">
                <a class="body-light-color" href="javascript:void(0)">{{ ucwords($blog->category) }} - </a><a class="ml15 body-light-color" href="javascript:void(0)">{{ $blog->created_at->format('F j, Y') }}</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="mx-auto maxw1600 mt60 wow fadeInUp" data-wow-delay="300ms">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="large-thumb"><img class="w-100 bdrs16" src="{{ asset($blog->image) }}" alt="img"></div>
        </div>
      </div>
    </div>
    <div class="container">
        <div class="roww wow fadeInUp" data-wow-delay="500ms">
          <div class="col-xl-8 offset-xl-2">
            <div class="ui-content mt45 mb60">
              <h5 class="mb20">Description</h5>
              <p class="mb25 ff-heading text">{{ $blog->content }}</p>
            </div>
          </div>
        </div>
      </div>
</section>
@endsection