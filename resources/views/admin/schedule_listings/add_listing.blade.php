@extends('admin.layout.master')

@section('title', 'Add Listing to Schedule')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Add Listing to Schedule</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item active">Add Listing</li>
                </ol>
            </div>

        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <div class="d-flex align-items-center justify-content-between flex-box-justify mb-4">
                    <div class="left-content">
                        <h4 class="card-title">Listing Information</h4>
                        <p class="card-title-desc mb-0">Fill all information below</p>
                    </div>
                    <div class="right-content">
                        <a href="{{ route('admin.schedule.listings') }}"
                                class="btn btn-primary btn-rounded waves-effect waves-light mb-2"><i
                                    class="mdi mdi-chevron-left me-1"></i> Back to Listings</a>
                    </div>
                </div>

                <form id="addListingForm">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="prompt"></div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="firstname">Firstname <span class="text-danger">*</span></label>
                                <input type="text" id="firstname" class="form-control" name="firstname" placeholder="Enter firstname" required>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="middlename">Middlename</label>
                                <input type="text" id="middlename" class="form-control" name="middlename" placeholder="Enter middlename">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="lastname">Lastname</label>
                                <input type="text" id="lastname" class="form-control" name="lastname" placeholder="Enter lastname">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="qualification">Qualification <span class="text-danger">*</span></label>
                                <input type="text" id="qualification" class="form-control" name="qualification" placeholder="Enter qualification" required>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="photo">Photo <span class="text-danger">*</span></label>
                                <input type="file" id="photo" class="form-control" name="photo" accept="image/jpeg, image/png, image/jpg, image/webp" required>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="experience">Total Experience <span class="text-danger">*</span></label>
                                <input type="text" id="experience" class="form-control" name="experience" placeholder="Enter total experience" required>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" class="form-control" name="email" placeholder="Enter email address">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="phone">Phone #</label>
                                <input type="text" id="phone" class="form-control" name="phone" placeholder="Enter phone number">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="address">Address <span class="text-danger">*</span></label>
                                <input type="text" id="address" class="form-control" name="address" placeholder="Enter valid address" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="bio">Bio <span class="text-danger">*</span></label>
                                <input type="text" id="bio" class="form-control" name="bio" placeholder="Enter bio information">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="website">Website</label>
                                <input type="text" id="website" class="form-control" name="website" placeholder="Enter website">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="type">Type <span class="text-danger">*</span></label>
                                <select name="type" id="type" class="form-control" required>
                                    <option value="">Select Type</option>
                                    <option value="all">All</option>
                                    <option value="doctor">Doctor</option>
                                    <option value="clinic">Clinic</option>
                                    <option value="hospital">Hospital</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="country">Country <span class="text-danger">*</span></label>
                                <select name="country_id" id="country" class="form-control" onchange="getStates($(this).val())">
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="state">State <span class="text-danger">*</span></label>
                                <select name="state_id" id="state" class="form-control" onchange="getCities($(this).val())">
                                    <option value="">Select State</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="city">City <span class="text-danger">*</span></label>
                                <select name="city_id" id="city" class="form-control">
                                    <option value="">Select City</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="facebook">Facebook</label>
                                <input type="text" id="facebook" class="form-control" name="facebook" placeholder="Enter facebook URL">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="instagram">Instagram</label>
                                <input type="text" id="instagram" class="form-control" name="instagram" placeholder="Enter instagram URL">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="twitter">Twitter</label>
                                <input type="text" id="twitter" class="form-control" name="twitter" placeholder="Enter twitter URL">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="linkedIn">LinkedIn</label>
                                <input type="text" id="linkedIn" class="form-control" name="linkedIn" placeholder="Enter linkedIn URL">
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-12">
                            <div class="form-group mb-3">
                                <label for="maps_location_link">Maps Location Link</label>
                                <input type="text" id="maps_location_link" class="form-control" name="maps_location_link" placeholder="Enter maps location link">
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-12">
                            <div class="form-group mb-3">
                                <label for="google_schema">Google Schema</label>
                                <textarea name="google_schema" id="google_schema" class="form-control" rows="4" placeholder="HTML/XML/JSON"></textarea>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="description">Description <span class="text-danger">*</span></label>
                                <textarea name="description" id="description" name="description" rows="5" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="submit" id="addListingBtn" class="btn btn-primary">Save Lisiting</button>
                        <a href="{{ route('admin.schedule.listings') }}" class="btn btn-secondary waves-effect waves-light">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<!-- end row -->
@endsection

@section('custom-script')
<script src="{{ asset('assets/libs/select2/js/select2.min.js') }}"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.2/classic/ckeditor.js"></script>
<script>
    $('#country').select2();
    var getStateRoute = "{{ route('get_states') }}";
    var getCityRoute = "{{ route('get_cities') }}";
    $('#addListingForm').validate({
        submitHandler: function () {
            'use strict';
            $('#description').val($('.ck-content').html());
            ajaxCall($('#addListingForm'), "{{ route('admin.schedule.add_listing_action') }}", $('#addListingBtn'), "{{ route('admin.schedule.listings') }}", onRequestSuccess);
        }
    });
    ClassicEditor
        .create( document.querySelector( '#description' ) )
        .catch( error => {
            console.error( error );
        } );
</script>
@endsection