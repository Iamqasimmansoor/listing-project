@extends('admin.layout.master')

@section('title', 'Upload Bulk Images')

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

                <div class="d-flex align-items-center justify-content-between flex-box-justify mb-4">
                    <div class="left-content">
                        <h4 class="card-title">Upload Bulk Images</h4>
                        <p class="card-title-desc mb-0">Select images to upload</p>
                    </div>
                    <div class="right-content">
                        <a href="{{ route('admin.upload_images') }}"
                                class="btn btn-primary btn-rounded waves-effect waves-light mb-2"><i
                                    class="mdi mdi-chevron-left me-1"></i> Back to uploads</a>
                    </div>
                </div>

                <form id="uploadImagesForm">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="prompt"></div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="images">Images <span class="text-danger">*</span></label>
                                <input type="file" id="images" class="form-control" name="images[]" accept="image/jpeg, image/png, image/jpg, image/webp" required multiple>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="submit" id="uploadImagesBtn" class="btn btn-primary">Upload</button>
                        <a href="{{ route('admin.upload_images') }}" class="btn btn-secondary waves-effect waves-light">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<!-- end row -->
@endsection

@section('custom-script')
<script>
    $('#uploadImagesForm').validate({
        submitHandler: function () {
            'use strict';
            ajaxCall($('#uploadImagesForm'), "{{ route('admin.upload_images_action') }}", $('#uploadImagesBtn'), "{{ route('admin.upload_images') }}", onRequestSuccess);
        }
    });
</script>
@endsection