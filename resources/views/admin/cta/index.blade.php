@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Tool Suggestions</h3>

    </div>

    <div class="card shadow-sm border-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($suggestions as $item)

                        <tr>

                            <td>{{ $item->id }}</td>

                            <td class="fw-semibold">{{ $item->name }}</td>

                            <td>
                                <span class="badge bg-secondary">
                                    {{ $item->category }}
                                </span>
                            </td>

                            <td>
                                @if($item->status == 1)
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>

                            <td class="text-muted">
                                {{ $item->created_at }}
                            </td>

                            <td class="text-end">

                                <a href="{{ route('cta.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">
                                    Review
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No suggestions found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $suggestions->links() }}
    </div>

</div>

@endsection