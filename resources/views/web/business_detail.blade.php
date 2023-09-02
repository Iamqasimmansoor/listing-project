@extends('web.layout.master')

@section('title','Business Detail')

@section('meta-tags')
  @if($listing->type == 'doctor')
    <meta name="title" content="Dr {{$listing->fullname}} - Urology Specialist in {{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}">
    <meta name="description" content="{{ $listing->fullname }} renowned Urologist from {{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }} with an experience of {{ $listing->total_experience }} years.{{ $listing->bio }}">
    <meta name="keywords" content="{{ $listing->fullname }} , kidney specialist, kidney doctor, nephrologist, urologist specialist, kidney stone specialist, urology specialist, nephrology specialist">
  @elseif($listing->type == 'clinic')
    <meta name="title" content="{{$listing->fullname}} -  kidney stone treatment clinic, kidney stone clinic, urology clinic, nephrology clinic, kidney treatment clinic in {{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}">
    <meta name="description" content="{{ $listing->bio }}">
    <meta name="keywords" content=" kidney stone treatment clinic, kidney stone clinic, urology clinic, nephrology clinic, kidney treatment clinic">
  @elseif($listing->type == 'hospital')
    <meta name="title" content="{{$listing->fullname}} - kidney stone treatment hospital, kidney stone hospital, urology hospital, nephrology hospital, kidney treatment hospital in {{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}">
    <meta name="description" content="{{ $listing->bio }}">
    <meta name="keywords" content="kidney stone treatment hospital, kidney stone hospital, urology hospital, nephrology hospital, kidney treatment hospital">
  @endif
@endsection

@section('content')
  <section class="pt10 pb90 pb30-md">
    <div class="container">
      <div class="row wrap">
        <div class="col-lg-8">
          <div class="column">
            <div class="mb-4">
                <img src="{{ asset($listing->photo) }}" alt="img" class="img-fluid">
            </div>
            <div class="service-about">
              <h4>Description</h4>
              <p>{{ $listing->description }}</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="column">
            <div class="blog-sidebar ms-lg-auto">
              <div class="price-widget">
                <div class="price-content">
                    <h1 class="profile-name">{{ $listing->fullname }}</h1>
                    <p class="text fz14">{{ $listing->bio }}</p>
                    <hr class="opacity-100 mb20">
                    <div class="list-style1">
                      <ul class="business-detail-list">
                        <li class="mb15">
                          <i class="far fa-clinic-medical text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Type : </span> <a href="{{ route('web.list_business').'?type='.$listing->type }}"><span>{{ ucwords($listing->type) }}</span></a>
                          </div>
                        </li>
                        <li class="mb15">
                          <i class="far fa-graduation-cap text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Qualification : </span> <span>{{ $listing->qualification }}</span>
                          </div>
                        </li>
                        <li class="mb15">
                          <i class="far fa-star text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Experience : </span> <span>{{ $listing->total_experience }} Years</span>
                          </div>
                        </li>
                        <li class="mb15">
                          <i class="far fa-map-marker text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Location : </span> <a href="{{ route('web.list_business').'?country='.\Str::slug($listing->get_country->name).'&state='.\Str::slug($listing->get_state->name).'&city='.\Str::slug($listing->get_city->name) }}"><span>{{ $listing->get_country->name.', '.$listing->get_state->name.', '.$listing->get_city->name }}</span></a>
                          </div>
                        </li>
                        <li class="mb15">
                          <i class="far fa-link text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Website : </span> <a href="{{ $listing->website }}">{{ $listing->website }}</a>
                          </div>
                        </li>
                        <li class="mb15">
                          <i class="far fa-map-marker-alt text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Address : </span> <span>{{ $listing->address }}</span>
                          </div>
                        </li>
                        <li class="mb15">
                          <i class="far fa-envelope text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">{{ $listing->email }}</span>
                          </div>
                        </li>
                      </ul>
                    </div>
                    <div class="d-grid">
                      <a href="tel:{{ $listing->phone }}" class="ud-btn btn-thm"><i class="fal fa-phone me-2"></i><span>{{ $listing->phone }}</span></a>
                    </div>
                  </div>             
              </div>
            </div>
          </div>
        </div>
      </div>
      @if($recomended_listings->count() > 0)
      <div class="row pt-5">
        <h3 class="mb-4">Recommended bussiness</h3>
        @if($recomended_listings->count() > 4)
        <div class="col-12">
          <div class="slider-outer-dib vam_nav_style dots_none slider-4-grid2 owl-carousel owl-theme wow fadeInUp" data-wow-delay="300ms">
            @foreach ($recomended_listings as $listing)
            <div class="item">
              <div class="listing-style1">
                  <div class="list-thumb">
                      <a href="{{ route('web.business_detail',[$listing->type, $listing->slug]) }}">
                          <img class="w-100 listing-img" src="{{ asset($listing->photo) }}" alt="img">
                      </a>
                  </div>
                  <div class="list-content">
                      <a href="{{ route('web.list_business').'?type='.$listing->type }}"><p class="list-text body-color text-theme fz14 mb-1">{{ ucwords($listing->type) }}</p></a>
                      <h5 class="list-title mb-2"><a href="{{ route('web.business_detail',[$listing->type, $listing->slug]) }}">{{ $listing->fullname }}</a></h5>
                      <p class="text-muted list-desc-min-height">{{ \Str::limit($listing->bio, 70) }}</p>
                      <div class="review-meta d-flex align-items-center">
                          <i class="fas fa-star fz10 review-color me-2"></i>
                          <p class="mb-0 body-color fz14"><span class="dark-color me-2">{{ $listing->qualification }}</span><span class="me-2"> | </span><span>{{ $listing->total_experience }} Years</span></p>
                      </div>
                  </div>
              </div>
            </div>
          @endforeach
          </div>
        </div>
        @else
        @foreach ($recomended_listings as $listing)
        <div class="col-sm-6 col-xl-3 col-md-4">
          <div class="listing-style1">
              <div class="list-thumb">
                  <a href="{{ route('web.business_detail',[$listing->type, $listing->slug]) }}">
                      <img class="w-100 listing-img" src="{{ asset($listing->photo) }}" alt="img">
                  </a>
              </div>
              <div class="list-content">
                  <a href="{{ route('web.list_business').'?type='.$listing->type }}"><p class="list-text body-color text-theme fz14 mb-1">{{ ucwords($listing->type) }}</p></a>
                  <h5 class="list-title mb-2"><a href="{{ route('web.business_detail',[$listing->type, $listing->slug]) }}">{{ $listing->fullname }}</a></h5>
                  <p class="text-muted list-desc-min-height">{{ \Str::limit($listing->bio, 70) }}</p>
                  <div class="review-meta d-flex align-items-center">
                      <i class="fas fa-star fz10 review-color me-2"></i>
                      <p class="mb-0 body-color fz14"><span class="dark-color me-2">{{ $listing->qualification }}</span><span class="me-2"> | </span><span>{{ $listing->total_experience }} Years</span></p>
                  </div>
              </div>
          </div>
        </div>
      @endforeach
        @endif
      </div>
      @endif
    </div>
  </section>
@endsection