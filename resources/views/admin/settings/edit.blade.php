@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <h3 class="fw-bold mb-4">Edit Setting</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('settings.update', $setting->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Site Name</label>
                        <input type="text" name="site_name" class="form-control" value="{{ $setting->site_name }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Logo</label><br>

                        @if($setting->logo)
                            <img src="{{ asset('storage/'.$setting->logo) }}" class="img-thumbnail mb-2" width="100">
                        @endif

                        <input type="file" name="logo" class="form-control">
                    </div>

{{--  --}}
                    <div class="col-md-6">
                        <label class="form-label">Icon</label><br>

                        @if($setting->favicon)
                            <img src="{{ asset('storage/'.$setting->favicon) }}" class="img-thumbnail mb-2" width="100">
                        @endif

                        <input type="file" name="favicon" class="form-control">
                    </div>

                

                    <div class="col-12">
                        <label class="form-label">Site Description</label>
                        <textarea name="site_description" rows="3" class="form-control">{{ $setting->site_description }}</textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Facebook</label>
                        <input type="text" name="facebook" class="form-control" value="{{ $setting->facebook }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">LinkedIn</label>
                        <input type="text" name="linkedin" class="form-control" value="{{ $setting->linkedin }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Twitter</label>
                        <input type="text" name="twitter" class="form-control" value="{{ $setting->twitter }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" value="{{ $setting->meta_title }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control">{{ $setting->meta_description }}</textarea>
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-primary">
                            Update Settings
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection