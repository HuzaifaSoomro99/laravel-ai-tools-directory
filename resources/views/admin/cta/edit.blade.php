@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Review Tool Suggestion</h3>

    </div>

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">

                    <form action="{{ route('cta.update', $suggestion->id) }}" method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Tool Name</label>
                            <input type="text" class="form-control" value="{{ $suggestion->name }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tool Link</label>
                            <input type="text" class="form-control" value="{{ $suggestion->link }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" rows="4" readonly>{{ $suggestion->desc }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" class="form-control" value="{{ $suggestion->category }}" readonly>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status</label>

                            <select name="status" class="form-select">

                                <option value="0" {{ $suggestion->status == 0 ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="1" {{ $suggestion->status == 1 ? 'selected' : '' }}>
                                    Completed
                                </option>

                            </select>

                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Update Status
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection