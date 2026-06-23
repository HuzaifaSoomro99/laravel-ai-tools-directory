<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $settings->site_name ?? 'Website')</title>

    <meta name="description" content="@yield('meta_description', $settings->meta_description ?? '')">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('title', $settings->site_name ?? '')">
    <meta property="og:description" content="@yield('meta_description', $settings->meta_description ?? '')">

    <meta name="author" content="{{ $settings->site_name ?? '' }}">

    <!-- 🔥 FAVICON (ADD HERE) -->
    @if(!empty($settings->favicon))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $settings->favicon) }}">
    @endif

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @yield('meta')
    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100 bg-light">

    @include('public.layouts.navbar')

    <main class="flex-grow-1 py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    @include('public.layouts.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>