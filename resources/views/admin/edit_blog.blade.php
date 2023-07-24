@extends('admin.layout.master')

@section('title', 'Edit Blog')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Edit Blog</h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item active">Edit Blog</li>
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

                <form id="editBlogForm">
                    @csrf
                    <input type="hidden" name="id" value="{{ $blog->id }}">
                    <div class="row">
                        <div class="col-12">
                            <div class="prompt"></div>
                        </div>
                        <div class="col-12">
                            <div class="form-group mb-3">
                                <label for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" id="title" class="form-control" name="title" placeholder="Enter title" value="{{ $blog->title }}" required>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="category">Category <span class="text-danger">*</span></label>
                                <input type="text" id="category" class="form-control" name="category" placeholder="Enter category" value="{{ $blog->category }}" required>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="blog_status">Status <span class="text-danger">*</span></label>
                                <select name="status" id="blog_status" class="form-control">
                                    <option value="">Select Status</option>
                                    <option value="1" {{ ($blog->status == 1) ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ ($blog->status == 0) ? 'selected' : '' }}>In-Active</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="image">Image <span class="text-danger">*</span></label>
                                <input type="file" id="image" class="form-control" name="image" accept="image/jpeg, image/png, image/jpg, image/webp">
                                <span class="badge bg-success text-white">{{ $blog->image_name }}</span>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="author">Author <span class="text-danger">*</span></label>
                                <input type="text" id="author" class="form-control" name="author" placeholder="Enter author name" value="{{ $blog->author }}" required>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-6 col-12">
                            <div class="form-group mb-3">
                                <label for="content">Content <span class="text-danger">*</span></label>
                                <textarea name="content" id="content" name="content" rows="5" placeholder="Enter blog content" class="form-control">{{ $blog->content }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="submit" id="editBlogBtn" class="btn btn-primary">Edit Lisiting</button>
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
<script>
    $('#editBlogForm').validate({
        submitHandler: function () {
            'use strict';
            ajaxCall($('#editBlogForm'), "{{ route('admin.edit_blog_action') }}", $('#editBlogBtn'), "{{ route('admin.blogs') }}", onRequestSuccess);
        }
    });
</script>
@endsection