@extends('admin.layout.master')

@section('title', 'Messages')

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
                <h4 class="mb-sm-0 font-size-18">Messsages</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                        <li class="breadcrumb-item active">Messages</li>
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
                        <h4 class="card-title">Messages</h4>
                    </div>

                    <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($messages as $message)
                                <tr>
                                    <td><span class="text-body fw-bold">{{ $loop->index + 1 }}</span></td>
                                    <td>{{ $message->name }}</td>
                                    <td>
                                        {{ $message->email }}
                                    </td>
                                    <td>
                                        {{ \Str::limit($message->message,20) }}
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($message->created_at)->format('j F Y - g:ia') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="javascript:void(0)" data-id="{{ $message->id }}" class="text-success view-msg-btn"><i
                                                    class="mdi mdi-eye font-size-20"></i></a>
                                            <a href="javascript:void(0)" class="text-danger deleteMessageBtn" data-id="{{ $message->id }}"><i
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
<div id="deleteMessageModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deleteMessageForm">
                @csrf
                <div class="modal-body">
                    <div class="prompt"></div>
                    <input type="hidden" id="delMessageInput" name="message_id">
                    <p class="mb-0">Are you sure you wan't to delete?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="delMessageBtn" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

{{-- view blog modal --}}
<div class="modal fade" id="viewMsgModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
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
                                    <th>Name</th>
                                    <td id="name"></td>
                                    <th>Email</th>
                                    <td id="email"></td>
                                </tr>
                                <tr>
                                    <th>Phone</th>
                                    <td id="phone"></td>
                                    <th>Time</th>
                                    <td id="date"></td>
                                </tr>
                                <tr>
                                    <th>Reason</th>
                                    <td id="reason"></td>
                                    <th>Listing URL</th>
                                    <td id="listing_url"></td>
                                </tr>
                                <tr>
                                    <th>Message</th>
                                    <td colspan="3" id="message"></td>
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
        var viewMsgModal = new bootstrap.Modal(document.getElementById('viewMsgModal'));
        var delMessageModal = new bootstrap.Modal(document.getElementById('deleteMessageModal'));
        $('.view-msg-btn').on('click',function(){
            var msgId = $(this).attr('data-id');
            $.ajax({
                type: "POST",
                url: "{{ route('admin.single_message_view') }}",
                dataType: 'json',
                data: {
                    '_token' : "{{ csrf_token() }}",
                    'id' : msgId
                },
                success: function(res) {
                    if(res.success == true){
                        viewMsgModal.show();
                        $('#name').text(res.data.name);
                        $('#email').text(res.data.email);
                        $('#message').text(res.data.message);
                        $('#date').text(res.data.message_created_at);
                        $('#phone').text(res.data.phone);
                        $('#reason').text(res.data.reason);
                        $('#listing_url').text(res.data.listing_url);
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

        $('.deleteMessageBtn').on('click',function(){
            $('#delMessageInput').val($(this).attr('data-id'));
            delMessageModal.show();
        });

        $('#deleteMessageForm').validate({
        submitHandler: function () {
            'use strict';
            ajaxCall($('#deleteMessageForm'), "{{ route('admin.delete_message') }}", $('#delMessageBtn'), "{{ route('admin.messages') }}", onRequestSuccess);
        }
    });
    </script>
@endsection
