@extends('admin.layout.master')

@section('title', 'Edit Listings')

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
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Edit Listing Requests</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Requests</a></li>
                        <li class="breadcrumb-item active">Edit Listings</li>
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
                        <h4 class="card-title">Requests</h4>
                    </div>

                    <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Url</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($requests as $request)
                                <tr>
                                    <td><span class="text-body fw-bold">{{ $loop->index + 1 }}</span></td>
                                    <td>
                                        {{ $request->name }}
                                    </td>
                                    <td>
                                        {{ $request->phone }}
                                    </td>
                                    <td>
                                        <a href="{{ $request->url }}" target="_blank" class="text-decoration-underline">{{ \Str::limit($request->url, 30) }}</a>
                                    </td>
                                    <td>
                                        @if($request->is_deleted == 0)
                                            @if($request->status == 1)
                                                <span class="badge badge-pill badge-soft-success font-size-11">Approved</span>
                                            @elseif(empty($request->get_listing))
                                                <span class="badge badge-pill badge-soft-secondary font-size-11">Deleted</span>
                                            @else
                                                <span class="badge badge-pill badge-soft-danger font-size-11">Pending</span>
                                            @endif
                                        @else   
                                        <span class="badge badge-pill badge-soft-secondary font-size-11">Deleted</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="javascript:void(0)" data-id="{{ $request->id }}" class="text-success view-listing-btn"><i
                                                    class="mdi mdi-eye font-size-20"></i></a>
                                            @if($request->is_deleted == 0)        
                                                @if($request->status == 0)
                                                    @if(!empty($request->get_listing))
                                                    <a href="{{ route('admin.edit_listing',[$request->get_listing->id,$request->id]) }}" target="_blank" title="Perform Edit Request" class="text-primary"><i
                                                                class="mdi mdi-cog font-size-20"></i></a>
                                                    @endif
                                                @endif
                                            @endif
                                            <a href="javascript:void(0)" class="text-danger deleteListingBtn" data-id="{{ $request->id }}"><i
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

{{-- view listing modal --}}
<div class="modal fade" id="viewListingModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myLargeModalLabel">Edit Listing Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row align-items-center">
                    <div class="col-12">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>Email</th>
                                    <td id="email"></td>
                                    <th>Phone</th>
                                    <td id="phone"></td>
                                </tr>
                                <tr>
                                    <th>Url</th>
                                    <td id="url" colspan="3"></td>
                                </tr>
                                <tr>
                                    <th>Data to edit</th>
                                    <td colspan="3" id="description"></td>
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
                url: "{{ route('admin.single_edit_request_view') }}",
                dataType: 'json',
                data: {
                    '_token' : "{{ csrf_token() }}",
                    'id' : listingId
                },
                success: function(res) {
                    if(res.success == true){
                        viewListingModal.show();
                        $('#email').text(res.data.email);
                        $('#phone').text(res.data.phone);
                        $('#url').html(`<a href="${res.data.url}" class="text-decoration-underline">${res.data.url}</a>`);
                        $('#description').text(res.data.description);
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
                ajaxCall($('#deleteListingForm'), "{{ route('admin.delete_edit_listing_request') }}", $('#delListingBtn'), "{{ route('admin.edit_requests') }}", onRequestSuccess);
            }
        });
    </script>
@endsection
