<meta charset="UTF-8">

<meta name="author" content="{{ $settings->site_name ?? '' }}">

<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Open Graph (Enhanced SEO Compatibility) -->
<meta property="og:title" content="@yield('title', $settings->site_name ?? '')">

<meta property="og:description" content="@yield('meta_description', $settings->meta_description ?? '')">

<meta property="og:type" content="website">

<meta name="theme-color" content="#0d6efd">