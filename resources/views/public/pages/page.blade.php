@extends('public.layouts.app')

@section('title', $page->meta_title ?? $page->title)

@section('meta_description', $page->meta_description ?? '')

@section('content')

<!-- PAGE HEADER -->
<section class="py-5 bg-light border-bottom">
    <div class="container text-center">

        <h1 class="fw-bold">
            {{ $page->title }}
        </h1>

    </div>
</section>

<!-- CONTENT -->
<section class="py-5">
    <div class="container">

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">

                <div class="text-muted">
                    {!! $page->content !!}
                </div>

            </div>
        </div>

    </div>
</section>

@endsection