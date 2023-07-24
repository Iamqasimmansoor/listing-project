@extends('admin.layout.master')

@section('title', 'Blogs')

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
                <h4 class="mb-sm-0 font-size-18">Blogs</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                        <li class="breadcrumb-item active">Blogs</li>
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
                        <h4 class="card-title">Blogs</h4>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('admin.add_blog') }}"
                                class="btn btn-primary btn-rounded waves-effect waves-light mb-2"><i
                                    class="mdi mdi-plus me-1"></i> Add Blog</a>
                        </div>
                    </div>

                    <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Author</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($blogs as $blog)
                                <tr>
                                    <td><span class="text-body fw-bold">{{ $loop->index + 1 }}</span></td>
                                    <td title="{{ $blog->title }}">{{ \Str::limit($blog->title, 30) }}</td>
                                    <td>
                                        {{ $blog->category }}
                                    </td>
                                    <td>
                                        {{ $blog->author }}
                                    </td>
                                    <td>
                                        <a href="{{ asset($blog->image) }}" target="_blank" class="text-decoration-underline">{{ $blog->image_name }}</a>
                                    </td>
                                    <td>
                                        @if($blog->status == 1)
                                            <span class="badge badge-pill badge-soft-success font-size-11">Active</span>
                                        @else
                                            <span class="badge badge-pill badge-soft-danger font-size-11">In-Active</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="javascript:void(0)" data-id="{{ $blog->id }}" class="text-success view-blog-btn"><i
                                                    class="mdi mdi-eye font-size-20"></i></a>
                                            <a href="{{ route('admin.edit_blog',$blog->id) }}" class="text-primary"><i
                                                    class="mdi mdi-pencil font-size-20"></i></a>
                                            <a href="javascript:void(0)" class="text-danger deleteBlogBtn" data-id="{{ $blog->id }}"><i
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

{{-- delete blog modal --}}
<div id="deleteBlogModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deleteBlogForm">
                @csrf
                <div class="modal-body">
                    <div class="prompt"></div>
                    <input type="hidden" id="delBlogInput" name="blog_id">
                    <p class="mb-0">Are you sure you wan't to delete?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="delBlogBtn" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

{{-- view blog modal --}}
<div class="modal fade" id="viewBlogModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myLargeModalLabel">Blog Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row align-items-center">
                    <div class="col-12">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th>Title</th>
                                    <td id="title"></td>
                                    <th>Category</th>
                                    <td id="category"></td>
                                </tr>
                                <tr>
                                    <th>Author</th>
                                    <td id="author"></td>
                                    <th>Created</th>
                                    <td id="created_at"></td>
                                </tr>
                                <tr>
                                    <th>Content</th>
                                    <td colspan="4" id="content"></td>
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
        var viewBlogModal = new bootstrap.Modal(document.getElementById('viewBlogModal'));
        var delBlogModal = new bootstrap.Modal(document.getElementById('deleteBlogModal'));
        $('.view-blog-btn').on('click',function(){
            var blogId = $(this).attr('data-id');
            $.ajax({
                type: "POST",
                url: "{{ route('admin.single_blog_view') }}",
                dataType: 'json',
                data: {
                    '_token' : "{{ csrf_token() }}",
                    'id' : blogId
                },
                success: function(res) {
                    if(res.success == true){
                        viewBlogModal.show();
                        $('#title').text(res.data.title);
                        $('#category').text(res.data.category);
                        $('#author').text(res.data.author);
                        $('#content').text(res.data.content);
                        $('#created_at').text(res.data.blog_created_at);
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

        $('.deleteBlogBtn').on('click',function(){
            $('#delBlogInput').val($(this).attr('data-id'));
            delBlogModal.show();
        });

        $('#deleteBlogForm').validate({
        submitHandler: function () {
            'use strict';
            ajaxCall($('#deleteBlogForm'), "{{ route('admin.delete_blog_action') }}", $('#delBlogBtn'), "{{ route('admin.blogs') }}", onRequestSuccess);
        }
    });
    </script>
@endsection
