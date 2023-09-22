@extends('web.layout.master')

@section('title', $blog->meta_title)

@section('meta-tags')
    @if(!empty($blog->meta_title))
      <meta name="title" content="{{ $blog->meta_title }}">
    @endif

    @if(!empty($blog->meta_description))
      <meta name="description" content="{{ $blog->meta_description }}">
    @endif

    @if(!empty($blog->meta_keywords))
      <meta name="keywords" content="{{ $blog->meta_keywords }}">
    @endif
@endsection

@section('custom-style')
<style>
  li{
    list-style-type: circle !important;
  }
</style>
@endsection

@section('content')
<section class="our-blog pt40">
    <div class="container">
      <div class="row wow fadeInUp" data-wow-delay="100ms">
        <div class="col-lg-12">
          <h1 class="blog-title">{{ $blog->title }}</h1>
          <div class="blog-single-meta">
            <div class="post-author d-sm-flex align-items-center">
                <a class="body-light-color" href="{{ route('web.blogs').'?category='.\Str::slug($blog->category) }}">{{ ucwords($blog->category) }}</a> <span class="mx-2">-</span> <a class="body-light-color" href="javascript:void(0)">{{ $blog->created_at->format('F j, Y') }} | {{ $blog->created_at->format('h:i a') }}</a><span class="mx-2">-</span> <a class="body-light-color" href="{{ route('web.blogs').'?author='.\Str::slug($blog->author) }}">Added by {{ $blog->author }}</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="mx-auto maxw1600 mt60 wow fadeInUp" data-wow-delay="300ms">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="large-thumb"><img class="w-100 bdrs16 blog-detail-img" src="{{ asset($blog->image) }}" alt="img"></div>
        </div>
      </div>
    </div>
    <div class="container">
        <div class="roww wow fadeInUp" data-wow-delay="500ms">
          <div class="col-xl-8 offset-xl-2">
            <div class="ui-content mt45 mb60">
              <p class="mb25 ff-heading text">{!! $blog->content !!}</p>
            </div>
          </div>
        </div>
      </div>
      @if($recentBlogs->count() > 0)
      <div class="container">
        <div class="row pt-5">
          <h3 class="mb-4">Recent Blogs</h3>
            @if($recentBlogs->count() > 4)
            <div class="col-12">
              <div class="slider-outer-dib vam_nav_style dots_none slider-4-grid2 owl-carousel owl-theme wow fadeInUp" data-wow-delay="300ms">
              @foreach ($recentBlogs as $blog)
              <div class="item">
                <div class="blog-style1">
                  <div class="blog-img"><img class="w-100 blog-img" src="{{ asset($blog->image) }}" alt=""></div>
                  <div class="blog-content">
                      <a class="date" href="javascript:void(0)">{{ $blog->created_at->format('F j, Y') }} | {{ $blog->created_at->format('h:i a') }}</a>
                      <h5 class="title mb-0 mt-1" title="{{ $blog->title }}"><a href="{{ route('web.blog_info',$blog->slug) }}">{{ \Str::limit($blog->title ,50) }}</a></h5>
                      <small class="mb-2 d-block">Added by {{ $blog->author }}</small>
                      <p class="text mb-0">{{ \Str::limit($blog->content ,80) }}</p>
                  </div>
                </div>
              </div> 
              @endforeach
              </div>
            </div>
            @else
              @foreach ($recentBlogs as $blog)
              <div class="col-lg-3 col-md-6 col-12">
                <div class="blog-style1">
                  <div class="blog-img"><img class="w-100 blog-img" src="{{ asset($blog->image) }}" alt=""></div>
                  <div class="blog-content">
                      <a class="date" href="javascript:void(0)">{{ $blog->created_at->format('F j, Y') }} | {{ $blog->created_at->format('h:i a') }}</a>
                      <h5 class="title mb-0 mt-1" title="{{ $blog->title }}"><a href="{{ route('web.blog_info',$blog->slug) }}">{{ \Str::limit($blog->title ,50) }}</a></h5>
                      <small class="mb-2 d-block">Added by {{ $blog->author }}</small>
                      <p class="text mb-0">{!! \Str::limit($blog->content ,80) !!}</p>
                  </div>
                </div>
              </div> 
              @endforeach
            @endif
      </div>
      </div>
      @endif
</section>
@endsection