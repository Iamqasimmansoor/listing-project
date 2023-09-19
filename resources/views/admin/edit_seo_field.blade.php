@extends('admin.layout.master')

@section('title', 'Edit Seo Field')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Edit Seo Field</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item">Edit Seo Field</li>
                    <li class="breadcrumb-item active">{{ ucwords($seo_field->page_title) }}</li>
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
                        <h4 class="card-title">{{ ucwords($seo_field->page_title) }} seo fields information</h4>
                        <p class="card-title-desc mb-0">Fill all information below</p>
                    </div>
                    <div class="right-content">
                        <a href="{{ route('admin.seo_fields') }}"
                                class="btn btn-primary btn-rounded waves-effect waves-light mb-2"><i
                                    class="mdi mdi-chevron-left me-1"></i> Back to Fields</a>
                    </div>
                </div>

                <form id="editSeoFieldForm">
                    @csrf
                    <input type="hidden" name="id" value="{{ $seo_field->id }}">
                    <div class="row">
                        <div class="col-12">
                            <div class="prompt"></div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="meta_title">Meta Title <span class="text-danger">*</span></label>
                                <input type="text" id="meta_title" class="form-control" name="meta_title" placeholder="Enter meta title" value="{{ $seo_field->meta_title }}" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="meta_description">Meta Description <span class="text-danger">*</span></label>
                                <textarea id="meta_description" name="meta_description" rows="5" placeholder="Enter meta description" class="form-control" required>{{ $seo_field->meta_description }}</textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="meta_keywords">Meta Keywords <span class="text-danger">*</span></label>
                                <textarea id="meta_keywords" name="meta_keywords" rows="5" placeholder="Enter meta keywords" class="form-control" required>{{ $seo_field->meta_keywords }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="submit" id="editSeoFieldFormBtn" class="btn btn-primary">Edit Fields</button>
                        <a href="{{ route('admin.seo_fields') }}" class="btn btn-secondary waves-effect waves-light">Cancel</a>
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
    $('#editSeoFieldForm').validate({
        submitHandler: function () {
            'use strict';
            ajaxCall($('#editSeoFieldForm'), "{{ route('admin.edit_seo_field_action') }}", $('#editSeoFieldFormBtn'), "{{ route('admin.seo_fields') }}", onRequestSuccess);
        }
    });
</script>
@endsection