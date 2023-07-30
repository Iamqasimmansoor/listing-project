@extends('admin.layout.master')

@section('title', 'Delete Listing Request')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Delete Listing Request</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Requests</a></li>
                    <li class="breadcrumb-item active">Delete Listing Request</li>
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
                        <p class="card-title-desc mb-0">View listing to delete</p>
                    </div>
                    <div class="right-content">
                        <a href="{{ route('admin.delete_requests') }}"
                                class="btn btn-primary btn-rounded waves-effect waves-light mb-2"><i
                                    class="mdi mdi-chevron-left me-1"></i> Back to Requests</a>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-4 col-12 mb-3">
                        <img src="{{ asset($data->photo) }}" alt="image" class="img-fluid">
                    </div>
                    <div class="col-lg-9 col-md-8 col-12 mb-3">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>Fullname</th>
                                    <td>{{ $data->fullname }}</td>
                                    <th>Email</th>
                                    <td>{{ $data->email }}</td>
                                </tr>
                                <tr>
                                    <th>Qualification</th>
                                    <td>{{ $data->qualification }}</td>
                                    <th>Experience</th>
                                    <td>{{ $data->total_experience }}</td>
                                </tr>
                                <tr>
                                    <th>Website</th>
                                    <td>
                                        <a href="{{ $data->website }}" class="text-decoration-underline" target="_blank">{{ $data->website }}</a>
                                    </td>
                                    <th>Phone</th>
                                    <td>{{ $data->phone }}</td>
                                </tr>
                                <tr>
                                    <th>Type</th>
                                    <td>{{ ucwords($data->type) }}</td>
                                    <th>Country</th>
                                    <td>{{ $data->get_country->name }}</td>
                                </tr>
                                <tr>
                                    <th>State</th>
                                    <td>{{ $data->get_state->name }}</td>
                                    <th>City</th>
                                    <td>{{ $data->get_city->name }}</td>
                                </tr>
                                <tr>
                                    <th>Bio</th>
                                    <td colspan="3">{{ $data->bio }}</td>
                                </tr>
                                <tr>
                                    <th>Description</th>
                                    <td colspan="3">{{ $data->description }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-12 text-right">
                        <div class="d-flex align-items-center justify-content-end gap-1">
                            <a href="{{ route('admin.delete_requests') }}" class="btn btn-secondary">Back</a>
                            <a href="javascript:void(0)" id="del_listing_btn" data-bs-target="#deleteListingModal" data-bs-toggle="modal" data-id="{{ $data->id }}" class="btn btn-danger">Delete</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end row -->
@endsection

@section('modals')
<div id="deleteListingModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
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
                    <input type="hidden" name="request_id" value="{{ $requestId }}">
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
@endsection

@section('custom-script')
<script>
    $('#del_listing_btn').on('click',function(){
        $('#delListingInput').val($(this).attr('data-id'));
    }); 
    $('#deleteListingForm').validate({
        submitHandler: function () {
            'use strict';
            ajaxCall($('#deleteListingForm'), "{{ route('admin.delete_request_listing_request_action') }}", $('#delListingBtn'), "{{ route('admin.delete_requests') }}", onRequestSuccess);
        }
    });
</script>
@endsection