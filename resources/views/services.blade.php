@extends('layouts.main')

@section('content')
<main class="flex-grow-1 py-5">
    <div class="container">
        
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-dark">Our Packages</h1>
            <p class="lead text-muted">Choose the perfect photobooth package for your special moment</p>
        </div>
        
        <div class="row g-4 justify-content-center">

            @foreach($packages as $index => $package)

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 
                    @if($index == 1) border-warning shadow border-2 
                    @else border-0 shadow-sm 
                    @endif">

                    <div class="card-header 
                        @if($index == 1) bg-warning text-dark position-relative 
                        @elseif($index == 2) bg-dark text-warning 
                        @else bg-secondary text-white 
                        @endif text-center py-3">

                        @if($index == 1)
                        <span class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-dark text-warning border border-warning px-3 py-2 shadow-sm">
                            Most Popular
                        </span>
                        @endif

                        <h4 class="my-0 fw-bold mt-2">{{ $package['name'] }}</h4>
                    </div>

                    <div class="card-body bg-white text-center d-flex flex-column">
                        
                        <h1 class="card-title pricing-card-title h3">
                            {{ $package['price'] }}
                        </h1>

                        <ul class="list-unstyled mt-3 mb-4 text-start">
                            @foreach($package['features'] as $f)
                                <li class="py-2 border-bottom text-muted">✔️ {{ $f }}</li>
                            @endforeach
                        </ul>

                        <button type="button" 
                            class="w-100 btn btn-lg mt-auto 
                            @if($index == 1) btn-warning text-dark fw-bold shadow-sm 
                            @else btn-outline-dark 
                            @endif">
                            Choose {{ $package['name'] }}
                        </button>

                    </div>
                </div>
            </div>

            @endforeach

        </div>
    </div>
</main>
@endsection