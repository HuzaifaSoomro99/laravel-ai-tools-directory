<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">

    <div class="container">
    <img src="{{ asset('storage/' . $settings->logo) }}" alt="Site Logo" height="40">

        <a class="navbar-brand fw-bold" href="/">
            {{ $settings->site_name ?? 'Website' }}
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <!-- Menu -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                @foreach($menus as $menu)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ $menu->url }}">
                            {{ $menu->name }}
                        </a>
                    </li>
                @endforeach

            </ul>

            <!-- Search Form -->
            <form action="/search" method="GET" class="d-flex mt-3 mt-lg-0">

                <input
                    class="form-control me-2"
                    type="search"
                    name="q"
                    placeholder="Search AI tools..."
                >

                <button class="btn btn-primary" type="submit">
                    Search
                </button>

            </form>

        </div>
    </div>

</nav>