@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Menu Details</h3>

        <a href="{{ route('menus.index') }}" class="btn btn-secondary">
            Back
        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">{{ $menu->name }}</h5>

            <p class="text-muted">
                <strong>URL:</strong> {{ $menu->url }}
            </p>

            <p>
                <strong>Status:</strong>

                @if($menu->status)
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif

            </p>

            <p>
                <strong>Order:</strong> {{ $menu->order }}
            </p>

        </div>

    </div>

</div>

@endsection