@extends('web.layout.master')

@section('title', (!empty($seo_fields->meta_title) ? $seo_fields->meta_title : 'Kidney Stones Treatment - Edit Business Request'))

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
            <h2 class="title">Edit Business Request</h2>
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
            <form id="editRequestForm">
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
                            <div class="fieldEditBox">
                                <label class="form-label fw500 dark-color mb-0">What needs to be edited? <span class="text-danger">*</span></label>
                                <p class="mb-3 small">(Note: If you want to edit photo please enter a valid url)</p>
                                <div class="row align-items-center">
                                    <div class="col-5 mb25">
                                        <select name="fields[]" class="form-control" required>
                                            <option value="">Select Field</option>
                                            <option value="firstname">Firstname</option>
                                            <option value="middlename">Middlename</option>
                                            <option value="lastname">Lastname</option>
                                            <option value="qualification">Qualification</option>
                                            <option value="photo">Photo</option>
                                            <option value="total_experience">Total Experience</option>
                                            <option value="email">Email Address</option>
                                            <option value="phone">Phone</option>
                                            <option value="address">Address</option>
                                            <option value="bio">Bio</option>
                                            <option value="website">Website</option>
                                            <option value="facebook">Facebook</option>
                                            <option value="instagram">Instagram</option>
                                            <option value="twitter">Twitter</option>
                                            <option value="linkedIn">LinkedIn</option>
                                            <option value="maps_location_link">Maps location link</option>
                                            <option value="type">Type</option>
                                            <option value="description">Description</option>
                                        </select>
                                    </div>
                                    <div class="col-5 mb25">
                                        <input type="text" class="form-control" name="values[]" placeholder="Enter field value" required>
                                    </div>
                                    <div class="col-2 mb25">
                                        <button type="button" class="btn btn-danger text-white" onclick="delField($(this))"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-success text-white" onclick="addField()"><i class="fas fa-plus"></i></button>
                        </div>    
                    </div>
                </div>
                  <div class="d-grid">
                    <button class="ud-btn btn-thm default-box-shadow2" type="submit" id="editRequestBtn">Create Request <i class="fal fa-arrow-right-long"></i></button>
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
    function addField(){
        $('.fieldEditBox').append(`<div class="row align-items-center">
                                <div class="col-5 mb25">
                                    <select name="fields[]" class="form-control" required>
                                        <option value="">Select Field</option>
                                        <option value="firstname">Firstname</option>
                                        <option value="middlename">Middlename</option>
                                        <option value="lastname">Lastname</option>
                                        <option value="qualification">Qualification</option>
                                        <option value="photo">Photo</option>
                                        <option value="total_experience">Total Experience</option>
                                        <option value="email">Email Address</option>
                                        <option value="phone">Phone</option>
                                        <option value="address">Address</option>
                                        <option value="bio">Bio</option>
                                        <option value="website">Website</option>
                                        <option value="facebook">Facebook</option>
                                        <option value="instagram">Instagram</option>
                                        <option value="twitter">Twitter</option>
                                        <option value="linkedIn">LinkedIn</option>
                                        <option value="maps_location_link">Maps location link</option>
                                        <option value="type">Type</option>
                                        <option value="description">Description</option>
                                    </select>
                                </div>
                                <div class="col-5 mb25">
                                    <input type="text" class="form-control" name="values[]" placeholder="Enter field value" required>
                                </div>
                                <div class="col-2 mb25">
                                    <button type="button" class="btn btn-danger text-white" onclick="delField($(this))"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>`);
    }

    function delField(field){
        field.parent().parent().remove();
    }
    $('#editRequestForm').validate({
        submitHandler: function () {
            'use strict';
            ajaxCall($('#editRequestForm'), "{{ route('web.edit_business_action') }}", $('#editRequestBtn'), "{{ route('web.edit_business_request') }}", onRequestSuccess);
        }
    });
</script>
@endsection