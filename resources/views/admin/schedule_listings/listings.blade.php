@extends('admin.layout.master')

@section('title', 'Schedule Listings')

@section('custom-style')
    <!-- DataTables -->
    <link href="{{ asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
    <!-- Responsive datatable examples -->
    <link href="{{ asset('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}" rel="stylesheet"
        type="text/css" />
@endsection

@section('content')
    @php
        $scedule_listings_upload_time = 'N/A';
        $execute_records = 10;
        if(!empty($execute_queue_records)){
            $execute_records = (integer)$execute_queue_records->value;
        }
        if($listings->count() > 0){
            $scedule_listings_chunks = $listings->count() / $execute_records;
            $current_date_time = \Carbon\Carbon::now();
            if($scedule_listings_chunks > 1){
                $scedule_listings_chunks = floor($scedule_listings_chunks);
                $scedule_listings_upload_time = $current_date_time->addDays($scedule_listings_chunks);
            }else{
                $scedule_listings_upload_time = $current_date_time;
            }
        }
    @endphp
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Schedule Listings</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                        <li class="breadcrumb-item active">Schedule Listings</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h4 class="card-title">Schedule Listings</h4>
                            <p class="mb-0">Listings will be live till : <strong>{{ ($scedule_listings_upload_time != 'N/A') ? $scedule_listings_upload_time->format('d M, Y').' - 11:59 PM' : $scedule_listings_upload_time }}</strong></p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('admin.schedule.add_listing') }}"
                                class="btn btn-primary btn-rounded waves-effect waves-light mb-2"><i
                                    class="mdi mdi-plus me-1"></i> Add Listing</a>
                            <a href="javascript:void(0)" class="btn btn-dark btn-rounded waves-effect waves-light mb-2"
                                data-bs-toggle="modal" data-bs-target="#importListingsModal"><i
                                    class="mdi mdi-application-import me-1"></i> Import</a>
                            <a href="javascript:void(0)" class="btn btn-secondary btn-rounded waves-effect waves-light mb-2"
                                data-bs-toggle="modal" data-bs-target="#settingsModal"><i
                                    class="mdi mdi-cog"></i></a>
                        </div>
                    </div>

                    <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Photo</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($listings as $listing)
                                <tr>
                                    <td><span class="text-body fw-bold">{{ $loop->index + 1 }}</span></td>
                                    <td>{{ $listing->fullname }}</td>
                                    <td>
                                        {{ (!empty($listing->email)) ? $listing->email : 'N/A' }}
                                    </td>
                                    <td>
                                        {{ (!empty($listing->phone)) ? $listing->phone : 'N/A' }}
                                    </td>
                                    <td>
                                        <a href="{{ asset($listing->photo) }}" target="_blank" class="text-decoration-underline">{{ Str::limit($listing->photo_name, 15) }}</a>
                                    </td>
                                    <td>
                                        @if($listing->status == 1)
                                            <span class="badge badge-pill badge-soft-success font-size-11">Active</span>
                                        @else
                                            <span class="badge badge-pill badge-soft-danger font-size-11">In-Active</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="javascript:void(0)" data-id="{{ $listing->id }}" class="text-success view-listing-btn"><i
                                                    class="mdi mdi-eye font-size-20"></i></a>
                                            <a href="{{ route('admin.schedule.edit_listing',$listing->id) }}" class="text-primary"><i
                                                    class="mdi mdi-pencil font-size-20"></i></a>
                                            <a href="javascript:void(0)" class="text-danger deleteListingBtn" data-id="{{ $listing->id }}"><i
                                                    class="mdi mdi-delete font-size-20"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach       
                        </tbody>
                    </table>

                </div>
            </div>
        </div> <!-- end col -->
    </div> <!-- end row -->
@endsection

@section('modals')
{{-- import listing modal --}}
<div id="importListingsModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Import Lisiting (.csv)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="importListingForm">
                @csrf
                <div class="modal-body">
                    <div class="prompt"></div>
                    <div class="mt-0">
                        <input class="form-control" type="file" id="formFile" name="file" accept=".csv" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="importListingBtn" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

{{-- delete listing modal --}}
<div id="deleteListingsModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deleteListingForm">
                @csrf
                <div class="modal-body">
                    <div class="prompt"></div>
                    <input type="hidden" id="delListingInput" name="listing_id">
                    <p class="mb-0">Are you sure you wan't to delete?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="delListingBtn" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

{{-- settings modal --}}
<div id="settingsModal" class="modal fade" tabindex="-1" aria-labelledby="settingsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="settingsModalLabel">Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="execRecordsForm">
                @csrf
                <div class="modal-body">
                    <div class="prompt"></div>
                    <div class="mt-0">
                        <label for="execRecords">Records to be add in listings from queue</label>
                        <input class="form-control" type="text" id="execRecords" name="exec_records" value="{{ $execute_queue_records->value }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="execRecordsFormBtn" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

{{-- view listing modal --}}
<div class="modal fade" id="viewListingModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myLargeModalLabel">Listing Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row align-items-center">
                    <div class="col-12">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>Fullname</th>
                                    <td id="fullname"></td>
                                    <th>Qualification</th>
                                    <td id="qualification"></td>
                                    <th>Experience</th>
                                    <td id="experience"></td>
                                </tr>
                                <tr>
                                    <th>Type</th>
                                    <td id="type"></td>
                                    <th>Email</th>
                                    <td id="email"></td>
                                    <th>Phone</th>
                                    <td id="phone"></td>
                                </tr>
                                <tr>
                                    <th>Country</th>
                                    <td id="country_name"></td>
                                    <th>State</th>
                                    <td id="state_name"></td>
                                    <th>City</th>
                                    <td id="city_name"></td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td colspan="5" id="address"></td>
                                </tr>
                                <tr>
                                    <th>Website</th>
                                    <td colspan="5" id="website"></td>
                                </tr>
                                <tr>
                                    <th>Facebook URL</th>
                                    <td id="facebook" colspan="5"></td>
                                </tr>
                                <tr>
                                    <th>Instagram URL</th>
                                    <td id="instagram" colspan="5"></td>
                                </tr>
                                <tr>
                                    <th>Twitter URL</th>
                                    <td id="twitter" colspan="5"></td>
                                </tr>
                                <tr>
                                    <th>LinkedIn URL</th>
                                    <td id="linkedIn" colspan="5"></td>
                                </tr>
                                <tr>
                                    <th>Bio</th>
                                    <td colspan="5" id="bio"></td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td colspan="5" id="description"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

@endsection

@section('custom-script')
    <!-- Required datatable js -->
    <script src="{{ asset('assets/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <!-- Responsive examples -->
    <script src="{{ asset('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <!-- Datatable init js -->
    <script src="{{ asset('assets/js/pages/datatables.init.js') }}"></script>
    <script>
        var viewListingModal = new bootstrap.Modal(document.getElementById('viewListingModal'));
        var delListingModal = new bootstrap.Modal(document.getElementById('deleteListingsModal'));
        $('.view-listing-btn').on('click',function(){
            var listingId = $(this).attr('data-id');
            $.ajax({
                type: "POST",
                url: "{{ route('admin.schedule.single_listing_view') }}",
                dataType: 'json',
                data: {
                    '_token' : "{{ csrf_token() }}",
                    'id' : listingId
                },
                success: function(res) {
                    if(res.success == true){
                        viewListingModal.show();
                        $('#fullname').text(res.data.fullname);
                        $('#qualification').text(res.data.qualification);
                        $('#experience').text(res.data.total_experience);
                        $('#type').text(res.data.type);
                        $('#email').text(res.data.email);
                        $('#phone').text(res.data.phone);
                        $('#country_name').text(res.data.country_name);
                        $('#state_name').text(res.data.state_name);
                        $('#city_name').text(res.data.city_name);
                        $('#address').text(res.data.address);
                        $('#bio').text(res.data.bio);
                        
                        if(res.data.website == 'N/A'){
                            $('#website').text(res.data.website);
                        }else{
                            $('#website').html(`<a href="${res.data.website}" target="_blank" class="text-decoration-underline">${res.data.website}</a>`);
                        }

                        if(res.data.facebook == 'N/A'){
                            $('#facebook').text(res.data.facebook);
                        }else{
                            $('#facebook').html(`<a href="${res.data.facebook}" target="_blank" class="text-decoration-underline facebook-link">${res.data.facebook}</a>`);
                        }

                        if(res.data.instagram == 'N/A'){
                            $('#instagram').text(res.data.instagram);
                        }else{
                            $('#instagram').html(`<a href="${res.data.instagram}" target="_blank" class="text-decoration-underline instagram-link">${res.data.instagram}</a>`);
                        }

                        if(res.data.twitter == 'N/A'){
                            $('#twitter').text(res.data.twitter);
                        }else{
                            $('#twitter').html(`<a href="${res.data.twitter}" target="_blank" class="text-decoration-underline twitter-link">${res.data.twitter}</a>`);
                        }

                        if(res.data.linkedIn == 'N/A'){
                            $('#linkedIn').text(res.data.linkedIn);
                        }else{
                            $('#linkedIn').html(`<a href="${res.data.linkedIn}" target="_blank" class="text-decoration-underline linkedIn-link">${res.data.linkedIn}</a>`);
                        }

                        $('#description').html(res.data.description);
                        setTimeout(() => {
                            $('.loading-bar').css('transition', 'none');
                            $('.loading-bar').css('width', 0);
                        }, 500);
                    }
                },
                error: function(e) {},
                xhr: function() {
                    var xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = 100 * (evt.loaded / evt.total);
                            //Do something with upload progress here
                            postUploadProgress(percentComplete.toFixed(2))
                        }
                    }, false);

                    xhr.addEventListener("progress", function(evt) {
                        if (evt.lengthComputable) {
                            var percentComplete = 100 * (evt.loaded / evt.total);
                            //Do something with download progress
                            postUploadProgress(percentComplete.toFixed(2))

                        }
                    }, false);

                    return xhr;
                }
            });
        });

        $('.deleteListingBtn').on('click',function(){
            $('#delListingInput').val($(this).attr('data-id'));
            delListingModal.show();
        });

        $('#deleteListingForm').validate({
            submitHandler: function () {
                'use strict';
                ajaxCall($('#deleteListingForm'), "{{ route('admin.schedule.delete_listing_action') }}", $('#delListingBtn'), "{{ route('admin.schedule.listings') }}", onRequestSuccess);
            }
        });

        $('#execRecordsForm').validate({
            submitHandler: function () {
                'use strict';
                ajaxCall($('#execRecordsForm'), "{{ route('admin.schedule.change_settings') }}", $('#execRecordsFormBtn'), "{{ route('admin.schedule.listings') }}", onRequestSuccess);
            }
        });

        $('#importListingForm').validate({
            submitHandler: function () {
                'use strict';
                ajaxCall($('#importListingForm'), "{{ route('admin.schedule.import_listing') }}", $('#importListingBtn'), "{{ route('admin.schedule.listings') }}", onRequestSuccess);
            }
        });
    </script>
@endsection
