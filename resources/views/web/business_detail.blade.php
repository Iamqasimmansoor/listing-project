@extends('web.layout.master')

@section('title')
@if($listing->type == 'doctor')
Dr {{$listing->fullname}} - Urology Specialist in {{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}
@elseif($listing->type == 'clinic')
{{$listing->fullname}} -  Urology and Kidney Clinic in {{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}
@elseif($listing->type == 'hospital')
{{$listing->fullname}} -  Urology and Kidney Hospital in {{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}
@endif
@endsection

@section('meta-tags')
  @if($listing->type == 'doctor')
    <meta name="title" content="Dr {{$listing->fullname}} - Urology Specialist in {{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}">
    <meta name="description" content="Dr {{ $listing->fullname }} renowned Urologist from {{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }} with an experience of {!! $listing->total_experience !!} years.{!! $listing->bio !!}">
    <meta name="keywords" content="{{ $listing->fullname }} , kidney specialist, kidney doctor, nephrologist, urologist specialist, kidney stone specialist, urology specialist, nephrology specialist">
  @elseif($listing->type == 'clinic')
    <meta name="title" content="{{$listing->fullname}} -  Urology and Kidney Clinic in {{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}">
    <meta name="description" content="Get the best in class kidney stone treatment under the expert guidance of {{$listing->fullname}}. {!! $listing->bio !!}">
    <meta name="keywords" content="kidney stone treatment clinic, kidney stone clinic, urology clinic, nephrology clinic, kidney treatment clinic">
  @elseif($listing->type == 'hospital')
    <meta name="title" content="{{$listing->fullname}} -  Urology and Kidney Hospital in {{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}">
    <meta name="description" content="{{$listing->fullname}} is one the best kidney treatment hospitals in {{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}. {!! $listing->total_experience !!} years of experience in nephrology, world class staff and amenities.">
    <meta name="keywords" content="kidney stone treatment hospital, kidney stone hospital, urology hospital, nephrology hospital, kidney treatment hospital">
  @endif
@endsection

@section('custom-style')
<style>
  li{
    list-style-type: disc;
  }
  li::marker{
    color: #5BBB7B;
  }
  h2{
    font-size: 24px !important;
  }
  .business-detail-img{
    height: 340px;
    object-fit: cover;
    width: 100%;
    background-color: #3b3b3b;
  }
  .list-style1 ul ul li{
    list-style-type: disc;
    display: list-item;
    margin-bottom: 10px;
  }
</style>
@endsection

@section('content')
  <section class="pt10 pb90 pb30-md">
    <div class="container">
      <div class="row wrap justify-content-center">
        {{-- <div class="col-lg-8">
          <div class="column">
            <div class="mb-4">
                <img src="{{ asset($listing->photo) }}" alt="img" class="img-fluid">
            </div>
            <div class="service-about">
              <h4>Description</h4>
              <p>{{ $listing->description }}</p>
            </div>
          </div>
        </div> --}}
        <div class="col-lg-4 col-12">
          <div class="column">
            <div class="ms-lg-auto">
              <div class="price-widget">
                <div class="price-content">
                  <div class="mb-4">
                      <img src="{{ asset($listing->photo) }}" alt="img" class="img-fluid business-detail-img">
                  </div>
                    <h1 class="profile-name">{{ $listing->fullname }}</h1>
                    @if(!empty($listing->bio) && ($listing->bio != 'N/A') && ($listing->bio != 'NA'))
                    <p class="text fz14">{!! $listing->bio !!}</p>
                    @else
                    <p class="mb-2 fz-14">- Dedicated kidney stone specialist with a passion for patient well-being. Combining expertise and empathy for pain-free living.</p>
                    <p class="mb-2 fz-14">- Renowned kidney stone doctor, committed to personalized care. Striving to eliminate kidney stone troubles with advanced treatments and compassionate support.</p>
                    <p class="mb-2 fz-14">- Leading the fight against kidney stones, one patient at a time. Pioneering innovative solutions for a stone-free future.</p>
                    <p class="mb-2 fz-14">- Devoted to preventing and treating kidney stones. Bringing hope, expertise, and relief to patients for a healthier, stone-free life.</p>
                    <p class="mb-2 fz-14">- Kidney stone expert, dedicated to your comfort and well-being. Transforming lives by eliminating the pain and challenges of kidney stones.</p>
                    <p class="mb-2 fz-14">- Your partner in kidney stone care. Passionate about delivering comprehensive treatment and a life without stone-related pain.</p>
                    <p class="mb-2 fz-14">- Kidney stone specialist with a heart for healing. Committed to transforming patients' lives by defeating kidney stones with compassion and expertise.</p>
                    <p class="mb-2 fz-14">- Innovative kidney stone doctor, dedicated to delivering cutting-edge treatments and a pain-free future for all patients.</p>
                    <p class="mb-0 fz-14">- Combining experience and empathy in kidney stone care. Committed to helping patients conquer kidney stones and embrace a stone-free life.</p>
                    @endif
                    <hr class="opacity-100 mb20">
                    <div class="list-style1">
                      <ul class="business-detail-list">
                        <li class="mb15">
                          <i class="far fa-clinic-medical text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Type : </span> <a href="{{ route('web.list_business').'?type='.$listing->type }}"><span>{{ ucwords($listing->type) }}</span></a>
                          </div>
                        </li>
                        @if((!empty($listing->website)) && ($listing->website != 'NA') && ($listing->website != 'N/A'))
                        <li class="mb15">
                          <i class="far fa-link text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Website : </span> <a href="{{ $listing->website }}">{{ $listing->website }}</a>
                          </div>
                        </li>
                        @else
                        <li class="mb15">
                          <i class="far fa-link text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Website : </span> <a href="javascript:void(0)">No Website Found</a>
                          </div>
                        </li>
                        @endif
                        <li class="mb15">
                          <i class="far fa-map-marker-alt text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Address : </span> <span>{{ $listing->address }}</span>
                          </div>
                        </li>
                      </ul>
                    </div>
                    <div class="d-grid">
                      @if((!empty($listing->email)) && ($listing->email != 'NA') && ($listing->email != 'N/A'))
                      <a href="javascript:void(0)" data-btn-type="email" data-value="{{ $listing->email }}" data-click="false" class="ud-btn btn-thm mb-3 {{ (!empty($listing->email)) ? 'action-buttons' : '' }}"><i class="fal fa-envelope me-2"></i><span class="action-btn-text">{{ (!empty($listing->email)) ? 'Show email' : 'N/A' }}</span></a>
                      @else
                      <a href="javascript:void(0)" class="ud-btn btn-thm mb-3"><i class="fal fa-envelope me-2"></i><span class="action-btn-text">No Email ID Found</span></a>
                      @endif
                      <a href="javascript:void(0)" data-btn-type="phone" data-value="{{ $listing->phone }}" data-click="false" class="ud-btn btn-thm {{ (!empty($listing->phone)) ? 'action-buttons' : '' }}"><i class="fal fa-phone me-2"></i><span class="action-btn-text">{{ (!empty($listing->phone)) ? 'Show phone #' : 'N/A' }}</span></a>
                    </div>
                  </div>             
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-8 col-12">
          <div class="column">
            <div class="ms-lg-auto">
              <div class="price-widget">
                <div class="price-content">
                    <div class="list-style1 mb-4">
                      <ul class="business-detail-list">
                        @if(!empty($listing->qualification) && ($listing->qualification != 'N/A') && ($listing->qualification != 'NA'))
                        <li class="mb15">
                          <i class="far fa-graduation-cap text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <h2>Education</h2> 
                            <div class="mb-0">{!! $listing->qualification !!}</div>
                          </div>
                        </li>
                        @endif
                        @if(!empty($listing->total_experience) && ($listing->total_experience != 'N/A') && ($listing->total_experience != 'NA'))
                        <li class="mb15">
                          <i class="far fa-star text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <h2>Hospital Affiliations</h2> 
                            <div class="mb-0">{!! $listing->total_experience !!}</div>
                          </div>
                        </li>
                        @endif
                        <li class="mb15">
                          <i class="far fa-map-marker text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <h2>Location</h2> 
                            <a href="{{ route('web.list_business').'?country='.\Str::slug($listing->get_country->name).'&state='.\Str::slug($listing->get_state->name).'&city='.\Str::slug($listing->get_city->name) }}"><span>{{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}</span></a>
                          </div>
                        </li>
                      </ul>
                    </div>
                    @if(!empty($listing->description) && ($listing->description != 'N/A') && ($listing->description != 'NA'))
                    <h2 class="description-heading">Description</h2>
                    <hr class="opacity-100">
                    <div class="mb-3">{!! $listing->description !!}</div>
                    @endif
                    <div class="d-grid">
                      <a href="{{ route('web.edit_business_request') }}" class="text-danger"><i class="fal fa-warning me-2"></i><span>Report an Error</span></a>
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
                      <p class="text-muted list-desc-min-height">{!! \Str::limit($listing->bio, 70) !!}</p>
                      <div class="review-meta">
                        <p class="mb-0 body-color fz14"><span class="dark-color"><strong>Location: </strong></span><a href="{{ route('web.list_business').'?country='.\Str::slug($listing->get_country->name).'&state='.\Str::slug($listing->get_state->name).'&city='.\Str::slug($listing->get_city->name) }}"><span>{{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}</span></a></p>
                      </div>
                      <hr class="my-2">
                      <div class="list-meta d-flex justify-content-center align-items-center mt15">
                          <a href="{{ route('web.business_detail',[$listing->type, $listing->slug]) }}" class="btn btn-success btn-theme w-100">View Profile</a>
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
                  <p class="text-muted list-desc-min-height">
                      {!! \Str::limit($listing->bio, 70) !!}
                  </p>
                  <div class="review-meta">
                    <p class="mb-0 body-color fz14"><span class="dark-color"><strong>Location: </strong></span><a href="{{ route('web.list_business').'?country='.\Str::slug($listing->get_country->name).'&state='.\Str::slug($listing->get_state->name).'&city='.\Str::slug($listing->get_city->name) }}"><span>{{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}</span></a></p>
                  </div>
                  <hr class="my-2">
                    <div class="list-meta d-flex justify-content-center align-items-center mt15">
                        <a href="{{ route('web.business_detail',[$listing->type, $listing->slug]) }}" class="btn btn-success btn-theme w-100">View Profile</a>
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

@section('custom-script')
<script>
  $('.action-buttons').on('click',function(e){
    e.preventDefault();
    if($(this).attr('data-btn-type') == 'email'){
      if($(this).attr('data-click') == 'false'){
        $(this).attr('href','mailto:'+$(this).attr('data-value'));
        $(this).find('.action-btn-text').text($(this).attr('data-value'));
        $(this).attr('data-click','true');
      }else{
        window.location.href = $(this).attr('href');
      }     
    }else if($(this).attr('data-btn-type') == 'phone'){
      if($(this).attr('data-click') == 'false'){
        $(this).attr('href','tel:'+$(this).attr('data-value'));
        $(this).find('.action-btn-text').text($(this).attr('data-value'));
        $(this).attr('data-click','true');
      }else{
        window.location.href = $(this).attr('href');
      } 
    }
  });
  var maxReviewContentHeight = 0;

$('.list-content .review-meta').each(function(){
    if($(this).height() > maxReviewContentHeight){
        maxReviewContentHeight = $(this).height();
    }
});

$('.list-content .review-meta').height(maxReviewContentHeight);


var maxListTitleHeight = 0;

$('.list-content .list-title').each(function(){
    if($(this).height() > maxListTitleHeight){
        maxListTitleHeight = $(this).height();
    }
});

$('.list-content .list-title').height(maxListTitleHeight);
</script>
@endsection