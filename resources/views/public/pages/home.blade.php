@extends('public.layouts.app')

@section('title', $settings->site_name ?? 'Home')

@section('meta_description', $settings->meta_description ?? '')

@section('content')

<!-- HERO -->
<section class="py-5 bg-light border-bottom">
    <div class="container text-center">

        <h1 class="display-5 fw-bold mb-3">
            {{ $settings->site_name ?? '' }}
        </h1>

        <p class="lead text-muted col-lg-8 mx-auto">
            {{ $settings->site_description ?? '' }}
        </p>

    </div>
</section>

<!-- FEATURED TOOLS -->
<section class="py-5">
    <div class="container">

        <h2 class="fw-bold mb-4">Featured Tools</h2>

        <div class="row g-4">

            @if(isset($featuredTools) && count($featuredTools))
                @foreach($featuredTools as $tool)
                    <div class="col-md-6 col-lg-4">
                        @include('public.components.tool-card', ['tool' => $tool])
                    </div>
                @endforeach
            @else
                <p class="text-muted">No featured tools found.</p>
            @endif

        </div>

    </div>
</section>

<!-- CATEGORIES -->
<section class="py-5 bg-light">
    <div class="container">

        <h2 class="fw-bold mb-4">Browse Categories</h2>

        <div class="row g-4">

            @if(isset($categories) && count($categories))
                @foreach($categories as $category)
                    <div class="col-md-4 col-lg-3">
                        @include('public.components.category-card', ['category' => $category])
                    </div>
                @endforeach
            @else
                <p class="text-muted">No categories found.</p>
            @endif

        </div>

    </div>
</section>

<!-- LATEST TOOLS -->
<section class="py-5">
    <div class="container">

        <h2 class="fw-bold mb-4">Latest Tools</h2>

        <div class="row g-4">

            @if(isset($latestTools) && count($latestTools))
                @foreach($latestTools as $tool)
                    <div class="col-md-6 col-lg-4">
                        @include('public.components.tool-card', ['tool' => $tool])
                    </div>
                @endforeach
            @else
                <p class="text-muted">No tools found.</p>
            @endif

        </div>

    </div>
</section>

<!-- BLOGS -->
<section class="py-5 bg-light">
    <div class="container">

        <h2 class="fw-bold mb-4">Latest Articles</h2>

        <div class="row g-4">

            @if(isset($blogs) && count($blogs))
                @foreach($blogs as $blog)
                    <div class="col-md-6 col-lg-4">
                        @include('public.components.blog-card', ['blog' => $blog])
                    </div>
                @endforeach
            @else
                <p class="text-muted">No blog posts found.</p>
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
    'title' => 'Suggest an AI Tool',
    'message' => 'If you know an AI tool missing from our directory, submit it here.'
])

@endsection