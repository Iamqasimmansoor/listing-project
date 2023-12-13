@extends('web.layout.master')

@section('title', (!empty($seo_fields->meta_title) ? $seo_fields->meta_title : 'Kidney Stones Treatment - Delete Business Request'))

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
<section class="our-register">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 m-auto wow fadeInUp" data-wow-delay="300ms">
          <div class="main-title text-center">
            <h2 class="title">Delete Business Request</h2>
            <p class="paragraph">Submit all the required information of your business.</p>
          </div>
        </div>
      </div>
      <div class="row wow fadeInRight" data-wow-delay="300ms">
        <div class="col-xl-10 mx-auto">
          <div class="log-reg-form search-modal form-style1 bgc-white p50 p30-sm default-box-shadow1 bdrs12 form-box-shadow">
            <div class="mb30">
              <h4>Enter your valid information and reason!</h4>
            </div>
            <form id="deleteRequestForm">
              @csrf
                <div class="row">
                    <div class="col-12">
                      <div class="prompt"></div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" placeholder="Enter your name" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" placeholder="Enter email address" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Phone <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="phone" placeholder="Enter phone" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Role <span class="text-danger">*</span></label>
                            <select id="role" name="role" class="form-control" required>
                                <option value="">Select Role</option>
                                <option value="self">Self</option>
                                <option value="assistant">Assistant</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Link of listing <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="url" placeholder="Enter url of listing" required>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Reason <span class="text-danger">*</span></label>
                            <textarea name="reason" id="reason" class="form-control text-height-100" placeholder="Enter a valid reason" required></textarea>
                        </div>
                    </div>
                </div>
                  <div class="d-grid">
                    <button class="ud-btn btn-thm default-box-shadow2" id="deleteRequestBtn" type="submit">Create Request <i class="fal fa-arrow-right-long"></i></button>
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
  $('#deleteRequestForm').validate({
        submitHandler: function () {
            'use strict';
            ajaxCall($('#deleteRequestForm'), "{{ route('web.del_business_action') }}", $('#deleteRequestBtn'), "{{ route('web.del_business_request') }}", onRequestSuccess);
        }
    });
</script>
@endsection