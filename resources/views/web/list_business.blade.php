@extends('web.layout.master')

@section('title', 'List Business')

@section('content')
    <!-- Listings All Lists -->
    <section class="pt30 pb90">
        <div class="container">
            <div class="section-heading text-center pt-5 wow fadeInRight" data-wow-delay="500ms">
                <span class="badge bg-soft-success text-white">Kidney Stone Treatment</span>
                <h2>Business Listing</h2>
                <p class="text mb30">Following are the business listings for Kidney Stone Treatment.</p>
            </div>
            <div class="row align-items-center mb20 justify-content-center wow fadeInLeft" data-wow-delay="500ms">
                <div class="col-lg-5 col-12 col-md-12 mb-3">
                    <div class="searchbox">
                        <input type="text" class="form-control" id="searchQuery" name="search_query" placeholder="Search">
                        <button id="searchBoxBtn" type="button" class="btn btn-success text-white btn-padding-custom search-btn"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-9 pe-0">
                    <div class="text-center text-sm-start">
                        <div class="dropdown-lists">
                            <ul class="p-0 mb-0 text-center text-sm-start search-filters">
                                <li class="list-inline-item position-relative d-xl-inline-block">
                                    <select name="type" id="type" class="form-control">
                                        <option value="">Select Type</option>
                                        <option value="doctor">Doctor</option>
                                        <option value="clinic">Clinic</option>
                                        <option value="hospital">Hospital</option>
                                    </select>
                                </li>
                                <li class="list-inline-item position-relative d-xl-inline-block">
                                    <select name="country_id" id="country" class="form-control"
                                        onchange="getStates($(this).val())">
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $country)
                                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </li>
                                <li class="list-inline-item position-relative d-xl-inline-block">
                                    <select name="state_id" id="state" class="form-control"
                                        onchange="getCities($(this).val())">
                                        <option value="">Select State</option>
                                    </select>
                                </li>
                                <li class="list-inline-item position-relative d-xl-inline-block">
                                    <select name="city_id" id="city" class="form-control">
                                        <option value="">Select City</option>
                                    </select>
                                </li>
                                <li class="list-inline-item position-relative d-xl-inline-block">
                                    <button type="button" id="searchBtn"
                                        class="btn btn-success text-white btn-padding-custom" title="Search">Filter</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-12 col-sm-6 col-lg-3 px-0">
                    <div
                        class="page_control_shorting mb10 d-flex align-items-center justify-content-center justify-content-sm-end">
                        <div class="pcs_dropdown dark-color pr10 pr0-xs"><span>Sort by</span>
                            <select class="selectpicker show-tick">
                                <option>Best Seller</option>
                                <option>Recommended</option>
                                <option>New Arrivals</option>
                            </select>
                        </div>
                    </div>
                </div> --}}
            </div>
            <div class="business-listing-container">

                @include('web.business_listing', ['listings' => $listings])

            </div>
            <div class="row pagination-container">
                <div class="col-12">
                    {{ $listings->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
    </section>
@endsection

@section('custom-script')
    <script>
        $('#country').select2();
        $('#type').select2();
        var getStateRoute = "{{ route('get_states') }}";
        var getCityRoute = "{{ route('get_cities') }}";
        var type = '';
        var country = '';
        var state = '';
        var city = '';
        $('#searchBtn').on('click', function() {
            var btn = $(this);
            var btnHtml = btn.html();
            if ($('#type').val() !== '') {
                type = $('#type').val();
            }
            if ($('#country').val() !== '') {
                country = $('#country').val();
            }
            if ($('#state').val() !== '') {
                state = $('#state').val();
            }
            if ($('#city').val() !== '') {
                city = $('#city').val();
            }
            if ((type == '') && (country == '') && (state == '') && (city == '')) {
                alert('Please select any of filter');
                return false;
            }
            $.ajax({
                type: "POST",
                url: "{{ route('web.list_business_search') }}",
                dataType: 'json',
                data: {
                    '_token': CSRFToken,
                    'type': type,
                    'country': country,
                    'state': state,
                    'city': city
                },
                beforeSend: function() {
                    btn.prop('disabled', true);
                    btn.html(`<i class="fa-solid fa-spinner fa-spin"></i>`);
                },
                success: function(res) {
                    if (res.success == true) {
                        $('.business-listing-container').html(res.html);
                        $('.pagination-container').hide();
                        btn.prop('disabled', false);
                        btn.html(btnHtml);
                        let baseUrl = window.location.href.split('?')[0];
                        baseUrl = baseUrl.replace(/\/$/, '');
                        console.log(baseUrl);
                        let queryParams = [];
                        if (type !== '') {
                            queryParams.push('type='+type);
                        }

                        if (country !== '') {
                            queryParams.push('country='+res.slug.country_slug);
                        }

                        if (state !== '') {
                            queryParams.push(`state=${res.slug.state_slug}`);
                        }

                        if (city !== '') {
                            queryParams.push(`city=${res.slug.city_slug}`);
                        }
                        let finalUrl = baseUrl;
                        if (queryParams.length > 0) {
                            finalUrl += '?' + queryParams.join('&');
                        }
                        // console.log(finalUrl);
                        history.replaceState(null, null, finalUrl);
                    } else {
                        console.log(res.slug.country_slug);
                        btn.prop('disabled', false);
                        btn.html(btnHtml);
                    }
                },
                error: function(e) {},
            });
        });

        $('#searchBoxBtn').on('click',function(){
            if($('#searchQuery').val() == ''){
                alert('Please enter any text to search');
                return false;
            }
            var button = $(this);
            var buttonHtml = button.html();
            $.ajax({
                type: "POST",
                url: "{{ route('web.list_business_search_query') }}",
                dataType: 'json',
                data: {
                    '_token': CSRFToken,
                    'search_query': $('#searchQuery').val()
                },
                beforeSend: function() {
                    button.prop('disabled', true);
                    button.html(`<i class="fa-solid fa-spinner fa-spin"></i>`);
                },
                success: function(res) {
                    if (res.success == true) {
                        $('.business-listing-container').html(res.html);
                        $('.pagination-container').hide();
                        button.prop('disabled', false);
                        button.html(buttonHtml);
                    } else {
                        button.prop('disabled', false);
                        button.html(buttonHtml);
                    }
                },
                error: function(e) {},
            });
        });
    </script>
@endsection
