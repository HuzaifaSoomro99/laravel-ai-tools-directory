@extends('public.layouts.app')

@section('title', 'Search Results')

@section('content')

<!-- HEADER -->
<section class="py-4 bg-light border-bottom">
    <div class="container text-center">

        <h1 class="fw-bold">Search Results</h1>

        <p class="text-muted mb-0">
            Results for:
            <span class="fw-semibold text-dark">"{{ $query }}"</span>
        </p>

    </div>
</section>

<!-- RESULTS -->
<section class="py-5">
    <div class="container">

        <div class="row g-4">

            @if($tools->count())
                @foreach($tools as $tool)
                    <div class="col-md-6 col-lg-4">
                        @include('public.components.tool-card', ['tool' => $tool])
                    </div>
                @endforeach
            @else
                <div class="col-12 text-center text-muted">
                    No tools found.
                </div>
            @endif

        </div>

    </div>
</section>

@endsection