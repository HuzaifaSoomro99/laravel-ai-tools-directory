@extends('public.layouts.app')

@section('title', 'All AI Tools')

@section('meta_description', 'Browse all AI tools in our directory')

@section('content')

<!-- HEADER -->
<section class="py-4 bg-light border-bottom">
    <div class="container text-center">

        <h1 class="fw-bold">All AI Tools</h1>
        <p class="text-muted">Explore the best AI tools in different categories</p>

    </div>
</section>

<!-- CATEGORIES -->
<section class="py-4">
    <div class="container">

        <h5 class="fw-bold mb-3">Categories</h5>

        <div class="d-flex flex-wrap gap-2">

            @if(isset($categories) && count($categories))
                @foreach($categories as $category)
                    <a href="/categories/{{ $category->slug }}" class="btn btn-outline-primary btn-sm">
                        {{ $category->name }}
                    </a>
                @endforeach
            @endif

        </div>

    </div>
</section>

<!-- TOOLS GRID -->
<section class="py-4">
    <div class="container">

        <div class="row g-4">

            @if(isset($tools) && count($tools))
                @foreach($tools as $tool)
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

<!-- PAGINATION -->
<section class="py-4">
    <div class="container">

        <div class="d-flex justify-content-center">
            @if(isset($tools))
                {{ $tools->links() }}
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
    'title' => "Can't Find a Tool?",
    'message' => 'Let us know and we will add it to our directory.'
])

@endsection