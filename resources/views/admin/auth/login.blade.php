<!doctype html>
<html lang="en">
<head>
        
        <meta charset="utf-8" />
        <title>Admin Login</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesbrand" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset('images/app-icon.png') }}">

        <!-- Bootstrap Css -->
        <link href="{{ asset('assets/css/bootstrap.min.css') }}" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="{{ asset('assets/css/app.min.css') }}" id="app-style" rel="stylesheet" type="text/css" />
        <!-- Theme Css-->
        <link href="{{ asset('assets/css/theme.css') }}" id="app-style" rel="stylesheet" type="text/css" />

    </head>

    <body>
        <div class="loading-bar"></div>
        <div class="account-pages my-5 pt-sm-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card overflow-hidden">
                            <div class="bg-theme-dark py-3">
                                <div class="row">
                                    <div class="col-12 text-center">
                                        <img src="{{ asset('images/app-logo.png') }}" height="60" alt="logo">
                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-4">
                                <div class="p-2">
                                    <form class="form-horizontal" id="loginForm">
                                        @csrf
                                        <div class="prompt"></div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" name="email" id="email" placeholder="Enter email" required>
                                        </div>
                
                                        <div class="mb-3">
                                            <label class="form-label">Password</label>
                                            <div class="pass-input-box auth-pass-inputgroup">
                                                <input type="password" class="form-control" name="password" placeholder="Enter password" aria-label="Password" aria-describedby="password-addon" required>
                                                <button class="btn btn-light show-password-btn" type="button" id="password-addon"><i class="mdi mdi-eye-outline"></i></button>
                                            </div>
                                        </div>
                                        
                                        <div class="mt-3 d-grid">
                                            <button id="loginBtn" class="btn btn-primary waves-effect waves-light" type="submit">Log In</button>
                                        </div>

                                        <div class="mt-4 text-center">
                                            <a href="javascript:void(0)" class="text-muted"><i class="mdi mdi-lock me-1"></i> Forgot your password?</a>
                                        </div>
                                    </form>
                                </div>
            
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end account-pages -->

        <!-- JAVASCRIPT -->
        <script src="{{ asset('assets/libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/libs/metismenu/metisMenu.min.js') }}"></script>
        <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('assets/libs/node-waves/waves.min.js') }}"></script>
        
        <!-- App js -->
        <script src="{{ asset('assets/js/app.js') }}"></script>

        <!-- Validate js -->
        <script src="{{ asset('js/validate.min.js') }}"></script>

        <!-- Theme js -->
        <script src="{{ asset('js/theme.js') }}"></script>

        <script>
            $('#loginForm').validate({
                submitHandler: function () {
                    'use strict';
                    ajaxCall($('#loginForm'), "{{ route('admin.login_action') }}", $('#login_btn'), "{{ route('admin.dashboard') }}", onRequestSuccess);
                }
            });
        </script>
    </body>
</html>
