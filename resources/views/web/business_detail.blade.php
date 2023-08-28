@extends('web.layout.master')

@section('title','Business Detail')

@section('content')
  <section class="pt10 pb90 pb30-md">
    <div class="container">
      <div class="row wrap">
        <div class="col-lg-8">
          <div class="column">
            <div class="mb-4">
                <img src="{{ asset($listing->photo) }}" alt="img" class="img-fluid">
            </div>
            <div class="service-about">
              <h4>Description</h4>
              <p>{{ $listing->description }}</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="column">
            <div class="blog-sidebar ms-lg-auto">
              <div class="price-widget">
                <div class="price-content">
                    <h3>{{ $listing->fullname }}</h3>
                    <p class="text fz14">{{ $listing->bio }}</p>
                    <hr class="opacity-100 mb20">
                    <div class="list-style1">
                      <ul class="business-detail-list">
                        <li class="mb15">
                          <i class="far fa-clinic-medical text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Type : </span> <span>{{ ucwords($listing->type) }}</span>
                          </div>
                        </li>
                        <li class="mb15">
                          <i class="far fa-graduation-cap text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Qualification : </span> <span>{{ $listing->qualification }}</span>
                          </div>
                        </li>
                        <li class="mb15">
                          <i class="far fa-star text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Experience : </span> <span>{{ $listing->total_experience }} Years</span>
                          </div>
                        </li>
                        <li class="mb15">
                          <i class="far fa-map-marker text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Location : </span> <span>{{ $listing->get_country->name.', '.$listing->get_state->name.', '.$listing->get_city->name }}</span>
                          </div>
                        </li>
                        <li class="mb15">
                          <i class="far fa-link text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Website : </span> <a href="{{ $listing->website }}">{{ $listing->website }}</a>
                          </div>
                        </li>
                        <li class="mb15">
                          <i class="far fa-map-marker-alt text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">Address : </span> <span>{{ $listing->address }}</span>
                          </div>
                        </li>
                        <li class="mb15">
                          <i class="far fa-envelope text-thm3 fs-18 mt-1"></i>
                          <div class="detail-list-info-text">
                            <span class="fw-bold">{{ $listing->email }}</span>
                          </div>
                        </li>
                      </ul>
                    </div>
                    <div class="d-grid">
                      <a href="tel:{{ $listing->phone }}" class="ud-btn btn-thm"><i class="fal fa-phone me-2"></i><span>{{ $listing->phone }}</span></a>
                    </div>
                  </div>             
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection