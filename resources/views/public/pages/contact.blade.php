@extends('public.layouts.app')

@section('title', 'Contact Us')

@section('content')

<!-- HEADER -->
<section class="py-5 bg-light border-bottom">
    <div class="container text-center">

        <h1 class="fw-bold">Contact Us</h1>

        <p class="text-muted mb-0">
            We’d love to hear from you. Send us a message and we’ll respond soon.
        </p>

    </div>
</section>

<!-- FORM -->
<section class="py-5">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-7">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">

                        <form action="/contact" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea name="message" rows="5" class="form-control"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2">
                                Send Message
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

@endsection