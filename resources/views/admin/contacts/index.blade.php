@extends('admin.layouts.app')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="fw-bold mb-0">Contact Messages</h3>

    </div>

    <div class="card shadow-sm border-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($contacts as $contact)
                        <tr>

                            <td>{{ $contact->id }}</td>

                            <td class="fw-semibold">{{ $contact->name }}</td>

                            <td class="text-muted">{{ $contact->email }}</td>

                            <td>{{ $contact->subject }}</td>

                            <td class="text-muted">
                                {{ \Str::limit($contact->message, 50) }}
                            </td>

                            <td class="text-end">

                                <a href="{{ route('contacts.show', $contact->id) }}" class="btn btn-sm btn-outline-info">
                                    View
                                </a>

                                <form action="{{ route('contacts.destroy', $contact->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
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