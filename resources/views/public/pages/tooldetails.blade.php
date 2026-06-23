@extends('public.layouts.app')

@section('title', $tool->meta_title ?? $tool->name)

@section('meta_description', $tool->meta_description ?? $tool->short_description)

@section('content')

<!-- HEADER -->
<section class="py-5 bg-light border-bottom">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <h1 class="fw-bold mb-2">
                    {{ $tool->name }}
                </h1>

                <p class="text-muted mb-3">
                    {{ $tool->short_description }}
                </p>

                <div class="d-flex flex-wrap gap-2">

                    @if($tool->category)
                        <span class="badge bg-primary">
                            {{ $tool->category->name }}
                        </span>
                    @endif

                    <span class="badge bg-secondary">
                        {{ $tool->pricing_type }}
                    </span>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- DESCRIPTION -->
<section class="py-5">
    <div class="container">

        <h3 class="fw-bold mb-3">About This Tool</h3>

        <p class="text-muted">
            {{ $tool->long_description }}
        </p>

    </div>
</section>

<!-- CTA BUTTON -->
<section class="py-3 bg-light border-top border-bottom">
    <div class="container text-center">

        <a href="{{ $tool->website_url }}" target="_blank" class="btn btn-success btn-lg">
            Visit Official Website
        </a>

    </div>
</section>

<!-- RELATED TOOLS -->
<section class="py-5">
    <div class="container">

        <h3 class="fw-bold mb-4">
            More Tools in {{ $tool->category->name ?? '' }}
        </h3>

        <div class="row g-4">

            @if(isset($relatedTools) && count($relatedTools))
                @foreach($relatedTools as $related)
                    <div class="col-md-6 col-lg-4">
                        @include('public.components.tool-card', ['tool' => $related])
                    </div>
                @endforeach
            @endif

        </div>

    </div>
</section>
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif                

<!-- CTA -->
@include('public.components.cta', [
    'title' => 'Know a Better Alternative?',
    'message' => 'Suggest similar or better AI tools here.'
])

@endsection