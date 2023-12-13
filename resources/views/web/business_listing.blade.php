<div class="row pt-4">
    @if((!empty($listings)) && ($listings->count() > 0))
        @foreach ($listings as $listing)
        <div class="col-sm-6 col-xl-3 col-md-4">
            <div class="listing-style1">
                <div class="list-thumb">
                    <a href="{{ route('web.business_detail',[$listing->type, $listing->slug]) }}">
                        <img class="w-100 listing-img" src="{{ asset($listing->photo) }}" alt="img">
                    </a>
                </div>
                <div class="list-content">
                    <a href="{{ route('web.list_business').'?type='.$listing->type }}"><p class="list-text body-color text-theme fz14 mb-1">{{ ucwords($listing->type) }}</p></a>
                    <h5 class="list-title mb-2"><a href="{{ route('web.business_detail',[$listing->type, $listing->slug]) }}">{{ $listing->fullname }}</a></h5>
                    <p class="text-muted list-desc-min-height">
                        @if(!empty($listing->bio) && ($listing->bio != 'N/A') && ($listing->bio != 'NA'))
                        {!! \Str::limit($listing->bio, 70) !!}
                        @else
                        {{ Str::limit(\App\Service\FileHandler::generate_random_bio(), 70) }}
                        @endif
                    </p>
                    <div class="review-meta">
                        <p class="mb-0 body-color fz14"><span class="dark-color"><strong>Location: </strong></span><a href="{{ route('web.list_business').'?country='.\Str::slug($listing->get_country->name).'&state='.\Str::slug($listing->get_state->name).'&city='.\Str::slug($listing->get_city->name) }}"><span>{{ $listing->get_city->name.', '.$listing->get_state->name.', '.$listing->get_country->name }}</span></a></p>
                    </div>
                    <hr class="my-2">
                    <div class="list-meta d-flex justify-content-center align-items-center mt15">
                        <a href="{{ route('web.business_detail',[$listing->type, $listing->slug]) }}" class="btn btn-success btn-theme w-100">View Profile</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <div class="col-12">
            <p class="text-center">No Records Found</p>
        </div>
    @endif
</div>