@extends('admin.layout.master')

@section('title', 'Upload Images')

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
                <h4 class="mb-sm-0 font-size-18">Upload Images</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                        <li class="breadcrumb-item active">Upload Images</li>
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
                        <h4 class="card-title">Uploads</h4>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('admin.upload_bulk_images') }}"
                                class="btn btn-primary btn-rounded waves-effect waves-light mb-2"><i
                                    class="mdi mdi-plus me-1"></i> Upload Images</a>
                            <button type="button"
                                class="btn btn-danger btn-rounded waves-effect waves-light mb-2" data-bs-toggle="modal" data-bs-target="#deleteListingsModal"><i
                                    class="mdi mdi-delete me-1"></i> Delete Images</a>
                        </div>
                    </div>

                    <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>No of files</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($uploads as $upload)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    @php
                                        $files = json_decode($upload->images, true);
                                    @endphp
                                    <td>{{ count($files).' files' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($upload->updated_at)->format('d-F-Y h:ia'); }}</td>
                                    <td>
                                        <a href="{{ route('admin.download_images_csv', $upload->id) }}" target="_blank" title="Download CSV" class="text-success font-size-20">
                                            <i class="mdi mdi-cloud-download-outline"></i>
                                        </a>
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
<div id="deleteListingsModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Delete Images (.csv)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delImagesForm">
                @csrf
                <div class="modal-body">
                    <div class="prompt"></div>
                    <div class="mt-0">
                        <input class="form-control" type="file" id="formFile" name="file" accept=".csv" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="delImagesFormBtn" class="btn btn-danger">Save changes</button>
                </div>
            </form>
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
    $('#delImagesForm').validate({
        submitHandler: function () {
            'use strict';
            ajaxCall($('#delImagesForm'), "{{ route('admin.delete_images_action') }}", $('#delImagesFormBtn'), "{{ route('admin.upload_images') }}", onRequestSuccess);
        }
    });
</script>
@endsection


