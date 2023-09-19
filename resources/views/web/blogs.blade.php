@extends('web.layout.master')

@section('title','Blogs')

@section('meta-tags')
    @if(!empty($seo_fields->meta_title))
      <meta name="title" content="{{ $seo_fields->meta_title }}">
    @endif

    @if(!empty($seo_fields->meta_description))
      <meta name="description" content="{{ $seo_fields->meta_description }}">
    @endif

    @if(!empty($seo_fields->meta_keywords))
      <meta name="keywords" content="{{ $seo_fields->meta_keywords }}">
    @endif
@endsection

@section('content')
<section class="pt40 pb0">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="main-title mb50">
            <h2 class="title">Blogs</h2>
            <p class="text mb-0">Our blogs for latest and informative informations and updates</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="our-blog pt-0">
    <div class="container">
      <div class="row wow fadeInUp" data-wow-delay="300ms">
        @if($blogs->count() > 0)
        @foreach ($blogs as $blog)
            <div class="col-sm-6 col-xl-3">
                <div class="blog-style1">
                <div class="blog-img"><img class="w-100 blog-img" src="{{ asset($blog->image) }}" alt=""></div>
                <div class="blog-content">
                    <a class="date" href="javascript:void(0)">{{ $blog->created_at->format('F j, Y') }} | {{ $blog->created_at->format('h:i a') }}</a>
                    <h5 class="title mb-0 mt-1" title="{{ $blog->title }}"><a href="{{ route('web.blog_info',$blog->slug) }}">{{ \Str::limit($blog->title ,50) }}</a></h5>
                    <a href="{{ route('web.blogs').'?author='.\Str::slug($blog->author) }}" class="mb-2 d-block"><small>Added by {{ $blog->author }}</small></a>
                    <p class="text mb-0">{!! \Str::limit($blog->content ,80) !!}</p>
                </div>
                </div>
            </div> 
        @endforeach
        @else
            <div class="col-12">
                <p class="mb-0">No blogs Found</p>
            </div>
        @endif
      </div>
      @if($pagination)
        <div class="row">
          <div class="col-12">
              {{ $blogs->links('vendor.pagination.bootstrap-5') }}
          </div>
        </div>
      @endif
    </div>
  </section>
@endsection