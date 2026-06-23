@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Setting Details</h3>

        <a href="{{ route('settings.index') }}" class="btn btn-secondary">
            Back
        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <h4 class="fw-bold mb-3">{{ $setting->site_name }}</h4>

            <p class="text-muted">
                {{ $setting->site_description }}
            </p>

            @if($setting->logo)
                <img src="{{ asset('storage/'.$setting->logo) }}" class="img-thumbnail mb-3" width="120">
            @endif

            @if($setting->favicon)
                <img src="{{ asset('storage/'.$setting->favicon) }}" class="img-thumbnail mb-3" width="120">
            @endif

            <p><strong>Facebook:</strong> {{ $setting->facebook }}</p>
            <p><strong>LinkedIn:</strong> {{ $setting->linkedin }}</p>
            <p><strong>Twitter:</strong> {{ $setting->twitter }}</p>

            <hr>

            <p><strong>Meta Title:</strong> {{ $setting->meta_title }}</p>
            <p><strong>Meta Description:</strong> {{ $setting->meta_description }}</p>

        </div>

    </div>

</div>

@endsection