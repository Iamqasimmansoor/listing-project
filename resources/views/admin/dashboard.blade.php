@extends('admin.layout.master')

@section('title','Dashboard')

@section('content')
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Dashboard</h4>

                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <!-- end page title -->
    <div class="row">
        <div class="col-md-4">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Listings</p>
                            <h4 class="mb-0">0</h4>
                        </div>

                        <div class="flex-shrink-0 align-self-center">
                            <div class="mini-stat-icon avatar-sm rounded-circle bg-primary bg-theme-dark">
                                <span class="avatar-title">
                                    <i class="bx bx-copy-alt font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Blogs</p>
                            <h4 class="mb-0">0</h4>
                        </div>

                        <div class="flex-shrink-0 align-self-center ">
                            <div class="avatar-sm rounded-circle bg-primary mini-stat-icon">
                                <span class="avatar-title rounded-circle bg-primary bg-theme-dark">
                                    <i class="bx bx-purchase-tag-alt font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mini-stats-wid">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-muted fw-medium">Requests</p>
                            <h4 class="mb-0">0</h4>
                        </div>

                        <div class="flex-shrink-0 align-self-center">
                            <div class="avatar-sm rounded-circle bg-primary mini-stat-icon">
                                <span class="avatar-title rounded-circle bg-primary bg-theme-dark">
                                    <i class="bx bx-archive-in font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4">Latest Listings</h4>
                    <div class="table-responsive">
                        <table class="table align-middle table-nowrap mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="align-middle">#</th>
                                    <th class="align-middle">Full Name</th>
                                    <th class="align-middle">Email</th>
                                    <th class="align-middle">Phone</th>
                                    <th class="align-middle">Qualification</th>
                                    <th class="align-middle">Experience</th>
                                    <th class="align-middle">View Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="text-body fw-bold">1</span></td>
                                    <td>Neal Matthews</td>
                                    <td>
                                        nealmatthews@gmail.com
                                    </td>
                                    <td>
                                        023-423-5353
                                    </td>
                                    <td>
                                        <span class="badge badge-pill badge-soft-success font-size-11">FCPS</span>
                                    </td>
                                    <td>
                                        4 Years
                                    </td>
                                    <td>
                                        <!-- Button trigger modal -->
                                        <button type="button" class="btn btn-primary btn-sm btn-rounded waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".transaction-detailModal">
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><span class="text-body fw-bold">2</span></td>
                                    <td>Neal Matthews</td>
                                    <td>
                                        nealmatthews@gmail.com
                                    </td>
                                    <td>
                                        023-423-5353
                                    </td>
                                    <td>
                                        <span class="badge badge-pill badge-soft-success font-size-11">FCPS</span>
                                    </td>
                                    <td>
                                        4 Years
                                    </td>
                                    <td>
                                        <!-- Button trigger modal -->
                                        <button type="button" class="btn btn-primary btn-sm btn-rounded waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".transaction-detailModal">
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><span class="text-body fw-bold">3</span></td>
                                    <td>Neal Matthews</td>
                                    <td>
                                        nealmatthews@gmail.com
                                    </td>
                                    <td>
                                        023-423-5353
                                    </td>
                                    <td>
                                        <span class="badge badge-pill badge-soft-success font-size-11">FCPS</span>
                                    </td>
                                    <td>
                                        4 Years
                                    </td>
                                    <td>
                                        <!-- Button trigger modal -->
                                        <button type="button" class="btn btn-primary btn-sm btn-rounded waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".transaction-detailModal">
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><span class="text-body fw-bold">4</span></td>
                                    <td>Neal Matthews</td>
                                    <td>
                                        nealmatthews@gmail.com
                                    </td>
                                    <td>
                                        023-423-5353
                                    </td>
                                    <td>
                                        <span class="badge badge-pill badge-soft-success font-size-11">FCPS</span>
                                    </td>
                                    <td>
                                        4 Years
                                    </td>
                                    <td>
                                        <!-- Button trigger modal -->
                                        <button type="button" class="btn btn-primary btn-sm btn-rounded waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".transaction-detailModal">
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><span class="text-body fw-bold">5</span></td>
                                    <td>Neal Matthews</td>
                                    <td>
                                        nealmatthews@gmail.com
                                    </td>
                                    <td>
                                        023-423-5353
                                    </td>
                                    <td>
                                        <span class="badge badge-pill badge-soft-success font-size-11">FCPS</span>
                                    </td>
                                    <td>
                                        4 Years
                                    </td>
                                    <td>
                                        <!-- Button trigger modal -->
                                        <button type="button" class="btn btn-primary btn-sm btn-rounded waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".transaction-detailModal">
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- end table-responsive -->
                </div>
            </div>
        </div>
    </div>
    <!-- end row -->
@endsection