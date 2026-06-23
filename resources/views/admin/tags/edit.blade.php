@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <h3 class="fw-bold mb-4">Edit Tag</h3>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('tags.update', $tag->id) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $tag->name }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control" value="{{ $tag->slug }}">
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-primary">
                            Update Tag
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection