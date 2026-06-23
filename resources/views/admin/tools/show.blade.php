@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <h3 class="fw-bold mb-4">Tool Details</h3>

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <h4 class="fw-bold">{{ $tool->name }}</h4>

            <p class="text-muted">{{ $tool->short_description }}</p>

            <hr>

            <p><strong>Slug:</strong> {{ $tool->slug }}</p>
            <p><strong>Category:</strong> {{ $tool->category->name ?? '' }}</p>
            <p><strong>Website:</strong> <a href="{{ $tool->website_url }}" target="_blank">{{ $tool->website_url }}</a></p>
            <p><strong>Pricing:</strong> {{ $tool->pricing_type }}</p>

            <hr>

            <p>{{ $tool->long_description }}</p>

            <hr>

            <p>
                <strong>Featured:</strong>
                {{ $tool->featured ? 'Yes' : 'No' }}
            </p>

            <p>
                <strong>Status:</strong>
                {{ $tool->status ? 'Active' : 'Inactive' }}
            </p>

            @if($tool->logo)
                <img src="{{ asset('storage/'.$tool->logo) }}" width="120" class="rounded mt-3">
            @endif

        </div>

    </div>

</div>

@endsection