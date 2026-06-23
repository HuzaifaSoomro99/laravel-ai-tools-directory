@extends('public.layouts.app')

@section('title', $blog->meta_title ?? $blog->title)

@section('meta_description', $blog->meta_description ?? $blog->excerpt)

@section('content')

<!-- HEADER -->
<section class="py-5 bg-light border-bottom">
    <div class="container">

        <div class="col-lg-8 mx-auto text-center">

            <h1 class="fw-bold mb-3">
                {{ $blog->title }}
            </h1>

            <p class="text-muted mb-0">
                {{ $blog->published_at }}
            </p>

        </div>

    </div>
</section>

<!-- EXCERPT -->
<section class="py-4">
    <div class="container">

        <div class="col-lg-8 mx-auto">

            <p class="lead text-muted">
                {{ $blog->excerpt }}
            </p>

        </div>

    </div>
</section>

<!-- CONTENT -->
<section class="py-4">
    <div class="container">

        <div class="col-lg-8 mx-auto">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">

                    <div class="text-muted">
                        {!! $blog->content !!}
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

<!-- RELATED -->
<section class="py-5 bg-light border-top">
    <div class="container">

        <h3 class="fw-bold mb-4 text-center">
            Related Articles
        </h3>

        <div class="row g-4">

            @foreach($relatedBlogs as $relatedBlog)
                <div class="col-md-6 col-lg-4">
                    @include('public.components.blog-card', [
                        'blog' => $relatedBlog
                    ])
                </div>
            @endforeach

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
    'title' => 'Know a New AI Tool?',
    'message' => 'Share it with us and we will evaluate it for inclusion in our directory.'
])

@endsection