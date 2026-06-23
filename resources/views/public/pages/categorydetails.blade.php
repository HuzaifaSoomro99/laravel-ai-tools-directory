@extends('public.layouts.app')

@section('title', $category->meta_title ?? $category->name)

@section('meta_description', $category->meta_description ?? $category->description)

@section('content')

<!-- HEADER -->
<section class="py-5 bg-light border-bottom">
    <div class="container text-center">

        <h1 class="fw-bold">
            {{ $category->name }}
        </h1>

        <p class="text-muted col-lg-8 mx-auto">
            {{ $category->description }}
        </p>

    </div>
</section>

<!-- TOOLS -->
<section class="py-5">
    <div class="container">

        <h3 class="fw-bold mb-4">
            Tools in {{ $category->name }}
        </h3>

        <div class="row g-4">

            @if(isset($tools) && count($tools))
                @foreach($tools as $tool)
                    <div class="col-md-6 col-lg-4">
                        @include('public.components.tool-card', ['tool' => $tool])
                    </div>
                @endforeach
            @else
                <div class="col-12 text-muted text-center">
                    No tools found in this category.
                </div>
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
    'title' => 'Missing a Tool in This Category?',
    'message' => 'If you know an AI tool that belongs here, submit it and we will review it.'
])

@endsection