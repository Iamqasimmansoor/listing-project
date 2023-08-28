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
                    <p class="text-muted list-desc-min-height">{{ \Str::limit($listing->bio, 70) }}</p>
                    <div class="review-meta d-flex align-items-center">
                        <i class="fas fa-star fz10 review-color me-2"></i>
                        <p class="mb-0 body-color fz14"><span class="dark-color me-2">{{ $listing->qualification }}</span><span class="me-2"> | </span><span>{{ $listing->total_experience }} Years</span></p>
                    </div>
                    <hr class="my-2">
                    <div class="list-meta d-flex justify-content-center align-items-center mt15">
                        <a href="mailto:{{ $listing->email }}" class="d-flex align-items-center gap-2 text-theme"> <i class="fas fa-envelope mt-1"></i> <span>{{ $listing->email }}</span></a>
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