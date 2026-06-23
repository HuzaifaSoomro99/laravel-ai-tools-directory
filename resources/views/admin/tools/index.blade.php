@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Tools</h3>

        <a href="{{ route('tools.create') }}" class="btn btn-primary">
            + Add Tool
        </a>

    </div>

    <div class="card shadow-sm border-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Website</th>
                        <th>Featured</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($tools as $tool)
                        <tr>

                            <td>{{ $tool->id }}</td>

                            <td class="fw-semibold">{{ $tool->name }}</td>

                            <td>{{ $tool->category->name ?? '' }}</td>

                            <td>
                                <a href="{{ $tool->website_url }}" target="_blank">
                                    Visit
                                </a>
                            </td>

                            <td>
                                @if($tool->featured)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>

                            <td>
                                @if($tool->status)
                                    <span class="badge bg-primary">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td class="text-end">

                                <a href="{{ route('tools.show', $tool->id) }}" class="btn btn-sm btn-outline-info">
                                    View
                                </a>

                                <a href="{{ route('tools.edit', $tool->id) }}" class="btn btn-sm btn-outline-warning">
                                    Edit
                                </a>

                                <form action="{{ route('tools.destroy', $tool->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection