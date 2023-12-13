@extends('web.layout.master')

@section('title', (!empty($seo_fields->meta_title) ? $seo_fields->meta_title : 'Kidney Stones Treatment - Contact'))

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
<section class="breadcumb-section wow fadeInUp mt40">
    <div class="cta-commmon-v1 cta-banner bgc-thm2 mx-auto maxw1700 pt120 pb120 bdrs16 position-relative overflow-hidden d-flex align-items-center mx20-lg">
      <img class="left-top-img wow zoomIn" src="images/vector-img/left-top.png" alt="">
      <img class="right-bottom-img wow zoomIn" src="images/vector-img/right-bottom.png" alt="">
      <div class="container">
        <div class="row">
          <div class="col-xl-5">
            <div class="position-relative wow fadeInUp" data-wow-delay="300ms">
              <h2 class="text-white">Contact us</h2>
              <p class="text mb0 text-white">We'd love to talk about how we can help you.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Our Contact Info -->
  <section class="pt-0">
    <div class="container">
      <div class="row wow fadeInUp" data-wow-delay="300ms">
        <div class="col-lg-6">
          <div class="position-relative mt40">
            <div class="main-title">
              <h4 class="form-title mb25">Keep In Touch With Us.</h4>
              <p class="text">Neque convallis a cras semper auctor. Libero id faucibus nisl tincidunt egetnvallis.</p>
            </div>
            <div class="iconbox-style1 contact-style d-flex align-items-start mb30">
              <div class="icon flex-shrink-0"><span class="flaticon-tracking"></span></div>
              <div class="details">
                <h5 class="title">Address</h5>
                <p class="mb-0 text">328 Queensberry Street, North <br> Melbourne VIC 3051, Australia.</p>
              </div>
            </div>
            <div class="iconbox-style1 contact-style d-flex align-items-start mb30">
              <div class="icon flex-shrink-0"><span class="flaticon-call"></span></div>
              <div class="details">
                <h5 class="title">Phone</h5>
                <p class="mb-0 text">+(0) 392 94 03 01</p>
              </div>
            </div>
            <div class="iconbox-style1 contact-style d-flex align-items-start mb30">
              <div class="icon flex-shrink-0"><span class="flaticon-mail"></span></div>
              <div class="details">
                <h5 class="title">Email</h5>
                <p class="mb-0 text">hello@gmail.com</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="contact-page-form default-box-shadow1 bdrs8 bdr1 p50 mb30-md bgc-white">
            <h4 class="form-title mb25">Tell us about yourself</h4>
            <p class="text mb30">Whether you have questions or you would just like to say hello, contact us.</p>
            <form id="contactForm" class="form-style1">
              @csrf
              <div class="row">
                <div class="col-12">
                  <div class="prompt"></div>
                </div>
                <div class="col-md-6">
                  <div class="mb20">
                    <label class="heading-color ff-heading fw500 mb10" for="">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb20">
                    <label class="heading-color ff-heading fw500 mb10">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" name="email" placeholder="Enter your email address" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb20">
                    <label class="heading-color ff-heading fw500 mb10">Phone</label>
                    <input type="text" class="form-control" name="phone" placeholder="Enter phone number">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb20">
                    <label class="heading-color ff-heading fw500 mb10">Reason</label>
                    <select name="reason" id="reason" class="form-control">
                      <option value="">Select Reason</option>
                      <option value="Listing Enquiry">Listing Enquiry</option>
                      <option value="Sponsored Enquiry">Sponsored Enquiry</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="mb20">
                    <label class="heading-color ff-heading fw500 mb10">Listing Url</label>
                    <input type="text" class="form-control" name="listing_url" placeholder="Please enter your listing url">
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="mb20">
                    <label class="heading-color ff-heading fw500 mb10" for="">Message <span class="text-danger">*</span></label>
                    <textarea name="message" id="message" cols="30" rows="6" placeholder="Enter your message" required></textarea>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-group position-relative mb-4">
                      @php
                          $random = rand(1000,9999);
                      @endphp
                      <span style="-webkit-user-select: none;
-khtml-user-select: none;
-moz-user-select: none;
-ms-user-select: none;
-o-user-select: none;
user-select: none;
background: #fff;
border: 1px solid #d1d1d1;
padding-left: 10px;
padding-right: 10px;
padding-top: 3px;
padding-bottom: 3px;
" class="captha text-theme-dark">{{$random}}</span>
                      <input type="hidden" name="captcha" value="{{$random}}">
                      <input type="text" name="captcha_enter" class="form-control custom_input"
                             placeholder="Input the code" required>
                  </div>
              </div>
                <div class="col-md-12">
                  <div class="">
                    <button id="contactBtn" class="ud-btn btn-thm" type="submit">Send Message<i class="fal fa-arrow-right-long"></i></button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section> 
@endsection

@section('custom-script')
<script>
  $('#contactForm').validate({
        submitHandler: function () {
            'use strict';
            ajaxCall($('#contactForm'), "{{ route('web.send_message') }}", $('#contactBtn'), "{{ route('web.contact') }}", onRequestSuccess);
        }
    });
</script>
@endsection