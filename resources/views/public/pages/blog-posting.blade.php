@extends('public.layouts.app')

@section('title', 'Blog')

@section('content')

<!-- HEADER -->
<section class="py-5 bg-light border-bottom">
    <div class="container text-center">

        <h1 class="fw-bold">Blog</h1>
        <p class="text-muted">Latest insights, guides and AI updates</p>

    </div>
</section>

<!-- BLOG LIST -->
<section class="py-5">
    <div class="container">

        <div class="row g-4">

            @if($blogs->count())

                @foreach($blogs as $blog)
                    <div class="col-md-6 col-lg-4">
                        @include('public.components.blog-card', ['blog' => $blog])
                    </div>
                @endforeach

                <div class="col-12 d-flex justify-content-center mt-4">
                    {{ $blogs->links() }}
                </div>

            @else

                <div class="col-12 text-center text-muted">
                    No blog posts found.
                </div>

            @endif

        </div>

    </div>
</section>

@endsection