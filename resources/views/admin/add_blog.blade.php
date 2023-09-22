@extends('admin.layout.master')

@section('title', 'Add Blog')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Add Blog</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item active">Add Blog</li>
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
                        <h4 class="card-title">Blog Information</h4>
                        <p class="card-title-desc mb-0">Fill all information below</p>
                    </div>
                    <div class="right-content">
                        <a href="{{ route('admin.blogs') }}"
                                class="btn btn-primary btn-rounded waves-effect waves-light mb-2"><i
                                    class="mdi mdi-chevron-left me-1"></i> Back to Blogs</a>
                    </div>
                </div>

                <form id="addBlogForm">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="prompt"></div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" id="title" class="form-control" name="title" placeholder="Enter title" required>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="category">Category <span class="text-danger">*</span></label>
                                <select name="category" id="category" class="form-control" required>
                                    <option value="">Select Category</option>
                                    <option value="Symptoms">Symptoms</option>
                                    <option value="Diagnosis">Diagnosis</option>
                                    <option value="Prevention">Prevention</option>
                                    <option value="Treatment">Treatment</option>
                                    <option value="Diet">Diet</option>
                                    <option value="Remedies">Remedies</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="image">Image <span class="text-danger">*</span></label>
                                <input type="file" id="image" class="form-control" name="image" accept="image/jpeg, image/png, image/jpg, image/webp" required>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="author">Author <span class="text-danger">*</span></label>
                                <select name="author" id="author" class="form-control" required>
                                    <option value="">Select Author</option>
                                    <option value="John Doe">John Doe</option>
                                    <option value="Neal Mathews">Neal Mathews</option>
                                    <option value="Andrew Tait">Andrew Tait</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="content">Content <span class="text-danger">*</span></label>
                                <textarea id="content" name="content" rows="5" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="meta_title">Meta Title <span class="text-danger">*</span></label>
                                <input type="text" id="meta_title" class="form-control" name="meta_title" placeholder="Enter meta title" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="meta_description">Meta Description <span class="text-danger">*</span></label>
                                <textarea id="meta_description" name="meta_description" rows="5" placeholder="Enter meta description" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="meta_keywords">Meta Keywords <span class="text-danger">*</span></label>
                                <textarea id="meta_keywords" name="meta_keywords" rows="10" placeholder="Enter meta keywords" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="submit" id="addBlogBtn" class="btn btn-primary">Save Blog</button>
                        <a href="{{ route('admin.blogs') }}" class="btn btn-secondary waves-effect waves-light">Cancel</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<!-- end row -->
@endsection

@section('custom-script')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.2/classic/ckeditor.js"></script>
<script>
    $('#addBlogForm').validate({
        submitHandler: function () {
            'use strict';
            $('#content').val($('.ck-content').html());
            ajaxCall($('#addBlogForm'), "{{ route('admin.add_blog_action') }}", $('#addBlogBtn'), "{{ route('admin.blogs') }}", onRequestSuccess);
        }
    });
    ClassicEditor
        .create( document.querySelector( '#content' ) )
        .catch( error => {
            console.error( error );
        } );
</script>
@endsection