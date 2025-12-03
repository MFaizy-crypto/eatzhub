@extends('layouts.front', ['class' => ''])

@section('content')
   
        @include('layouts.headers.filters')
   


<div class="min-vh-100 bg-light position-relative">


    <section class="position-relative py-5 py-md-6 overflow-hidden">
        <div class="position-absolute top-0 start-0 w-100 h-100 z-0">
            <img src="{{ asset('images/hero-delivery-driver-teal-bag.jpg') }}" 
                 alt="EatzHub Delivery Driver" 
                 class="w-100 h-100 object-fit-cover" />
            <div class="position-absolute top-0 start-0 w-100 h-100" 
                 style="background: linear-gradient(to bottom, rgba(0,0,0,0.6), rgba(0,0,0,0.4), rgba(0,0,0,0.6));">
            </div>
        </div>

        <div class="container position-relative z-1 text-center text-white">
            <h1 class="display-3 fw-bold mb-4" style="text-shadow: 0 8px 16px rgba(0,0,0,0.9)">
                Welcome To 
                <span class="fw-extrabold text-info" 
                      style="text-shadow: 0 8px 20px rgba(0,206,209,0.6)">
                      EatzHub
                </span>
            </h1>

            {{-- Address Search --}}
            <div class="mx-auto mb-5" style="max-width: 400px;">
              </div>

            {{-- Value Props --}}
            <div class="row g-4 justify-content-center mt-5">
                <div class="col-12 col-md-4">
                    <div class="card border-0 shadow-lg bg-white bg-opacity-95 text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-shield-check text-info fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">100% to Restaurants</h5>
                        <p class="text-muted small">Restaurants keep every penny of your order value</p>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="card border-0 shadow-lg bg-white bg-opacity-95 text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-clock text-info fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">Fast Delivery</h5>
                        <p class="text-muted small">Quick delivery from your favorite local spots</p>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="card border-0 shadow-lg bg-white bg-opacity-95 text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-cup-hot text-info fs-3"></i>
                        </div>
                        <h5 class="fw-semibold mb-2">Local Favorites</h5>
                        <p class="text-muted small">Discover amazing restaurants in your neighborhood</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection