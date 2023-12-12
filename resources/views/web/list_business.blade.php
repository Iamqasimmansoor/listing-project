@extends('web.layout.master')

@section('title', (!empty($seo_fields->meta_title) ? $seo_fields->meta_title : 'Kidney Stones Treatment'))

@section('meta-tags')
    @if(!empty($seo_fields->meta_title))
      <meta name="title" content="{{ $seo_fields->meta_title }}">
    @endif

    @if(!empty($seo_fields->meta_description))
      <meta name="description" content="{{ $seo_fields->meta_description }}">
    @endif

    @if(!empty($seo_fields->meta_keywords))
      <meta name="keywords" content="{{ $seo_fields->meta_keywords }}">
    @endif
@endsection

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
                <div class="col-lg-7 col-11 col-md-11 mb-3">
                    <div class="searchbox">
                        <input type="text" class="form-control" id="searchQuery" name="search_query" placeholder="Search">
                        <button id="searchBoxBtn" type="button" class="btn btn-success text-white btn-padding-custom search-btn"><i class="fas fa-search"></i></button>
                        <ul id="suggestionList" class="search-suggestion-list"></ul>
                    </div>
                </div>
                <div id="clearSearchBtn" class="col-1 mb-3" style="display: none">
                    <a  href="{{ route('web.list_business') }}" class="text-danger"><i class="fas fa-times"></i></a>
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
                                    <select name="state_id" id="state" class="form-control filter-select"
                                        onchange="getCities($(this).val())">
                                        <option value="">Select State</option>
                                    </select>
                                </li>
                                <li class="list-inline-item position-relative d-xl-inline-block">
                                    <select name="city_id" id="city" class="form-control filter-select">
                                        <option value="">Select City</option>
                                    </select>
                                </li>
                                <li class="list-inline-item position-relative d-xl-inline-block w-auto me-3">
                                    <button type="button" id="searchBtn"
                                        class="btn btn-success text-white btn-padding-custom" title="Search">Filter</a>
                                </li>
                                <a id="filterClearBtn" href="{{ route('web.list_business') }}" class="text-danger filter-clear-button" style="display: none"><i class="fas fa-times"></i></a>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="business-listing-container">

                @include('web.business_listing', ['listings' => $listings])

            </div>
            @if ($pagination)
                <div class="row pagination-container">
                    <div class="col-12">
                        {{ $listings->appends(request()->except('page'))->links('vendor.pagination.bootstrap-5') }}
                    </div>
                </div>
            @endif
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
            }else{
                type = '';
            }
            if ($('#country').val() !== '') {
                country = $('#country').val();
            }else{
                country = '';
            }
            if ($('#state').val() !== '') {
                state = $('#state').val();
            }else{
                state = '';
            }
            if ($('#city').val() !== '') {
                city = $('#city').val();
            }else{
                city = '';
            }
            if ((type == '') && (country == '') && (state == '') && (city == '')) {
                alert('Please select any of filter');
                return false;
            }
            if($('#filterClearBtn').is(':hidden')){
                $('#filterClearBtn').fadeIn();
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
                        let queryParams = [];
                        console.log('type = '+type+' , country = '+country+' , state = '+state+' , city = '+city);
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
            $('#suggestionList').html('');
            if($('#searchQuery').val() == ''){
                alert('Please enter any text to search');
                return false;
            }
            if($('#clearSearchBtn').is(':hidden')){
                $('#clearSearchBtn').fadeIn();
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
        let lastXHR = null;
        $('#searchQuery').on('input',function(){
            const query = $(this).val();
            const suggestionList = $('#suggestionList');
            suggestionList.empty();
            if(query.length > 0){
                if (lastXHR !== null) {
                    lastXHR.abort();
                }
                lastXHR = $.get("{{ route('web.get_search_suggestions') }}", { query: query }, function (suggestions) {
                    $.each(suggestions, function (index, suggestion) {
                        console.log(index);
                        const suggestionItem = $('<li>').text(suggestion.fullname);
                        suggestionItem.on('click', function () {
                            window.location.href = suggestion.redirect_link;
                        });
                        suggestionList.append(suggestionItem);
                    });
                });
            }
        });
        var maxReviewContentHeight = 0;

$('.list-content .review-meta').each(function(){
    if($(this).height() > maxReviewContentHeight){
        maxReviewContentHeight = $(this).height();
    }
});

$('.list-content .review-meta').height(maxReviewContentHeight);


var maxListTitleHeight = 0;

$('.list-content .list-title').each(function(){
    if($(this).height() > maxListTitleHeight){
        maxListTitleHeight = $(this).height();
    }
});

$('.list-content .list-title').height(maxListTitleHeight);
    </script>
@endsection
