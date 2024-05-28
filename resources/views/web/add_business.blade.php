@extends('web.layout.master')

@section('title', (!empty($seo_fields->meta_title) ? $seo_fields->meta_title : 'Kidney Stones Treatment - Add Business Request'))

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
            <h2 class="title">Add Business Request</h2>
            <p class="paragraph">Submit all the required information of your business.</p>
          </div>
        </div>
      </div>
      <div class="row wow fadeInRight" data-wow-delay="300ms">
        <div class="col-xl-10 mx-auto">
          <div class="log-reg-form search-modal form-style1 bgc-white p50 p30-sm default-box-shadow1 bdrs12 form-box-shadow">
            <div class="mb30">
              <h4>Let's create your business listing!</h4>
            </div>
            <form id="addRequestForm">
                @csrf
                <div class="row">
                    <div class="col-12">
                        <div class="prompt"></div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Firstname <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="firstname" placeholder="Enter firstname" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Middlename</label>
                            <input type="text" class="form-control" name="middlename" placeholder="Enter middlename">
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Lastname <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="lastname" placeholder="Enter lastname" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Qualification <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="qualification" placeholder="Enter qualification" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Photo <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" name="photo" placeholder="Select business photo" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Total Experience <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="experience" placeholder="Enter total experience" required>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Email Address</label>
                            <input type="email" class="form-control" name="email" placeholder="Enter email address">
                            <p class="small mb-2">(Enter the email address you want to show on your profile)</span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Phone</label>
                            <input type="text" class="form-control" name="phone" placeholder="Enter phone">
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Website</label>
                            <input type="text" class="form-control" name="website" placeholder="Enter website url">
                            <span class="small d-block">Please enter full url e.g (https://kidneystonestretment.com)</span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Type <span class="text-danger">*</span></label>
                            <select id="type" name="type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="doctor">Doctor</option>
                                <option value="clinic">Clinic</option>
                                <option value="hospital">Hospital</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Facebook</label>
                            <input type="text" class="form-control" name="facebook" placeholder="Enter facebook url">
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Instagram</label>
                            <input type="text" class="form-control" name="instagram" placeholder="Enter instagram url">
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Twitter</label>
                            <input type="text" class="form-control" name="twitter" placeholder="Enter twitter url">
                        </div>
                    </div>
                    <div class="col-lg-6 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">LinkedIn</label>
                            <input type="text" class="form-control" name="linkedIn" placeholder="Enter linkedIn url">
                        </div>
                    </div>
                    <div class="col-lg-4 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Country <span class="text-danger">*</span></label>
                            <select id="country" name="country_id" class="form-control" onchange="getStates($(this).val())" required>
                                <option value="">Select Country</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">State <span class="text-danger">*</span></label>
                            <select id="state" name="state_id" class="form-control" onchange="getCities($(this).val())" required>
                                <option value="">Select State</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-4 col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">City <span class="text-danger">*</span></label>
                            <select id="city" name="city_id" class="form-control" required>
                                <option value="">Select City</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Maps location link</label>
                            <input type="text" class="form-control" name="maps_location_link" placeholder="Enter maps location link">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Address <span class="text-danger">*</span></label>
                            <textarea name="address" id="address" class="form-control text-height-100" required placeholder="Enter a valid current address"></textarea>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Bio <span class="text-danger">*</span></label>
                            <textarea name="bio" id="bio" class="form-control text-height-100" required placeholder="Enter bio information of the business"></textarea>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mb25">
                            <label class="form-label fw500 dark-color">Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" class="form-control text-height-100" required></textarea>
                        </div>
                    </div>
                </div>
                  <div class="d-grid">
                    <button class="ud-btn btn-thm default-box-shadow2" id="addRequestBtn" type="submit">Create Request <i class="fal fa-arrow-right-long"></i></button>
                  </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('custom-script')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.2/classic/ckeditor.js"></script>
<script>
    $('#country').select2();
    var getStateRoute = "{{ route('get_states') }}";
    var getCityRoute = "{{ route('get_cities') }}";
    $('#addRequestForm').validate({
        submitHandler: function () {
            'use strict';
            $('#description').val($('.ck-content').html());
            ajaxCall($('#addRequestForm'), "{{ route('web.add_business_action') }}", $('#addRequestBtn'), "{{ route('web.add_business_request') }}", onRequestSuccess);
        }
    });
    ClassicEditor
        .create( document.querySelector( '#description' ) )
        .catch( error => {
            console.error( error );
        } );
</script>
@endsection