@extends('web.layout.master')

@section('title','About')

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
<section class="breadcumb-section mt40">
    <div class="cta-about-v1 mx-auto maxw1700 pt120 pb120 bdrs16 position-relative overflow-hidden d-flex align-items-center mx20-lg">
      <div class="container">
        <div class="row">
          <div class="col-xl-5">
            <div class="position-relative">
              <h2 class="text-white">About</h2>
              <p class="text-white mb30">Give your visitor a smooth online experience with a solid UX design</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section Area -->
  <section class="our-about pb0 pt60-lg">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 col-xl-6">
          <div class="about-img mb30-sm wow fadeInRight" data-wow-delay="300ms">
            <img class="w100" src="images/about/about-1.png" alt="">
          </div>
        </div>
        <div class="col-md-6 col-xl-5 offset-xl-1">
          <div class="position-relative wow fadeInLeft" data-wow-delay="300ms">
            <h2 class="mb25">Join World's Best Marketplace <br class="d-none d-xl-block"> for Workers</h2>
            <p class="text mb25">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</p>
            <div class="list-style2">
              <ul class="mb20">
                <li><i class="far fa-check"></i>Connect to freelancers with proven business experience</li>
                <li><i class="far fa-check"></i>Get matched with the perfect talent by a customer success manager</li>
                <li><i class="far fa-check"></i>Unmatched quality of remote, hybrid, and flexible jobs</li>
              </ul>
            </div>
            <a href="page-freelancer-v1.html" class="ud-btn btn-thm-border">Find Talent<i class="fal fa-arrow-right-long"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- CTA Banner -->
  <section class="p-0">
    <div class="cta-banner mx-auto maxw1600 pt120 pt60-lg pb90 pb60-lg position-relative overflow-hidden mx20-lg">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-6 col-xl-5 pl30-md pl15-xs wow fadeInRight" data-wow-delay="500ms">
            <div class="mb30">
              <div class="main-title">
                <h2 class="title">A whole world of freelance <br class="d-none d-lg-block"> talent at your fingertips</h2>
              </div>
            </div>
            <div class="why-chose-list">
              <div class="list-one d-flex align-items-start mb30">
                <span class="list-icon flex-shrink-0 flaticon-badge"></span>
                <div class="list-content flex-grow-1 ml20">
                  <h4 class="mb-1">Proof of quality</h4>
                  <p class="text mb-0 fz15">Check any pro’s work samples, client reviews, and identity <br class="d-none d-lg-block"> verification.</p>
                </div>
              </div>
              <div class="list-one d-flex align-items-start mb30">
                <span class="list-icon flex-shrink-0 flaticon-money"></span>
                <div class="list-content flex-grow-1 ml20">
                  <h4 class="mb-1">No cost until you hire</h4>
                  <p class="text mb-0 fz15">Interview potential fits for your job, negotiate rates, and only pay <br class="d-none d-lg-block"> for work you approve.</p>
                </div>
              </div>
              <div class="list-one d-flex align-items-start mb30">
                <span class="list-icon flex-shrink-0 flaticon-security"></span>
                <div class="list-content flex-grow-1 ml20">
                  <h4 class="mb-1">Safe and secure</h4>
                  <p class="text mb-0 fz15">Focus on your work knowing we help protect your data and privacy. We’re here with 24/7 support if you need it.</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6 col-xl-6 offset-xl-1 wow fadeInLeft" data-wow-delay="500ms">
            <div class="about-img"><img class="w100" src="images/about/about-6.jpg" alt=""></div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection